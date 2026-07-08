<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

// Langsung arahkan ke dashboard jika sudah login
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Katalog Publik
Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
Route::get('/cards/{id}', [CardController::class, 'show'])->name('cards.show');

// Guest Area
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// Auth Area
Route::middleware('auth')->group(function () {
    // Dashboard terpusat yang membagi view
    Route::get('/dashboard', [CardController::class, 'dashboard'])->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Wishlist & Transactions
    Route::resource('wishlist', WishlistController::class);
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/{card_id}', [TransactionController::class, 'store'])->name('transactions.store');

    // Admin Area
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/cards/create', [CardController::class, 'create'])->name('cards.create');
        Route::post('/admin/cards', [CardController::class, 'store'])->name('cards.store');
        Route::get('/admin/cards/{id}/edit', [CardController::class, 'edit'])->name('cards.edit');
        Route::put('/admin/cards/{id}', [CardController::class, 'update'])->name('cards.update');
        Route::delete('/admin/cards/{id}', [CardController::class, 'destroy'])->name('cards.destroy');

        // Update Status Transaksi oleh Admin
        Route::patch('/transactions/{id}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');

        // Laporan penjualan: export PDF (chart + tabel transaksi), pakai mPDF
        Route::get('/admin/laporan/export', [ReportController::class, 'export'])->name('laporan.export');
    });
});
