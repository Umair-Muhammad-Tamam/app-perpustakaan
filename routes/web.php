<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::get('/', [BukuController::class, 'index']);

Route::get('/buku/{id}/{judul}', [BukuController::class, 'show']);
