<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\BookController;
use App\Http\Controllers\Backend\GenreController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\BorrowingController;
use App\Http\Controllers\Backend\DashboardController;

// --- FRONTEND (Akses Publik) ---
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/kategori-buku', [FrontendController::class, 'kategori'])->name('kategori.buku');
Route::get('/populer-buku', [FrontendController::class, 'populer'])->name('populer.buku');
Route::get('/buku/{id}', [FrontendController::class, 'detailBuku'])->name('buku.detail');

// --- FRONTEND (Auth Required) ---
Route::middleware('auth')->group(function () {
    Route::get('/my-profile', [FrontendController::class, 'profile'])->name('fe.profile');
    Route::post('/buku/{id}/pinjam', [FrontendController::class, 'storeLending'])->name('buku.pinjam');
});




// --- GUEST ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- BACKEND (Auth Required) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('panel')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');

        Route::resources([
            'book'      => BookController::class,
            'genre'     => GenreController::class,
            'category'  => CategoryController::class,
            'borrowing' => BorrowingController::class,
        ]);

        Route::put('borrowing/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowing.return');

        // AKSES ADMIN SAJA
        Route::middleware('can:admin-only')->group(function () {
            Route::resource('user', UserController::class);
        });
    });
});
