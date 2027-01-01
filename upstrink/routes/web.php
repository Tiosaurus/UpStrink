<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// === FC-1: Landing Page (Halaman Publik) ===
Route::get('/', [HomeController::class, 'index'])->name('home');
// === END FC-1 ===
