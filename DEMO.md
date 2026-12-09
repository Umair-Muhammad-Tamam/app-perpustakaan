# DEMO - Aplikasi Perpustakaan

Dokumen ini berisi skenario demonstrasi aplikasi Perpustakaan Digital Kampus yang dikembangkan menggunakan Laravel 12.

## 1. Persiapan Demonstrasi

Sebelum demonstrasi dimulai:

1. Pastikan database sudah aktif.
2. Jalankan server aplikasi web:

   ```bash
   php artisan serve --port=8000
   ```

3. Jalankan server API internal pada terminal terpisah:

   ```bash
   php artisan serve --port=8011
   ```

4. Buka aplikasi melalui http://127.0.0.1:8000.

## 2. Skenario Demonstrasi

### A. Login Admin

- Buka halaman login.
- Masukkan akun admin.
- Tunjukkan bahwa admin berhasil masuk ke aplikasi.

### B. Dashboard Statistik

- Tampilkan halaman Dashboard.
- Perlihatkan jumlah total buku, anggota, dan peminjaman aktif.
- Jelaskan bahwa statistik diperoleh melalui REST API `GET /api/stats`.

### C. Mengelola Kategori

- Buka menu Kategori.
- Tambahkan kategori baru.
- Tunjukkan bahwa kategori berhasil disimpan.

### D. Mengelola Buku

- Buka menu Buku.
- Tambahkan buku baru dengan mengisi data yang diperlukan.
- Tunjukkan buku yang berhasil ditambahkan pada daftar buku.

### E. Mengelola Anggota

- Buka menu Anggota.
- Tambahkan anggota baru.
- Tunjukkan data anggota yang berhasil disimpan.

### F. Membuat Peminjaman

- Buka menu Peminjaman.
- Buat transaksi peminjaman dengan memilih anggota, buku, dan tanggal peminjaman serta pengembalian.
- Tunjukkan transaksi yang berhasil dibuat.

### G. Menampilkan Peminjaman Aktif

- Tampilkan daftar peminjaman.
- Perlihatkan transaksi yang masih berstatus dipinjam.

### H. Mengembalikan Buku

- Pilih transaksi peminjaman yang akan dikembalikan.
- Jalankan proses pengembalian.
- Tunjukkan perubahan status menjadi dikembalikan.

### I. Laporan Peminjaman

- Buka menu Laporan.
- Tunjukkan data peminjaman yang diambil melalui REST API `GET /api/loans`.
- Tunjukkan navigasi pagination pada laporan.

### J. Demonstrasi REST API

Gunakan Postman untuk menunjukkan beberapa endpoint API:

- `GET /api/books` - Menampilkan daftar buku.
- `GET /api/members` - Menampilkan daftar anggota.
- `GET /api/loans` - Menampilkan daftar peminjaman.
- `GET /api/stats` - Menampilkan statistik perpustakaan.

Tunjukkan juga contoh respons API dan validasi request jika diperlukan.

## 3. Penutup

Demonstrasi ini memperlihatkan fitur utama aplikasi Perpustakaan Digital Kampus, mulai dari autentikasi, pengelolaan data, transaksi peminjaman dan pengembalian, dashboard statistik, laporan berbasis REST API, hingga pengujian endpoint API menggunakan Postman.
