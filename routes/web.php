<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\TestingPembayaranController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KelolaBerandaController;


Route::get('/', function () {
    return view('home');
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
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware('auth:admin')
    ->name('admin.dashboard');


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

// Kelola Website
Route::prefix('admin/kelola-beranda')
    ->middleware('auth:admin')
    ->name('admin.beranda.')
    ->controller(KelolaBerandaController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        // Halaman CMS
        Route::get('/halaman/{page}', 'page')
            ->name('page');

        Route::post('/halaman/{page}/bagian', 'storeSection')
            ->name('section.store');

        // Simpan urutan bagian
        Route::post('/halaman/{page}/urutan', 'reorder')
            ->name('section.reorder');

        // Edit bagian halaman
        Route::get('/halaman/{page}/{section}', 'edit')
            ->name('edit');

        // Simpan draft
        Route::post('/halaman/{page}/{section}/draft', 'saveDraft')
            ->name('draft');

        // Publikasikan konten
        Route::post('/halaman/{page}/{section}/publish', 'publish')
            ->name('publish');

            // Hapus foto galeri
        Route::delete('/halaman/{page}/{section}/gallery/{image}', 'deleteGalleryImage')
            ->name('gallery.delete');
            
        // Tampilkan / sembunyikan bagian
        Route::post('/halaman/{page}/{section}/visibility', 'toggleVisibility')
            ->name('visibility');

        Route::delete('/halaman/{page}/{section}/hapus', 'deleteSection')
            ->name('section.delete');
    });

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

Route::get('/tentang', function () {
    return view('tentang-kami');
})->name('tentang');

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

// Halaman admin (Kelola Tiket, Jadwal Show, dst.)
require __DIR__.'/admin.php';
