# Sistem Informasi E-Perpustakaan & Pelaporan (Laravel)

Aplikasi web berbasis framework Laravel untuk mengelola inventaris koleksi buku perpustakaan, filter kategori data, serta fitur pelaporan siap cetak dalam format **PDF (DomPDF)**, **Excel/CSV (UTF-8 BOM)**, dan **Cetak Langsung (`@media print`)**.

## Identitas Pengembang
- **Nama:** Rosmawati Pasaribu
- **Program Studi:** Teknik Informatika – Universitas Pamulang
- **Mata Kuliah:** Pemrograman Web 2 (Pertemuan 18 – Git & GitHub)

## Cara Menjalankan Proyek Secara Lokal
1. Clone repositori ini ke folder `C:\laragon\www\`:
   ```bash
   git clone [https://github.com/rosmawatity-maker/pertemuan18-laravel.git](https://github.com/USERNAME_KAMU/pertemuan18-laravel.git)
   ```
2. Masuk ke direktori proyek dan instal dependensi Composer:
   ```bash
   cd pertemuan18-laravel
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, atur koneksi database MySQL (`db_pertemuan18`), lalu generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```
4. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```