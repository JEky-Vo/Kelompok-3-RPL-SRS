<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

// Halaman untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilkanLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// FR-20: semua halaman di bawah ini hanya untuk petugas yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/', fn () => redirect('/booking'));

    Route::get('/booking', [BookingController::class, 'create']);
    Route::post('/booking', [BookingController::class, 'store']);
    Route::get('/booking/berhasil/{kode}', [BookingController::class, 'berhasil']);
    Route::get('/tiket/{kode}', [BookingController::class, 'tiket']);

    Route::get('/jadwal', [JadwalController::class, 'index']);
    Route::get('/jadwal/tambah', [JadwalController::class, 'create']);
    Route::post('/jadwal', [JadwalController::class, 'store']);
    Route::get('/jadwal/{jadwal}/ubah', [JadwalController::class, 'edit']);
    Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update']);

    Route::get('/riwayat', [RiwayatController::class, 'index']);
    Route::get('/riwayat/{kode}', [RiwayatController::class, 'show']);
    Route::get('/riwayat/{kode}/edit', [RiwayatController::class, 'edit']);
    Route::put('/riwayat/{kode}', [RiwayatController::class, 'update']);
});
