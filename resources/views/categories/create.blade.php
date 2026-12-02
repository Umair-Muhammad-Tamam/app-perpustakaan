
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        button { margin-top: 20px; padding: 10px 20px; background: #2563eb; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Tambah Kategori</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}">
        @error('nama_kategori') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Simpan Kategori</button>
    </form>

    <p><a href="{{ route('categories.index') }}">Kembali ke Daftar Kategori</a></p>
</body>
</html>
