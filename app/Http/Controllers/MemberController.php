<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;

class MemberController extends Controller
{
    private array $members = [
        [
            'id' => 1,
            'nama' => 'Ahmad Fauzi',
            'nim' => '2025001',
            'email' => 'ahmad@example.com',
            'nomor_telepon' => '081234567890',
            'alamat' => 'Surabaya',
            'status' => 'aktif',
        ],
        [
            'id' => 2,
            'nama' => 'Siti Aminah',
            'nim' => '2025002',
            'email' => 'siti@example.com',
            'nomor_telepon' => '081234567891',
            'alamat' => 'Sidoarjo',
            'status' => 'aktif',
        ],
        [
            'id' => 3,
            'nama' => 'Budi Santoso',
            'nim' => '2025003',
            'email' => 'budi@example.com',
            'nomor_telepon' => '081234567892',
            'alamat' => 'Gresik',
            'status' => 'nonaktif',
        ],
    ];

    public function index()
    {
        $members = $this->members;
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(StoreMemberRequest $request)
    {
        $validated = $request->validated();

        return redirect()->route('members.index')
            ->with('success', "Anggota \"{$validated['nama']}\" berhasil ditambahkan (data dummy, belum tersimpan ke database).");
    }
}
