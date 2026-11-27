<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanTokoController;

Route::get('/', function () {
    return view('welcome');
});

// Latihan 17: Laporan Kas Himpunan Mahasiswa
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// Tugas Mandiri 17: Laporan Penjualan Toko
Route::prefix('laporan-toko')->group(function () {
    Route::get('/', [LaporanTokoController::class, 'index']);
    Route::get('/pdf', [LaporanTokoController::class, 'exportPdf']);
    Route::get('/excel', [LaporanTokoController::class, 'exportExcel']);
});


//18 kontak
Route::get('/kontak', function () {
    return view('kontak');
});