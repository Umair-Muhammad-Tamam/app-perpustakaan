
@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <h1>Detail Peminjaman #{{ $loan->id }}</h1>

    <table>
        <tr>
            <td>Anggota</td>
            <td>{{ $loan->member->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Petugas</td>
            <td>{{ $loan->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Pinjam</td>
            <td>{{ $loan->tanggal_pinjam }}</td>
        </tr>
        <tr>
            <td>Tanggal Kembali</td>
            <td>{{ $loan->tanggal_kembali }}</td>
        </tr>
        <tr>
            <td>Tanggal Dikembalikan</td>
            <td>{{ $loan->tanggal_dikembalikan ?? '-' }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>{{ ucfirst($loan->status) }}</td>
        </tr>
    </table>

    <h2>Daftar Buku</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Judul Buku</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loan->loanItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->book->judul ?? 'Buku tidak ditemukan' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Tidak ada buku dalam peminjaman ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('loans.index') }}">Kembali ke Daftar Peminjaman</a></p>
@endsection
