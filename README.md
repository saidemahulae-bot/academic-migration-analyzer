# Academic Migration Analyzer

**Perancangan Sistem Analisis Kelayakan Migrasi Data Akademik Berbasis Web pada LLDIKTI Wilayah I.**

Prototipe penelitian untuk mengunggah data akademik, menjalankan pemeriksaan teknis awal, dan menyajikan ringkasan hasil. Status “lolos pemeriksaan dasar” bukan keputusan resmi LLDIKTI dan belum berarti data dapat langsung dimigrasikan ke sistem tujuan.

## Fitur prototipe
- Setup akun administrator satu kali.
- Login, logout, dan proteksi halaman.
- Dashboard ringkasan batch analisis.
- Impor CSV dan XLSX/XLS (XLSX/XLS memerlukan PhpSpreadsheet).
- Validasi kelengkapan kolom, NIM duplikat, jenjang, dan status mahasiswa.
- Detail hasil pemeriksaan per baris dan cetak laporan.
- Contoh data sintetis pada `sample_data.csv`.

## Teknologi
- PHP 8.1+
- MySQL 8+ atau MariaDB
- PDO
- PhpSpreadsheet (untuk XLSX/XLS)
- CSS responsif (tanpa framework CSS wajib)

## Instalasi di Laragon
1. Clone repository ke `C:\laragon\www\academic-migration-analyzer`.
2. Jalankan Laragon (Apache dan MySQL).
3. Buka phpMyAdmin, buat database `academic_migration`, lalu import `database/schema.sql`.
4. Salin `config/local.example.php` menjadi `config/local.php`, lalu sesuaikan host, nama database, username, dan password. File `local.php` diabaikan Git agar kredensial tidak ikut dipublikasikan. Default lokal Laragon sering menggunakan user `root` dengan password kosong, tetapi verifikasi konfigurasi lokalmu.
5. Untuk dukungan XLSX/XLS, pastikan Composer terpasang lalu jalankan `composer install` di folder proyek. CSV dapat digunakan tanpa Composer.
6. Buka `http://localhost/academic-migration-analyzer/setup.php` dan buat akun administrator dengan password minimal 10 karakter.
7. Setelah akun berhasil dibuat, hapus `setup.php` dari server.
8. Buka `http://localhost/academic-migration-analyzer/login.php` untuk masuk.

## Format file
Baris pertama adalah header. Gunakan kolom berikut secara persis:
`nim,nama,program_studi,jenjang,semester,status_mahasiswa`

Contoh data sintetis tersedia pada `sample_data.csv`. Kolom wajib: NIM, nama, program studi, jenjang, semester, status mahasiswa. Maksimum ukuran unggahan saat ini 5 MB.

## Aturan validasi yang saat ini diterapkan
- Semua enam kolom wajib diisi.
- NIM duplikat dalam satu file ditandai.
- Jenjang diperiksa terhadap daftar awal D1, D2, D3, D4, S1, S2, S3, PROFESI, SP-1, SP-2.
- Status mahasiswa diperiksa terhadap daftar awal aktif, cuti, lulus, mengundurkan diri, dikeluarkan, nonaktif.

**Penting untuk penelitian:** aturan di atas adalah aturan teknis awal yang tertanam dalam prototipe, bukan kutipan atau ketentuan resmi LLDIKTI. Sebelum menyimpulkan kelayakan migrasi, aturan harus divalidasi bersama pihak LLDIKTI Wilayah I dan didukung dokumen/pedoman serta data penelitian yang sah. Prototipe ini belum melakukan migrasi data ke sistem tujuan.

## Keamanan
Jangan memasukkan data mahasiswa asli, kredensial, atau data pribadi ke repository publik. Gunakan data sintetis untuk demonstrasi. Untuk deployment, gunakan HTTPS, password kuat, backup database, batasi akses file konfigurasi, dan hapus `setup.php` setelah akun dibuat.
