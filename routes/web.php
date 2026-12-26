<?php

use App\Http\Controllers\PemesananController;
use App\Http\Controllers\TestingPembayaranController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});

// PEMESANAN
Route::get('/pesan', [PemesananController::class, 'create'])
    ->name('pemesanan.create');

Route::get('/pesan-premium', [PemesananController::class, 'createPremium'])
    ->name('pemesanan.premium');

Route::post('/pesan', [PemesananController::class, 'store'])
    ->name('pemesanan.store');

// PEMBAYARAN
Route::get('/pesan/{kodeBooking}/pembayaran', [PemesananController::class, 'pembayaran'])
    ->name('pemesanan.pembayaran');

Route::post('/pesan/{kodeBooking}/pembayaran', [PemesananController::class, 'simpanPembayaran'])
    ->name('pemesanan.pembayaran.simpan');

// KONFIRMASI
Route::get('/pesan/{kodeBooking}/sukses', [PemesananController::class, 'sukses'])
    ->name('pemesanan.sukses');

// RIWAYAT
Route::get('/riwayat-pemesanan', [PemesananController::class, 'riwayat'])
    ->name('pemesanan.riwayat');

Route::get('/pesan/{kodeBooking}/detail', [PemesananController::class, 'detail'])
    ->name('pemesanan.detail');

// E-TICKET
Route::get('/pesan/{kodeBooking}/e-ticket', [PemesananController::class, 'eTicket'])
    ->name('pemesanan.e-ticket');

// UNGGAH ULANG
Route::get('/pesan/{kodeBooking}/unggah-ulang', [PemesananController::class, 'unggahUlang'])
    ->name('pemesanan.unggah-ulang');

Route::post('/pesan/{kodeBooking}/unggah-ulang', [PemesananController::class, 'simpanUnggahUlang'])
    ->name('pemesanan.unggah-ulang.simpan');

// PANEL TESTING
Route::get('/testing/pembayaran', [TestingPembayaranController::class, 'index'])
    ->name('testing.pembayaran.index');

Route::post('/testing/pembayaran/{kodeBooking}/terima', [TestingPembayaranController::class, 'terima'])
    ->name('testing.pembayaran.terima');

Route::post('/testing/pembayaran/{kodeBooking}/tolak', [TestingPembayaranController::class, 'tolak'])
    ->name('testing.pembayaran.tolak');
