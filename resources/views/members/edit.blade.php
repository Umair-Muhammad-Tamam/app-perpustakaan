
@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <h1>Edit Anggota</h1>

    <p><a href="{{ route('members.index') }}">← Kembali ke Daftar Anggota</a></p>

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $member->nama) }}">
        @error('nama') <div class="error">{{ $message }}</div> @enderror

        <label>NIM</label>
        <input type="text" name="nim" value="{{ old('nim', $member->nim) }}">
        @error('nim') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $member->email) }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Nomor Telepon</label>
        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $member->nomor_telepon) }}">
        @error('nomor_telepon') <div class="error">{{ $message }}</div> @enderror

        <label>Alamat</label>
        <textarea name="alamat" rows="3">{{ old('alamat', $member->alamat) }}</textarea>
        @error('alamat') <div class="error">{{ $message }}</div> @enderror

        <label>Status</label>
        <select name="status">
            <option value="aktif" @selected(old('status', $member->status) == 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $member->status) == 'nonaktif')>Nonaktif</option>
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Perbarui Anggota</button>
    </form>
@endsection
