<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [\App\Http\Controllers\ProductController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;

Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::post('products/find-by-qr', [ProductController::class, 'findByQrCode'])->name('products.find-by-qr');
    Route::resource('stock-ins', StockInController::class);
    Route::resource('stock-outs', StockOutController::class);
    Route::resource('reports', ReportController::class);
    Route::get('product-movements', [\App\Http\Controllers\ProductMovementController::class, 'index'])->name('product-movements.index');
});

require __DIR__.'/auth.php';
