
@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h1>Edit Buku</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul Buku</label>
        <input type="text" name="judul" value="{{ old('judul', $book->judul) }}">
        @error('judul') <div class="error">{{ $message }}</div> @enderror

        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}">
        @error('penulis') <div class="error">{{ $message }}</div> @enderror

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}">
        @error('penerbit') <div class="error">{{ $message }}</div> @enderror

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}">
        @error('tahun_terbit') <div class="error">{{ $message }}</div> @enderror

        <label>ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
        @error('isbn') <div class="error">{{ $message }}</div> @enderror

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $book->stok) }}">
        @error('stok') <div class="error">{{ $message }}</div> @enderror

        <label>Kategori</label>
        <select name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Perbarui Buku</button>
    </form>

    <p><a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a></p>
@endsection
