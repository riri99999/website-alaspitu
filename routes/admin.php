<?php

use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Admin\ShowController;
use App\Http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\UlasanController;
use App\Http\Controllers\Admin\WahanaController;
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

        // Jadwal Show (tab di Kelola Website) → admin.show.index, .store, .update, .destroy
        Route::resource('show', ShowController::class)->only(['index', 'store', 'update', 'destroy']);

        // Wahana (tab di Kelola Website) → admin.wahana.index, .store, .update, .destroy
        Route::resource('wahana', WahanaController::class)->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['wahana' => 'wahana']);

        // Ulasan pengunjung (tab di Kelola Website) → admin.ulasan.index, .update (tampil / sembunyi)
        Route::resource('ulasan', UlasanController::class)->only(['index', 'update'])
            ->parameters(['ulasan' => 'ulasan']);

        // Konfirmasi Pesanan → admin.pesanan.index, .show, .konfirmasi, .tolak, .bukti
        Route::get('pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::patch('pesanan/{pesanan}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
        Route::patch('pesanan/{pesanan}/tolak', [PesananController::class, 'tolak'])->name('pesanan.tolak');
        Route::get('pesanan/{pesanan}/bukti', [PesananController::class, 'bukti'])->name('pesanan.bukti');

        // Riwayat Pesanan (pesanan yang sudah selesai diproses)
        Route::get('riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

        // Laporan Penjualan → admin.laporan.index, .unduh (CSV)
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/unduh', [LaporanController::class, 'unduh'])->name('laporan.unduh');

        // Profil Admin → admin.profil.edit, .update, .sandi, .foto, .foto.update
        Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::put('profil/kata-sandi', [ProfilController::class, 'updatePassword'])->name('profil.sandi');
        Route::get('profil/foto', [ProfilController::class, 'foto'])->name('profil.foto');
        Route::post('profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto.update');
    });
