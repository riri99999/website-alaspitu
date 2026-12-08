<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleController extends Controller
{
    // Mengarahkan pengguna ke Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Memproses callback dari Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();

            if (!$email) {
                return redirect('/login')->withErrors([
                    'email' => 'Email Google tidak berhasil diperoleh.',
                ]);
            }

            // Cari akun berdasarkan email
            // Jika belum ada, buat akun customer baru
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'nama' => $googleUser->getName()
                        ?? explode('@', $email)[0],
                    'password' => Str::random(40),
                    'no_hp' => null,
                ]
            );

            // Login customer
            Auth::login($user);

            request()->session()->regenerate();

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return redirect('/login')->withErrors([
                'email' => 'Login Google gagal. Silakan coba lagi.',
            ]);
        }
    }
}
