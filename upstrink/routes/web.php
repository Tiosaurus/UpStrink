<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// === FC-1: Landing Page (Halaman Publik) ===
Route::get('/', [HomeController::class, 'index'])->name('home');
// === END FC-1 ===

// === FC-2: Autentikasi & Role Middleware ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Batasi maksimal 5 percobaan login per menit untuk mencegah brute-force
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard minimal sementara untuk verifikasi redirect role FC-2 sebelum Gelombang 2/3 di-merge
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::view('/dashboard', 'auth.user-dashboard')->name('dashboard');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'auth.admin-dashboard')->name('dashboard');
    });
// === END FC-2 ===
