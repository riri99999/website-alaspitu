<?php

use App\Models\Admin;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman admin (Kelola Tiket, dst.)
require __DIR__.'/admin.php';

// SEMENTARA — login admin otomatis buat ngetes di lokal.
// Hapus setelah halaman login admin asli sudah dibuat.
if (app()->isLocal()) {
    Route::get('/dev-login-admin', function () {
        /** @var StatefulGuard $guardAdmin  (guard session → punya method login) */
        $guardAdmin = Auth::guard('admin');
        $guardAdmin->login(Admin::firstOrFail());

        return redirect()->route('admin.tiket.index');
    });
}
