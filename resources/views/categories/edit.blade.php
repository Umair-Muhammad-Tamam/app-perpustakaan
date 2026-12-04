@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <h1>Edit Kategori</h1>

    <p><a href="{{ route('categories.index') }}">← Kembali ke Daftar Kategori</a></p>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $category->nama_kategori) }}">
        @error('nama_kategori') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $category->deskripsi) }}</textarea>
        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Perbarui Kategori</button>
    </form>
@endsection