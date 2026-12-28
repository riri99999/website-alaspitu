<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KelolaBerandaController;


// Halaman company profile (isinya diatur admin di Kelola Website)
Route::controller(HalamanController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/event', 'event')->name('event');
    Route::get('/event/{id}', 'detailEvent')->whereNumber('id')->name('event.detail');
    Route::get('/wahana', 'wahana')->name('wahana');
    Route::get('/wahana/{id}', 'detailWahana')->whereNumber('id')->name('wahana.detail');
    Route::get('/tiket', 'tiket')->name('tiket');
});

// Rating dan ulasan: semua orang bisa membaca, yang login bisa menulis
Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan');
Route::middleware('auth:web')->group(function () {
    Route::get('/ulasan/tulis', fn () => redirect(route('ulasan') . '#tulis'))->name('ulasan.tulis');
    Route::post('/ulasan', [UlasanController::class, 'store'])->middleware('throttle:10,1')->name('ulasan.store');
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


// Setelah login, pengunjung ke Beranda (Profil, Riwayat, dan Keluar ada di menu akun)
Route::get('/dashboard', fn () => redirect()->route('beranda'))->middleware('auth')->name('dashboard');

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

// Pemesanan tiket (wajib login)
Route::middleware('auth:web')->controller(PemesananController::class)->group(function () {
    // Pilih tiket & isi data → /pesan?tiket=ID untuk langsung memilih tiket tertentu
    Route::get('/pesan', 'create')->name('pemesanan.create');
    Route::post('/pesan', 'store')->name('pemesanan.store');

    // Riwayat pesanan milik pengunjung
    Route::get('/riwayat-pemesanan', 'riwayat')->name('pemesanan.riwayat');

    Route::prefix('/pesan/{kodeBooking}')->name('pemesanan.')->group(function () {
        Route::get('/pembayaran', 'pembayaran')->name('pembayaran');
        Route::post('/pembayaran', 'simpanPembayaran')->name('pembayaran.simpan');
        Route::get('/sukses', 'sukses')->name('sukses');
        Route::get('/detail', 'detail')->name('detail');
        Route::get('/e-ticket', 'eTicket')->name('e-ticket');

        // Unggah ulang bukti kalau pembayaran ditolak admin
        Route::get('/unggah-ulang', 'unggahUlang')->name('unggah-ulang');
        Route::post('/unggah-ulang', 'simpanUnggahUlang')->name('unggah-ulang.simpan');
    });
});

// Halaman admin (Kelola Tiket, Jadwal Show, dst.)
require __DIR__.'/admin.php';
