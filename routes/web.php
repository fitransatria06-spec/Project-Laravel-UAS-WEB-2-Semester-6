<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/products/pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');
    Route::resource('products', ProductController::class);

    // Satu halaman transaksi (form + daftar transaksi) di dalam ProductController
    Route::get('/transactions', [ProductController::class, 'transactions'])->name('transactions.index');
    Route::post('/transactions', [ProductController::class, 'storeTransaction'])->name('transactions.store');
    Route::get('/transactions/pdf', [ProductController::class, 'exportTransactionsPdf'])->name('transactions.pdf');
});