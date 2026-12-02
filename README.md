# App Perpustakaan

Project **App Perpustakaan** merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel 12 untuk memenuhi tugas Workshop Pemrograman Framework di Politeknik Elektronika Negeri Surabaya (PENS).

## Teknologi yang Digunakan

- PHP 8.2
- Laravel 12
- MySQL / MariaDB
- Composer
- Git dan GitHub

## Persyaratan Sistem

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB
- Node.js dan NPM

## Cara Menjalankan Proyek

1. Clone repository:

   ```bash
   git clone https://github.com/Umair-Muhammad-Tamam/app-perpustakaan.git
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd app-perpustakaan
   ```

3. Instal dependensi PHP:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database pada file `.env`, sesuaikan nama database, username, dan password MySQL.

7. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

8. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

9. Buka aplikasi melalui `http://127.0.0.1:8000`.

## Konsep MVC

MVC (Model-View-Controller) adalah pola arsitektur yang memisahkan aplikasi menjadi tiga bagian. Model bertugas mengelola data dan interaksi dengan database, View bertugas menampilkan antarmuka kepada pengguna, sedangkan Controller mengatur alur aplikasi serta menghubungkan Model dan View.

## Informasi Proyek

- Mata Kuliah: Workshop Pemrograman Framework
- Framework: Laravel 12
- Repository: [app-perpustakaan](https://github.com/Umair-Muhammad-Tamam/app-perpustakaan)
- Branch pengembangan: `dev`