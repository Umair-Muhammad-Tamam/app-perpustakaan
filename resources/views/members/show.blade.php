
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

    <p><a href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a></p>
@endsection
