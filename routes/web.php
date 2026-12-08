<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkingController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'splash'])->name('splash');
Route::get('/cari', [ParkingController::class, 'search'])->name('parking.search');
Route::get('/parkir/{id}', [ParkingController::class, 'detail'])->whereNumber('id')->name('parking.detail');

Route::get('/daftar',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');

Route::get('/masuk',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');

// ── Google OAuth ───────────────────────────────────────────────────────────────
Route::get('/auth/google',          [AuthController::class, 'googleRedirect'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('google.callback');

// ── Protected ─────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');
});
