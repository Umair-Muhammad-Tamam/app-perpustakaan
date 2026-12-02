
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        button { margin-top: 20px; padding: 10px 20px; background: #2563eb; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Buku</h1>

    <form action="{{ route('books.update', $book['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul Buku</label>
        <input type="text" name="judul" value="{{ old('judul', $book['judul']) }}">
        @error('judul') <div class="error">{{ $message }}</div> @enderror

        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $book['penulis']) }}">
        @error('penulis') <div class="error">{{ $message }}</div> @enderror

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="{{ old('penerbit', $book['penerbit']) }}">
        @error('penerbit') <div class="error">{{ $message }}</div> @enderror

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book['tahun_terbit']) }}">
        @error('tahun_terbit') <div class="error">{{ $message }}</div> @enderror

        <label>ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn', $book['isbn']) }}">
        @error('isbn') <div class="error">{{ $message }}</div> @enderror

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $book['stok']) }}">
        @error('stok') <div class="error">{{ $message }}</div> @enderror

        <label>Kategori</label>
        <select name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category['id'] }}" @selected(old('category_id', $book['category_id']) == $category['id'])>
                    {{ $category['nama_kategori'] }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Perbarui Buku</button>
    </form>

    <p><a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a></p>
</body>
</html>
