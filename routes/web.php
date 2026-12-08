
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Login dan Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang wajib login
Route::middleware('auth')->group(function () {

    // Buku
    Route::resource('books', BookController::class);

    // Anggota
    Route::resource('members', MemberController::class);

    // Peminjaman
    Route::resource('loans', LoanController::class);

    Route::put('/loans/{id}/kembalikan', [LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');

    // Profil (akan dibuat pada tahap berikutnya)
    // Route profil ditambahkan nanti.

    // Profil dan ganti password
Route::get('/profil', [ProfileController::class, 'show'])
    ->name('profile.show');

Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
    ->name('profile.password');

    // Khusus Admin
    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::prefix('admin')->group(function () {
            Route::get('/info', function () {
                return 'Halaman informasi admin';
            });
        });
    });
});
