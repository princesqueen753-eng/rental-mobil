<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriMobilController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PemilikMobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('kategori', KategoriMobilController::class);
Route::resource('mobil', MobilController::class);
Route::resource('pemilik', PemilikMobilController::class);
Route::resource('pelanggan', PelangganController::class);
Route::resource('penyewaan', PenyewaanController::class);
Route::resource('pengembalian', PengembalianController::class);

Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');
