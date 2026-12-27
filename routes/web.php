<?php

use App\Models\Admin;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Login dengan Google
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])
    ->name('google.callback');


// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// ===============================
// LOGIN ADMIN
// ===============================

Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.process');

Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth:admin')->name('admin.dashboard');

// Register Customer
Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');

// Halaman Cek Email
Route::get('/check-email', function () {
    return view('auth.check-email');
})->name('password.check');

// Reset Password
Route::get('/reset-password/{token}', [
    ForgotPasswordController::class,
    'showResetForm'
])->name('password.reset');

Route::post('/reset-password', [
    ForgotPasswordController::class,
    'resetPassword'
])->name('password.update');

// Profil Saya
Route::middleware('auth:web')->group(function () {
    Route::get('/profil-saya', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profil-saya', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/profil-saya/foto', [ProfileController::class, 'photo'])
        ->name('profile.photo');

    Route::post('/profil-saya/foto', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profil-saya/hapus-akun', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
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
