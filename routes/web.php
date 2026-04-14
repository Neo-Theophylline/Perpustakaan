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
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/kategori-buku', [FrontendController::class, 'kategori'])->name('kategori.buku');
Route::get('/populer-buku', [FrontendController::class, 'populer'])->name('populer.buku');
Route::get('/buku/{id}', [FrontendController::class, 'detailBuku'])->name('buku.detail');

Route::middleware('auth')->group(function () {
    Route::get('/my-profile', [FrontendController::class, 'profile'])->name('fe.profile');
    Route::get('/riwayat-pinjaman', [FrontendController::class, 'borrowingHistory'])->name('fe.history');
    Route::post('/buku/{id}/pinjam', [FrontendController::class, 'storeLending'])->name('buku.pinjam');
    Route::get('/peminjaman/cetak-struk/{id}', [App\Http\Controllers\LaporanController::class, 'cetakStruk'])->name('peminjaman.cetak_struk');
    Route::get('/cetak-struk-pinjam/{id}', [LaporanController::class, 'cetakStruk'])->name('struk.pinjam');
    Route::get('/cetak-struk-kembali/{id}', [LaporanController::class, 'cetakStrukKembali'])->name('struk.kembali');



    // Upload Bukti & Kembalikan Buku (Frontend memanggil fungsi yang sama dengan Backend)
    Route::post('borrowing/{borrowing}/upload-payment', [BorrowingController::class, 'uploadFinePayment'])->name('borrowing.upload-payment');
    Route::put('borrowing/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowing.return');
});

/*

|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*

|--------------------------------------------------------------------------
| BACKEND ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::prefix('panel')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');

        Route::resources([
            'book'      => BookController::class,
            'genre'     => GenreController::class,
            'category'  => CategoryController::class,
            'borrowing' => BorrowingController::class,
        ]);

        Route::put('borrowing/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowing.approve');
        Route::put('borrowing/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowing.reject');
        Route::put('/borrowing/{borrowing}/reject-payment', [BorrowingController::class, 'rejectFinePayment'])->name('borrowing.reject-payment');
        Route::put('/borrowing/{borrowing}/verify-payment', [BorrowingController::class, 'verifyFinePayment'])->name('borrowing.verify-payment');


        // Route return sudah dicover di luar prefix panel untuk FE, namun tetap bisa diakses di sini
        Route::put('borrowing/{borrowing}/verify', [BorrowingController::class, 'verifyFinePayment'])->name('borrowing.verify');

        Route::get('/laporan/peminjaman', [LaporanController::class, 'index'])->name('laporan.peminjaman');

        Route::middleware('can:admin-only')->group(function () {
            Route::resource('user', UserController::class);
        });
    });
});
