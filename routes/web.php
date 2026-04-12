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
        use App\Http\Controllers\LaporanController;


/*

|--------------------------------------------------------------------------
| FRONTEND ROUTES (Akses Publik & Member)
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/kategori-buku', [FrontendController::class, 'kategori'])->name('kategori.buku');
Route::get('/populer-buku', [FrontendController::class, 'populer'])->name('populer.buku');
Route::get('/buku/{id}', [FrontendController::class, 'detailBuku'])->name('buku.detail');

Route::middleware('auth')->group(function () {
    Route::get('/my-profile', [FrontendController::class, 'profile'])->name('fe.profile');
    
    // Route Riwayat Pinjaman & Cetak Struk Mandiri oleh User
    Route::get('/riwayat-pinjaman', [FrontendController::class, 'borrowingHistory'])->name('fe.history');
    
    Route::post('/buku/{id}/pinjam', [FrontendController::class, 'storeLending'])->name('buku.pinjam');
    
    // Route Member untuk Upload Bukti Pembayaran Denda dari FE
    Route::post('borrowing/{borrowing}/upload-payment', [BorrowingController::class, 'uploadFinePayment'])->name('borrowing.upload-payment');
});

/*

|--------------------------------------------------------------------------
| AUTH ROUTES (Login & Logout)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*

|--------------------------------------------------------------------------
| BACKEND ROUTES (Dashboard & Management)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::prefix('panel')->group(function () {
        
        // Dashboard & User Profile
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');

        // Master Data Resources
        Route::resources([
            'book'      => BookController::class,
            'genre'     => GenreController::class,
            'category'  => CategoryController::class,
            'borrowing' => BorrowingController::class,
        ]);

        /* --- ALUR PEMINJAMAN CUSTOM --- */
        
        // Cetak Struk Oleh Admin/Petugas
        Route::get('borrowing/{id}/cetak', [BorrowingController::class, 'cetakStruk'])->name('borrowing.cetak');

        // 1. Approve & Reject (Oleh Petugas untuk Status Pending)
        Route::put('borrowing/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowing.approve');
        Route::put('borrowing/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowing.reject');

        // 2. Pengembalian Buku & Cek Denda
        Route::put('borrowing/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowing.return');

        // 3. Verifikasi Pembayaran (Oleh Petugas untuk Status Menunggu Verifikasi)
        Route::put('borrowing/{borrowing}/verify', [BorrowingController::class, 'verifyFinePayment'])->name('borrowing.verify');

// Satu route ini sudah bisa buat Filter (di web) dan Cetak (PDF)
Route::get('/laporan/peminjaman', [LaporanController::class, 'index'])->name('laporan.peminjaman');


        /* --- AKSES ADMIN SAJA --- */
        Route::middleware('can:admin-only')->group(function () {
            Route::resource('user', UserController::class);
        });
    });
});
