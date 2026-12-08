
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <h1>Detail Anggota</h1>

    <table>
        <tr>
            <td>Nama</td>
            <td>{{ $member->nama }}</td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>{{ $member->nim }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>{{ $member->email }}</td>
        </tr>
        <tr>
            <td>Nomor Telepon</td>
            <td>{{ $member->nomor_telepon }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>{{ $member->alamat }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>{{ ucfirst($member->status) }}</td>
        </tr>
    </table>

    <h2>Riwayat Peminjaman</h2>

    @forelse ($member->loans as $loan)
        <h3>Peminjaman #{{ $loan->id }}</h3>

        <p>
            Petugas: {{ $loan->user->name ?? '-' }}
        </p>

        <p>
            Tanggal Pinjam: {{ $loan->tanggal_pinjam }}
        </p>

        <p>
            Tanggal Kembali: {{ $loan->tanggal_kembali }}
        </p>

        <p>
            Status: {{ ucfirst($loan->status) }}
        </p>

        <table>
            <tr>
                <th>Judul Buku</th>
            </tr>

            @foreach ($loan->loanItems as $item)
                <tr>
                    <td>{{ $item->book->judul }}</td>
                </tr>
            @endforeach
        </table>

    @empty
        <p>Anggota ini belum memiliki riwayat peminjaman.</p>
    @endforelse

    <p><a href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a></p>
@endsection