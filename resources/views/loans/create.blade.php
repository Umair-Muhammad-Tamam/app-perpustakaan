
@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <h1>Tambah Peminjaman</h1>

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div>
            <label>Anggota</label>
            <select name="member_id" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->nama }} ({{ $member->nim }})
                    </option>
                @endforeach
            </select>
            @error('member_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Petugas</label>
            <select name="user_id" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam"
                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
            @error('tanggal_pinjam')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                   value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
            @error('tanggal_kembali')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Pilih Buku</label>
            @forelse ($books as $book)
                <div>
                    <input type="checkbox"
                           name="book_ids[]"
                           value="{{ $book->id }}"
                           id="book_{{ $book->id }}"
                           {{ in_array($book->id, old('book_ids', [])) ? 'checked' : '' }}>
                    <label for="book_{{ $book->id }}">
                        {{ $book->judul }} (Stok: {{ $book->stok }})
                    </label>
                </div>
            @empty
                <p>Tidak ada buku yang tersedia.</p>
            @endforelse
            @error('book_ids')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Peminjaman</button>
        <a href="{{ route('loans.index') }}">Batal</a>
    </form>
@endsection
