@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <h1>Tambah Buku</h1>

    <p><a href="{{ route('books.index') }}">← Kembali ke Daftar Buku</a></p>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label>Judul Buku</label>
        <input type="text" name="judul" value="{{ old('judul') }}">
        @error('judul') <div class="error">{{ $message }}</div> @enderror

        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis') }}">
        @error('penulis') <div class="error">{{ $message }}</div> @enderror

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="{{ old('penerbit') }}">
        @error('penerbit') <div class="error">{{ $message }}</div> @enderror

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}">
        @error('tahun_terbit') <div class="error">{{ $message }}</div> @enderror

        <label>ISBN (opsional)</label>
        <input type="text" name="isbn" value="{{ old('isbn') }}">
        @error('isbn') <div class="error">{{ $message }}</div> @enderror

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', 1) }}">
        @error('stok') <div class="error">{{ $message }}</div> @enderror

        <label>Kategori</label>
        <select name="category_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category['id'] }}" @selected(old('category_id') == $category['id'])>
                    {{ $category['nama_kategori'] }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Simpan Buku</button>
    </form>
@endsection