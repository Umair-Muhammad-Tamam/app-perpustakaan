
@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <h1>Daftar Peminjaman</h1>

    <p>
        <a href="{{ route('loans.create') }}">+ Tambah Peminjaman</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Buku</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->member->nama ?? '-' }}</td>
                    <td>{{ $loan->user->name ?? '-' }}</td>
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>{{ $loan->tanggal_kembali }}</td>
                    <td>
    <span class="badge badge-{{ $loan->status }}">
        {{ ucfirst($loan->status) }}
    </span>
</td>
                    <td>
                        @foreach ($loan->loanItems as $item)
                            {{ $item->book->judul ?? 'Buku tidak ditemukan' }}<br>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('loans.show', $loan->id) }}">Detail</a> |
                        <a href="{{ route('loans.edit', $loan->id) }}">Edit</a>

                        @if ($loan->status === 'dipinjam')
                            <form action="{{ route('loans.kembalikan', $loan->id) }}"
                                  method="POST"
                                  style="display: inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit">Kembalikan</button>
                            </form>
                        @endif

                        <form action="{{ route('loans.destroy', $loan->id) }}"
                              method="POST"
                              style="display: inline;"
                              onsubmit="return confirm('Yakin ingin menghapus peminjaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links() }}
@endsection
