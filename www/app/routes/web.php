<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Placeholder sementara agar redirect setelah login tidak error sebelum anggota lain selesai
    Route::get('/pasien/booking', fn () => 'Halaman Booking Pasien (Sedang dikerjakan Anggota 3)')->name('pasien.booking.create');
    Route::get('/admin/verifikasi', fn () => 'Halaman Verifikasi Admin (Sedang dikerjakan Anggota 4)')->name('admin.verifikasi.index');
    Route::get('/psikolog/jadwal', fn () => 'Halaman Jadwal Psikolog (Sedang dikerjakan Anggota 5)')->name('psikolog.jadwal');
});