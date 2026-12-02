# SIHADIR — Sistem Informasi Daftar Hadir Kegiatan
Diskominfo Kota Tomohon (Laravel 12, PHP 8.2+, MySQL)

## Menjalankan (XAMPP/Laragon)
1. `composer install` lalu salin `.env.example` menjadi `.env`
2. Buat database kosong `sihadir` di phpMyAdmin (atur DB_* di `.env` bila perlu).
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan storage:link`
6. `php artisan serve` → buka http://127.0.0.1:8000

Akun contoh (ganti setelah login pertama): admin/admin123, pegawai/pegawai123, pimpinan/pimpinan123.

Catatan: kontak (telepon/email) dan kop laporan resmi dapat diisi lewat `.env` (SIHADIR_TELEPON, SIHADIR_EMAIL) dan `config/sihadir.php`.
