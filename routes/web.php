<?php

use App\Models\Admin;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang-kami');
})->name('tentang');

// Halaman admin (Kelola Tiket, Jadwal Show, dst.)
require __DIR__.'/admin.php';

// SEMENTARA — login admin otomatis buat ngetes di lokal.
if (app()->isLocal()) {
    Route::get('/dev-login-admin', function () {
        /** @var StatefulGuard $guardAdmin */
        $guardAdmin = Auth::guard('admin');
        $guardAdmin->login(Admin::firstOrFail());

        return redirect()->route('admin.tiket.index');
    });
}