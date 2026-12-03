<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$totalBatches = (int)$pdo->query('SELECT COUNT(*) FROM migration_batches')->fetchColumn();
$totalRows = (int)$pdo->query('SELECT COALESCE(SUM(total_rows),0) FROM migration_batches')->fetchColumn();
$totalValid = (int)$pdo->query('SELECT COALESCE(SUM(valid_rows),0) FROM migration_batches')->fetchColumn();
$totalInvalid = (int)$pdo->query('SELECT COALESCE(SUM(invalid_rows),0) FROM migration_batches')->fetchColumn();
$recent = $pdo->query('SELECT * FROM migration_batches ORDER BY created_at DESC LIMIT 8')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard - <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">AM</span><strong>Migration Analyzer</strong></div><nav><a class="active" href="index.php">Dashboard</a><a href="upload.php">Analisis Data</a><a href="index.php#riwayat">Riwayat Analisis</a></nav><div class="side-bottom"><a href="logout.php">Keluar</a></div></aside>
<main class="main"><header class="topbar"><div><span class="eyebrow">SISTEM ANALISIS AKADEMIK</span><h1>Dashboard</h1></div><div class="user-chip"><?= e(current_user()) ?></div></header>
<section class="welcome"><div><span class="eyebrow light">LLDIKTI WILAYAH I</span><h2>Selamat datang, <?= e(current_user()) ?>.</h2><p>Kelola pemeriksaan dan analisis kelayakan migrasi data akademik.</p><a class="btn white" href="upload.php">Mulai Analisis</a></div><div class="welcome-icon">▦</div></section>
<section class="stats"><article class="stat"><span>Total batch analisis</span><strong><?= $totalBatches ?></strong><small>File yang pernah diperiksa</small></article><article class="stat"><span>Total baris data</span><strong><?= $totalRows ?></strong><small>Seluruh batch</small></article><article class="stat"><span>Baris valid</span><strong><?= $totalValid ?></strong><small>Memenuhi pemeriksaan dasar</small></article><article class="stat"><span>Baris bermasalah</span><strong><?= $totalInvalid ?></strong><small>Perlu diperiksa</small></article></section>
<section class="panel" id="riwayat"><div class="panel-head"><div><h2>Riwayat Analisis</h2><p>Delapan pemeriksaan terakhir</p></div><a href="upload.php">+ Analisis baru</a></div>
<div class="table-wrap"><table><thead><tr><th>Nama file</th><th>Total baris</th><th>Valid</th><th>Bermasalah</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="6" class="empty">Belum ada analisis. Unggah file Excel atau CSV untuk memulai.</td></tr><?php else: foreach ($recent as $batch): ?><tr><td><?= e($batch['original_filename']) ?></td><td><?= (int)$batch['total_rows'] ?></td><td><?= (int)$batch['valid_rows'] ?></td><td><?= (int)$batch['invalid_rows'] ?></td><td><span class="pill <?= $batch['eligible'] ? 'good' : 'bad' ?>"><?= $batch['eligible'] ? 'Layak (pemeriksaan dasar)' : 'Perlu perbaikan' ?></span></td><td><?= e($batch['created_at']) ?></td></tr><?php endforeach; endif; ?>
</tbody></table></div></section>
<footer>Academic Migration Analyzer · Prototipe penelitian PPL menggunakan pendekatan RAD</footer></main></div></body></html>
