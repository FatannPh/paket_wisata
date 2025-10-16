<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;

Route::get('/', [PackageController::class, 'home'])->name('home');

Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket/{slug}', [PackageController::class, 'show'])->name('packages.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/checkout/{slug}', [BookingController::class, 'create'])->name('checkout.create');
    Route::post('/checkout/{slug}', [BookingController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan-saya', [BookingController::class, 'mine'])->name('orders.mine');

    // ⬇️ PINDAHKAN KE SINI (auth), BUKAN guest
    Route::post('/orders/{booking}/upload-proof', [BookingController::class, 'uploadProof'])
        ->whereNumber('booking')
        ->name('orders.uploadProof');
});
