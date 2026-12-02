
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; }
        td { border: 1px solid #ccc; padding: 10px; }
        td:first-child { font-weight: bold; width: 160px; }
    </style>
</head>
<body>
    <h1>Detail Buku</h1>

    <table>
        <tr><td>Judul</td><td>{{ $book['judul'] }}</td></tr>
        <tr><td>Penulis</td><td>{{ $book['penulis'] }}</td></tr>
        <tr><td>Penerbit</td><td>{{ $book['penerbit'] }}</td></tr>
        <tr><td>Tahun Terbit</td><td>{{ $book['tahun_terbit'] }}</td></tr>
        <tr><td>ISBN</td><td>{{ $book['isbn'] ?? '-' }}</td></tr>
        <tr><td>Stok</td><td>{{ $book['stok'] }}</td></tr>
        <tr><td>Kategori</td><td>{{ $book['kategori'] }}</td></tr>
    </table>

    <p><a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a></p>
</body>
</html>
