<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login Admin dan Customer
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek login Admin terlebih dahulu
        if (Auth::guard('admin')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        // Jika bukan Admin, cek login Customer
        if (Auth::guard('web')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            $request->session()->regenerate();

            return redirect(self::tujuanPengunjung());
        }

        // Jika keduanya gagal
        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    // Balik ke halaman yang tadi mau dibuka (misalnya /pesan), kecuali halaman admin
    public static function tujuanPengunjung(): string
    {
        $tujuan = session()->pull('url.intended');

        return $tujuan && ! str_contains($tujuan, '/admin') ? $tujuan : route('dashboard');
    }

    // Logout Customer
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
