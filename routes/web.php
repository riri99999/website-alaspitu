<?php

use App\Http\Controllers\JadwalShowController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang-kami');
})->name('tentang');

// Halaman admin: Jadwal Show
Route::get('/admin/jadwal-show', [JadwalShowController::class, 'index'])->name('show.index');
Route::post('/admin/jadwal-show/{id}', [JadwalShowController::class, 'update'])->name('show.update');