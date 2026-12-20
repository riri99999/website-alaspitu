<?php

use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pesan', [PemesananController::class, 'create'])
    ->name('pemesanan.create');

Route::post('/pesan', [PemesananController::class, 'store'])
    ->name('pemesanan.store');

Route::get('/pesan/{kodeBooking}/pembayaran', [PemesananController::class, 'pembayaran'])
    ->name('pemesanan.pembayaran');

Route::post('/pesan/{kodeBooking}/pembayaran', [PemesananController::class, 'simpanPembayaran'])
    ->name('pemesanan.pembayaran.simpan');

Route::get('/pesan/{kodeBooking}/sukses', [PemesananController::class, 'sukses'])
    ->name('pemesanan.sukses');
