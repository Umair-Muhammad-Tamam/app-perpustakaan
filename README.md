# App Perpustakaan

Project **App Perpustakaan** merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel 12 untuk memenuhi tugas Workshop Pemrograman Framework di Politeknik Elektronika Negeri Surabaya (PENS).

Aplikasi ini menyediakan pengelolaan data buku, kategori, anggota, peminjaman, pengembalian, dashboard statistik, laporan peminjaman, serta REST API.

## Teknologi yang Digunakan

- PHP 8.2
- Laravel 12
- MySQL / MariaDB
- Composer
- Node.js dan NPM
- Git dan GitHub

## Persyaratan Sistem

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB
- Node.js dan NPM
- Git

## Cara Instalasi dan Menjalankan Proyek

### 1. Clone Repository

```bash
git clone https://github.com/Umair-Muhammad-Tamam/app-perpustakaan.git
```

### 2. Masuk ke Direktori Proyek

```bash
cd app-perpustakaan
```

### 3. Instal Dependensi

```bash
composer install
```

### 4. Siapkan File Environment

```bash
cp .env.example .env
```

### 5. Buat Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buka file `.env`, lalu sesuaikan konfigurasi database dengan lingkungan lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `db_perpustakaan` sudah dibuat pada MySQL atau MariaDB.

### 7. Konfigurasi Internal API

Tambahkan atau pastikan konfigurasi berikut tersedia di file `.env`:

```env
INTERNAL_API_URL=http://127.0.0.1:8011
```

Konfigurasi ini digunakan aplikasi web untuk mengambil data statistik dan laporan peminjaman melalui REST API internal.

### 8. Jalankan Migrasi dan Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut membuat tabel database dan mengisi data awal menggunakan seeder.

### 9. Jalankan Dua Server Laravel

Aplikasi menggunakan dua server Laravel agar permintaan API internal tidak menyebabkan server web mengalami deadlock.

**Terminal pertama — Server aplikasi web:**

```bash
php artisan serve --port=8000
```

**Terminal kedua — Server API internal:**

```bash
php artisan serve --port=8011
```

Biarkan kedua terminal tetap berjalan selama aplikasi digunakan.

### 10. Akses Aplikasi

Buka alamat berikut pada browser:

- Aplikasi web: http://127.0.0.1:8000
- API statistik: http://127.0.0.1:8011/api/stats
- API peminjaman: http://127.0.0.1:8011/api/loans

## Fitur Aplikasi

- Autentikasi login dan logout.
- Pengelolaan kategori buku.
- Pengelolaan data buku.
- Pengelolaan data anggota.
- Pengelolaan peminjaman dan pengembalian buku.
- Riwayat peminjaman anggota.
- Dashboard statistik.
- Laporan peminjaman yang mengonsumsi REST API.
- Pagination pada daftar buku, anggota, dan laporan.
- REST API untuk buku, anggota, peminjaman, dan statistik.
- Hak akses berdasarkan role admin dan petugas.

## Konsep MVC

MVC (Model-View-Controller) adalah pola arsitektur yang memisahkan aplikasi menjadi tiga bagian:

- **Model:** Mengelola data dan interaksi dengan database.
- **View:** Menampilkan antarmuka kepada pengguna.
- **Controller:** Mengatur alur aplikasi serta menghubungkan Model dan View.

## Informasi Proyek

- Mata Kuliah: Workshop Pemrograman Framework
- Institusi: Politeknik Elektronika Negeri Surabaya (PENS)
- Framework: Laravel 12
- Repository: [app-perpustakaan](https://github.com/Umair-Muhammad-Tamam/app-perpustakaan)
- Branch pengembangan: `dev`
