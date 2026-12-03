@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <h1>Tambah Kategori</h1>

    <p><a href="{{ route('categories.index') }}">← Kembali ke Daftar Kategori</a></p>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}">
        @error('nama_kategori') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Simpan Kategori</button>
    </form>
@endsection