<?php

use App\Http\Controllers\Admin\TiketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ShowController;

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
        Route::resource('show', ShowController::class)->only(['index', 'store', 'update', 'destroy']);
        // Konfirmasi Pesanan & Laporan Penjualan menyusul di branch masing-masing.
    });
