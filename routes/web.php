<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\AccountController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'splash'])->name('splash');
Route::get('/cari', [ParkingController::class, 'search'])->name('parking.search');
Route::get('/parkir/{id}', [ParkingController::class, 'detail'])->whereNumber('id')->name('parking.detail');

// ── Reservations API (MySQL) ──────────────────────────────────────────────────
Route::get('/reservasi',           [ParkingController::class, 'myReservations'])->name('reservations.index');
Route::post('/reservasi',          [ParkingController::class, 'storeReservation'])->name('reservations.store');
Route::delete('/reservasi/{code}', [ParkingController::class, 'cancelReservation'])->name('reservations.cancel');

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

    // ── Account Menu Pages ────────────────────────────────────────────────────
    Route::prefix('akun')->name('account.')->group(function () {
        Route::get('/sesi-parkir',              [AccountController::class, 'sessions'])->name('sessions');
        Route::post('/sesi-parkir/{code}/batal',[AccountController::class, 'cancelSession'])->name('sessions.cancel');

        Route::get('/parkir-bulanan',           [AccountController::class, 'monthly'])->name('monthly');

        Route::get('/favorit',                  [AccountController::class, 'favorites'])->name('favorites');
        Route::post('/favorit/toggle',          [AccountController::class, 'toggleFavorite'])->name('favorites.toggle');

        Route::get('/profil',                   [AccountController::class, 'profile'])->name('profile');
        Route::post('/profil',                  [AccountController::class, 'updateProfile'])->name('profile.update');

        Route::get('/pembayaran',               [AccountController::class, 'payments'])->name('payments');
        Route::post('/pembayaran',              [AccountController::class, 'storePayment'])->name('payments.store');
        Route::post('/pembayaran/{id}/utama',   [AccountController::class, 'defaultPayment'])->whereNumber('id')->name('payments.default');
        Route::delete('/pembayaran/{id}',       [AccountController::class, 'destroyPayment'])->whereNumber('id')->name('payments.destroy');

        Route::get('/kendaraan',                [AccountController::class, 'vehicles'])->name('vehicles');
        Route::post('/kendaraan',               [AccountController::class, 'storeVehicle'])->name('vehicles.store');
        Route::post('/kendaraan/{id}/utama',    [AccountController::class, 'defaultVehicle'])->whereNumber('id')->name('vehicles.default');
        Route::delete('/kendaraan/{id}',        [AccountController::class, 'destroyVehicle'])->whereNumber('id')->name('vehicles.destroy');
    });
});
