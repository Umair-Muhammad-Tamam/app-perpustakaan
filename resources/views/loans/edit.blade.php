
@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
    <h1>Edit Peminjaman #{{ $loan->id }}</h1>

    <form action="{{ route('loans.update', $loan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="tanggal_pinjam"
               value="{{ $loan->tanggal_pinjam }}">

        <div>
            <label>Anggota</label>
            <input type="text" value="{{ $loan->member->nama ?? '-' }}" disabled>
        </div>

        <div>
            <label>Tanggal Pinjam</label>
            <input type="date" value="{{ $loan->tanggal_pinjam }}" disabled>
        </div>

        <div>
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                   value="{{ old('tanggal_kembali', $loan->tanggal_kembali) }}" required>
            @error('tanggal_kembali')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Status</label>
            <select name="status" required>
                <option value="dipinjam" {{ old('status', $loan->status) == 'dipinjam' ? 'selected' : '' }}>
                    Dipinjam
                </option>
                <option value="dikembalikan" {{ old('status', $loan->status) == 'dikembalikan' ? 'selected' : '' }}>
                    Dikembalikan
                </option>
                <option value="terlambat" {{ old('status', $loan->status) == 'terlambat' ? 'selected' : '' }}>
                    Terlambat
                </option>
            </select>
            @error('status')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('loans.index') }}">Batal</a>
    </form>
@endsection
