<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiCetakController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return redirect()->to('/admin/login');
})->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/cetak/penjualan/{id}', [TransaksiCetakController::class, 'cetakPenjualan'])->name('cetak.penjualan');
    Route::get('/cetak/pembelian/{id}', [TransaksiCetakController::class, 'cetakPembelian'])->name('cetak.pembelian');
    Route::get('/cetak/laporan', [TransaksiCetakController::class, 'cetakLaporan'])->name('cetak.laporan');
});
