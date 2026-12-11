<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StockMovementController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [BookController::class, 'index'])->name('books.index');

    Route::get('/stok', [StockMovementController::class, 'index'])->name('stock.index');
    Route::post('/stok', [StockMovementController::class, 'store'])->name('stock.store');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::resource('buku', BookController::class)->except(['index', 'show']);
    });

    Route::get('/buku/{buku}', [BookController::class, 'show'])->name('buku.show');
});
