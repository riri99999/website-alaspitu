<?php

use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\TiketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route halaman admin (Orang 4)
|--------------------------------------------------------------------------
| Dipanggil dari routes/web.php:  require __DIR__.'/admin.php';
| Semua URL diawali /admin, nama route diawali "admin.",
| dan hanya bisa dibuka oleh admin yang sudah login (guard "admin").
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth:admin')
    ->group(function () {
        // Kelola Tiket → admin.tiket.index, .store, .edit, .update, .destroy, dst.
        Route::resource('tiket', TiketController::class);

        // Konfirmasi Pesanan → admin.pesanan.index, .show, .konfirmasi, .tolak, .bukti
        Route::get('pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::patch('pesanan/{pesanan}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
        Route::patch('pesanan/{pesanan}/tolak', [PesananController::class, 'tolak'])->name('pesanan.tolak');
        Route::get('pesanan/{pesanan}/bukti', [PesananController::class, 'bukti'])->name('pesanan.bukti');

        // Laporan Penjualan → admin.laporan.index, .unduh (CSV)
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/unduh', [LaporanController::class, 'unduh'])->name('laporan.unduh');
    });
