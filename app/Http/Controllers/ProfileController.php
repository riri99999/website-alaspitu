<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Profil Saya.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $pesanans = $user->pesanan()
            ->latest()
            ->get();

        return view('profile.index', compact('user', 'pesanans'));
    }

    /**
     * Memperbarui informasi pribadi pengguna.
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('user', 'email')->ignore($user->id),
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Mengunggah foto profil pengguna.
     */
    public function updatePhoto(Request $request)
    {

        $request->validate([
            'foto_profil' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        /** @var User $user */
        $user = Auth::guard('web')->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')
            ->store('foto-profil', 'public');

        $user->update([
            'foto_profil' => $path,
        ]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }


    public function destroy(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::guard('web')->user();

        // lanjutkan kode lainnya

        // Hapus foto profil jika tersedia
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Logout sebelum akun dihapus
        Auth::guard('web')->logout();

        // Hapus akun pengguna
        $user->delete();

        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Akun berhasil dihapus.');
    }


    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Kamu berhasil keluar dari akun.');
    }
}
