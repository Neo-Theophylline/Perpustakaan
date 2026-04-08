<?php

use App\Http\Controllers\Backend\BookController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\GenreController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\BorrowingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    
    Route::resources([
        'book' => BookController::class,
        'genre' => GenreController::class,
        'category' => CategoryController::class,
        'user' => UserController::class,
        'borrowing' => BorrowingController::class,
    ]);

    Route::put('borrowing/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowing.return');
});
