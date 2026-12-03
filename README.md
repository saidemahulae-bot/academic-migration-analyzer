# Academic Migration Analyzer

Sistem Analisis Kelayakan Migrasi Data Akademik Berbasis Web pada LLDIKTI Wilayah I.

Aplikasi prototipe akademik untuk memeriksa kelengkapan dan konsistensi data sebelum migrasi. Hasil merupakan rekomendasi berdasarkan aturan prototipe, bukan keputusan resmi LLDIKTI.

## Teknologi
- PHP 8.1+
- MySQL 8+ / MariaDB
- Bootstrap 5
- PhpSpreadsheet untuk XLSX/XLS; CSV tanpa dependensi tambahan

## Instalasi Laragon
1. Clone repository ke `C:\laragon\www\academic-migration-analyzer`.
2. Buat database `academic_migration` melalui phpMyAdmin dan import `database/schema.sql`.
3. Salin `config/config.example.php` menjadi `config/config.php`, lalu sesuaikan kredensial database.
4. Jalankan `composer install` untuk mengaktifkan pembacaan XLSX/XLS.
5. Buka `http://localhost/academic-migration-analyzer/setup.php` satu kali untuk membuat administrator.
6. Setelah akun dibuat, hapus `setup.php` dari server.
7. Login melalui `login.php`.

CSV dapat digunakan tanpa Composer. XLSX/XLS membutuhkan PhpSpreadsheet.

## Format kolom
Baris pertama harus berisi header. Kolom yang dikenali: NIM, Nama Mahasiswa, Kode Program Studi, Nama Program Studi, Kode Perguruan Tinggi, Nama Perguruan Tinggi, Semester, Status Mahasiswa, Tahun Akademik. NIM dan Nama Mahasiswa wajib ada.

## Aturan validasi awal
- NIM, nama mahasiswa, kode program studi, dan kode perguruan tinggi wajib diisi.
- Semester harus berupa angka 1–14 jika diisi.
- Tahun akademik harus berformat YYYY/YYYY jika diisi.
- NIM duplikat dalam satu berkas ditandai.

Aturan ini harus dikonfirmasi dan disesuaikan dengan pedoman resmi serta kebutuhan LLDIKTI Wilayah I sebelum penggunaan operasional.

## Keamanan
Jangan unggah data mahasiswa asli, kredensial, `config/config.php`, atau berkas data ke repository publik. Gunakan HTTPS, password kuat, backup, dan pembatasan akses hosting. Aplikasi ini belum terintegrasi dengan sistem resmi LLDIKTI dan belum melakukan migrasi ke sistem tujuan.
