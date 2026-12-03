<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!isset($_FILES['academic_file']) || $_FILES['academic_file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Pilih file yang valid untuk diunggah.';
    } else {
        $file = $_FILES['academic_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['csv','xlsx','xls'], true)) $errors[] = 'Format file harus CSV, XLSX, atau XLS.';
        if ($file['size'] > MAX_UPLOAD_BYTES) $errors[] = 'Ukuran file maksimal 5 MB.';
        if (!$errors) {
            $rows = [];
            try {
                if ($ext === 'csv') {
                    $handle = fopen($file['tmp_name'], 'r');
                    if ($handle === false) throw new RuntimeException('File CSV tidak dapat dibaca.');
                    $first = true;
                    while (($line = fgetcsv($handle, 0, ',')) !== false) {
                        if ($first) { $headers = array_map(fn($v) => strtolower(trim((string)$v)), $line); $first = false; continue; }
                        if (count(array_filter($line, fn($v) => trim((string)$v) !== '')) === 0) continue;
                        $rows[] = array_combine(array_slice($headers, 0, count($line)), array_values($line));
                    }
                    fclose($handle);
                } else {
                    $autoload = __DIR__ . '/vendor/autoload.php';
                    if (!file_exists($autoload)) throw new RuntimeException('Pustaka Excel belum terpasang. Jalankan composer install di folder proyek.');
                    require_once $autoload;
                    $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file['tmp_name'])->getActiveSheet();
                    $data = $sheet->toArray(null, true, true, true);
                    $headers = array_map(fn($v) => strtolower(trim((string)$v)), array_shift($data));
                    foreach ($data as $line) {
                        if (count(array_filter($line, fn($v) => trim((string)$v) !== '')) === 0) continue;
                        $values = array_values($line);
                        $rows[] = array_combine(array_slice($headers, 0, count($values)), $values);
                    }
                }
                if (!$rows) throw new RuntimeException('Tidak ditemukan baris data. Pastikan baris pertama berisi nama kolom.');
                $required = ['nim','nama','program_studi','jenjang','semester','status_mahasiswa'];
                $missing = array_diff($required, array_keys($rows[0]));
                if ($missing) throw new RuntimeException('Kolom wajib belum lengkap: ' . implode(', ', $missing));
                $seen = [];
                $results = [];
                foreach ($rows as $index => $row) {
                    $issues = [];
                    foreach ($required as $field) if (trim((string)($row[$field] ?? '')) === '') $issues[] = "Kolom {$field} wajib diisi";
                    $nim = trim((string)($row['nim'] ?? ''));
                    if ($nim !== '' && isset($seen[$nim])) $issues[] = 'NIM duplikat dalam file';
                    if ($nim !== '') $seen[$nim] = true;
                    $level = strtoupper(trim((string)($row['jenjang'] ?? '')));
                    if ($level !== '' && !in_array($level, ['D1','D2','D3','D4','S1','S2','S3','PROFESI','SP-1','SP-2'], true)) $issues[] = 'Jenjang tidak sesuai daftar pemeriksaan awal';
                    $status = strtolower(trim((string)($row['status_mahasiswa'] ?? '')));
                    if ($status !== '' && !in_array($status, ['aktif','cuti','lulus','mengundurkan diri','dikeluarkan','nonaktif'], true)) $issues[] = 'Status mahasiswa tidak dikenali';
                    $results[] = ['row'=>$index+2,'nim'=>$nim,'nama'=>trim((string)($row['nama']??'')),'program'=>trim((string)($row['program_studi']??'')),'jenjang'=>$level,'semester'=>trim((string)($row['semester']??'')),'status'=>trim((string)($row['status_mahasiswa']??'')),'issues'=>$issues];
                }
                $valid = count(array_filter($results, fn($r) => !$r['issues']));
                $invalid = count($results) - $valid;
                $pdo->beginTransaction();
                $stmt = $pdo->prepare('INSERT INTO migration_batches (user_id,original_filename,total_rows,valid_rows,invalid_rows,eligible) VALUES (?,?,?,?,?,?)');
                $stmt->execute([$_SESSION['user_id'], basename($file['name']), count($results), $valid, $invalid, $invalid === 0 ? 1 : 0]);
                $batchId = (int)$pdo->lastInsertId();
                $insert = $pdo->prepare('INSERT INTO validation_results (batch_id,row_number,nim,student_name,program_study,level,semester,student_status,issues,is_valid) VALUES (?,?,?,?,?,?,?,?,?,?)');
                foreach ($results as $r) $insert->execute([$batchId,$r['row'],$r['nim'],$r['nama'],$r['program'],$r['jenjang'],$r['semester'],$r['status'],implode('; ', $r['issues']),$r['issues'] ? 0 : 1]);
                $pdo->commit();
                redirect('result.php?id=' . $batchId);
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $errors[] = $e->getMessage();
            }
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Analisis Data</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">AM</span><strong>Migration Analyzer</strong></div><nav><a href="index.php">Dashboard</a><a class="active" href="upload.php">Analisis Data</a><a href="index.php#riwayat">Riwayat Analisis</a></nav><div class="side-bottom"><a href="logout.php">Keluar</a></div></aside><main class="main"><header class="topbar"><div><span class="eyebrow">PEMERIKSAAN DATA</span><h1>Analisis Kelayakan Migrasi</h1></div><a href="index.php">← Dashboard</a></header><section class="panel upload-panel"><h2>Unggah Data Akademik</h2><p>Unggah file CSV atau Excel untuk menjalankan pemeriksaan dasar kelengkapan dan konsistensi.</p>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Pilih file (.csv, .xlsx, .xls), maksimal 5 MB</label><input type="file" name="academic_file" accept=".csv,.xlsx,.xls" required><button class="btn primary">Unggah dan Analisis</button></form>
<div class="notice"><strong>Format kolom wajib:</strong><br><code>nim, nama, program_studi, jenjang, semester, status_mahasiswa</code><br>Gunakan baris pertama sebagai header. Contoh tersedia di <a href="sample_data.csv">sample_data.csv</a>.</div></section><footer>Validasi saat ini merupakan pemeriksaan teknis awal, bukan keputusan resmi LLDIKTI.</footer></main></div></body></html>
