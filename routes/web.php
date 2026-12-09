
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Login dan Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang wajib login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Buku
    Route::resource('books', BookController::class);

    // Anggota
    Route::resource('members', MemberController::class);

    // Laporan Peminjaman
Route::get('/loans/report', [LoanController::class, 'report'])
    ->name('loans.report');
    // Peminjaman
    Route::resource('loans', LoanController::class);

    Route::put('/loans/{id}/kembalikan', [LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');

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
