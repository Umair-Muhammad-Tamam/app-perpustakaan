
@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
    <h1>Profil Pengguna</h1>

    <h3>Informasi Akun</h3>

    <p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
    <p><strong>Role:</strong> {{ ucfirst(auth()->user()->role) }}</p>

    <hr>

    <h3>Ganti Password</h3>

    <form action="{{ route('profile.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Password Lama</label>
            <input type="password" name="old_password" required>
            @error('old_password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Password Baru</label>
            <input type="password" name="new_password" required>
            @error('new_password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="new_password_confirmation" required>
        </div>

        <button type="submit" class="btn">Simpan Password</button>
    </form>
@endsection
