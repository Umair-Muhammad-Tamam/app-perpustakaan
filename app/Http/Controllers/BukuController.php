<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $nama = 'Ahmad';
        $nrp = '14';

        return view('contoh', compact('nama', 'nrp'));
    }

    public function show($id, $judul)
    {
        return view('detail-buku', compact('id', 'judul'));
    }
}