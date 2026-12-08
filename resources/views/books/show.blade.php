
@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <h1>Detail Buku</h1>

    <table>
        <tr>
            <td>Judul</td>
            <td>{{ $book->judul }}</td>
        </tr>
        <tr>
            <td>Penulis</td>
            <td>{{ $book->penulis }}</td>
        </tr>
        <tr>
            <td>Penerbit</td>
            <td>{{ $book->penerbit }}</td>
        </tr>
        <tr>
            <td>Tahun Terbit</td>
            <td>{{ $book->tahun_terbit }}</td>
        </tr>
        <tr>
            <td>ISBN</td>
            <td>{{ $book->isbn ?? '-' }}</td>
        </tr>
        <tr>
            <td>Stok</td>
            <td>{{ $book->stok }}</td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td>{{ $book->category->nama_kategori }}</td>
        </tr>
    </table>

    <p><a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a></p>
@endsection
