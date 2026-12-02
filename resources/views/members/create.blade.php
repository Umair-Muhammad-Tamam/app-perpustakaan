
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        button { margin-top: 20px; padding: 10px 20px; background: #2563eb; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Tambah Anggota</h1>

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}">
        @error('nama') <div class="error">{{ $message }}</div> @enderror

        <label>NIM</label>
        <input type="text" name="nim" value="{{ old('nim') }}">
        @error('nim') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Nomor Telepon</label>
        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}">
        @error('nomor_telepon') <div class="error">{{ $message }}</div> @enderror

        <label>Alamat</label>
        <textarea name="alamat" rows="3">{{ old('alamat') }}</textarea>
        @error('alamat') <div class="error">{{ $message }}</div> @enderror

        <label>Status</label>
        <select name="status">
            <option value="">-- Pilih Status --</option>
            <option value="aktif" @selected(old('status') == 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status') == 'nonaktif')>Nonaktif</option>
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Simpan Anggota</button>
    </form>

    <p><a href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a></p>
</body>
</html>
