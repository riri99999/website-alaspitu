<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;

Route::get('/', function () {
    return view('welcome');
});

// Login Customer
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

// Login Google
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

// Dashboard Customer
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth:web')->name('dashboard');

// Profil Saya
Route::middleware('auth:web')->group(function () {
    Route::get('/profil-saya', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profil-saya', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profil-saya/foto', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::post('/logout', [ProfileController::class, 'logout'])
        ->name('logout');

    Route::delete('/profil-saya/hapus-akun', [ProfileController::class, 'destroy'])
    ->name('profile.destroy');
});
