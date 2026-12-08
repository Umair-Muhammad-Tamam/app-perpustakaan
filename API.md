# Dokumentasi REST API — App Perpustakaan

## 1. Informasi Umum

API ini digunakan untuk mengelola data buku, anggota, peminjaman, pengembalian, dan statistik perpustakaan.

- **Base URL:** `http://127.0.0.1:8000/api`
- **Format data:** JSON
- **Header:** `Accept: application/json`
- **Content-Type:** `application/json` untuk request yang mengirim body.
- **Autentikasi:** Endpoint API pada modul ini dapat diakses tanpa login.

## 2. Daftar Endpoint

### A. Books

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/books` | Menampilkan daftar buku |
| GET | `/books/{id}` | Menampilkan detail buku |
| POST | `/books` | Menambahkan buku |
| PUT | `/books/{id}` | Memperbarui buku |
| DELETE | `/books/{id}` | Menghapus buku |

**Filter daftar buku:**

- `judul`: mencari buku berdasarkan judul.
- `category_id`: memfilter buku berdasarkan kategori.

Contoh:
`GET /books?judul=Laravel`

`GET /books?category_id=2`

**Contoh body POST dan PUT:**

```json
{
  "judul": "Buku API Laravel",
  "penulis": "Umair",
  "penerbit": "PENS Press",
  "tahun_terbit": 2026,
  "isbn": "9786029999999",
  "stok": 4,
  "category_id": 2
}
```

Field buku:
- `judul`: wajib, maksimal 200 karakter.
- `penulis`: wajib, maksimal 100 karakter.
- `penerbit`: wajib, maksimal 100 karakter.
- `tahun_terbit`: wajib, bilangan bulat minimal 1900 dan maksimal tahun berjalan.
- `isbn`: opsional.
- `stok`: wajib, bilangan bulat minimal 0.
- `category_id`: wajib dan harus tersedia pada tabel kategori.

**Contoh respons berhasil:**

```json
{
  "data": {
    "id": 16,
    "judul": "Buku API Laravel Revisi",
    "penulis": "Umair",
    "penerbit": "PENS Press",
    "tahun_terbit": 2026,
    "isbn": "9786029999999",
    "stok": 6,
    "sampul": null,
    "category": {
      "id": 2,
      "nama_kategori": "Teknologi"
    }
  }
}
```

Contoh di atas merupakan hasil pengujian update buku. Buku uji ID 16 kemudian dihapus melalui endpoint DELETE.

**Contoh respons DELETE:**

```json
{
  "message": "Buku berhasil dihapus."
}
```

### B. Members

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/members` | Menampilkan daftar anggota |
| GET | `/members/{id}` | Menampilkan detail anggota |

Data anggota yang dikembalikan meliputi:
- `id`
- `nama`
- `nim`
- `email`
- `nomor_telepon`
- `alamat`
- `status`
- `created_at`
- `updated_at`

**Contoh respons:**

```json
{
  "data": {
    "id": 2,
    "nama": "Andi Pratama",
    "nim": "202614002",
    "email": "andi.test@example.com",
    "nomor_telepon": "081234567890",
    "alamat": "Surabaya",
    "status": "aktif"
  }
}
```

### C. Loans

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/loans` | Menampilkan daftar peminjaman |
| POST | `/loans` | Menambahkan peminjaman |
| PUT | `/loans/{id}/kembalikan` | Memproses pengembalian buku |

**Contoh body POST:**

```json
{
  "member_id": 2,
  "user_id": 1,
  "tanggal_pinjam": "2026-12-08",
  "tanggal_kembali": "2026-12-15",
  "book_ids": [15]
}
```

Field peminjaman:
- `member_id`: ID anggota.
- `user_id`: ID petugas.
- `tanggal_pinjam`: tanggal peminjaman.
- `tanggal_kembali`: tanggal batas pengembalian, tidak boleh sebelum tanggal pinjam.
- `book_ids`: array ID buku yang dipinjam.

**Contoh respons POST berhasil:**

```json
{
  "data": {
    "id": 4,
    "member": {
      "id": 2,
      "nama": "Andi Pratama"
    },
    "petugas": {
      "id": 1,
      "name": "Petugas Test"
    },
    "tanggal_pinjam": "2026-12-08",
    "tanggal_kembali": "2026-12-15",
    "tanggal_dikembalikan": null,
    "status": "dipinjam"
  }
}
```

**Contoh respons pengembalian:**

Endpoint:
`PUT /loans/4/kembalikan`

Setelah pengembalian berhasil, status peminjaman berubah menjadi `dikembalikan` dan tanggal pengembalian dicatat.

```json
{
  "data": {
    "id": 4,
    "tanggal_pinjam": "2026-12-08",
    "tanggal_kembali": "2026-12-15",
    "tanggal_dikembalikan": "2026-12-08",
    "status": "dikembalikan"
  }
}
```

### D. Stats

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/stats` | Menampilkan statistik perpustakaan |

**Contoh respons hasil pengujian:**

```json
{
  "total_buku": 2,
  "total_anggota": 2,
  "peminjaman_aktif": 1
}
```

## 3. Kode Status HTTP

| Status | Keterangan |
|---|---|
| 200 OK | Request berhasil |
| 201 Created | Data berhasil dibuat |
| 404 Not Found | Data tidak ditemukan |
| 422 Unprocessable Entity | Validasi data gagal |

Contoh pengujian:
- GET `/books` menghasilkan `200 OK`.
- POST `/books` menghasilkan `201 Created`.
- POST `/books` dengan body kosong menghasilkan `422 Unprocessable Entity`.
- GET `/books/999` menghasilkan `404 Not Found`.
- PUT `/books/16` menghasilkan `200 OK`.
- DELETE `/books/16` menghasilkan `200 OK`.

## 4. Pengujian API

Seluruh 11 endpoint utama telah diuji menggunakan Postman.

Hasil pengujian:
- Books: 5 endpoint berhasil diuji.
- Members: 2 endpoint berhasil diuji.
- Loans: 3 endpoint berhasil diuji.
- Stats: 1 endpoint berhasil diuji.
- Validasi request: berhasil diuji dengan status 422.
- Data tidak ditemukan: berhasil diuji dengan status 404.

**Total: 11 endpoint utama dan 2 skenario pengujian tambahan.**
