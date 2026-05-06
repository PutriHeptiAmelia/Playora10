<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'index'])->name('user.dashboard');
    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::get('/booking/create/{lapangan}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/riwayat', [BookingController::class, 'riwayat'])->name('booking.riwayat');
    Route::post('/pembayaran/{booking}', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [BookingController::class, 'adminIndex'])->name('admin.dashboard');
    Route::get('/lapangan', [LapanganController::class, 'adminIndex'])->name('admin.lapangan');
    Route::post('/lapangan', [LapanganController::class, 'store'])->name('admin.lapangan.store');
    Route::put('/lapangan/{lapangan}', [LapanganController::class, 'update'])->name('admin.lapangan.update');
    Route::delete('/lapangan/{lapangan}', [LapanganController::class, 'destroy'])->name('admin.lapangan.destroy');
    Route::put('/booking/{booking}/konfirmasi', [BookingController::class, 'konfirmasi'])->name('admin.booking.konfirmasi');
    Route::put('/booking/{booking}/batal', [BookingController::class, 'batal'])->name('admin.booking.batal');
    Route::put('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('admin.pembayaran.verifikasi');
    Route::put('/pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])->name('admin.pembayaran.tolak');
});