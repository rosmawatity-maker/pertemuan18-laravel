<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusQaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanBukuController;

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

Route::prefix('laporan-buku')->group(function () {
    Route::get('/', [LaporanBukuController::class, 'index']);
    Route::get('/pdf', [LaporanBukuController::class, 'exportPdf']);
    Route::get('/excel', [LaporanBukuController::class, 'exportExcel']);
});

Route::get('/kontak', function () {
    return view('kontak');
});