<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Profil Admin (Orang 4): lihat profil, ubah data diri, ubah kata sandi, ganti foto.
 * Yang diubah selalu akun admin yang sedang login, jadi tidak ada {id} di URL.
 */
class ProfilController extends Controller
{
    private const DISK_FOTO = 'public';
    private const FOLDER_FOTO = 'foto-admin';

    public function edit(): View
    {
        $admin = $this->admin();

        return view('admin.profil.index', [
            'admin'              => $admin,
            'pesananDiverifikasi' => $admin->pembayaranDiverifikasi()
                ->where('status', Pembayaran::STATUS_DITERIMA)
                ->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $this->admin();

        $data = $request->validateWithBag('profil', [
            'nama'    => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:255', Rule::unique('admin', 'email')->ignore($admin->id)],
            'no_hp'   => ['nullable', 'string', 'regex:/^\+?[0-9\s-]{8,20}$/'],
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email ini sudah dipakai admin lain.',
            'no_hp.regex'    => 'No handphone hanya boleh angka, 8–20 digit.',
        ]);

        $admin->update($data);

        return redirect()->route('admin.profil.edit')->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('sandi', [
            'kata_sandi_lama' => ['required', 'current_password:admin'],
            'kata_sandi'      => [
                'required',
                'confirmed',
                'different:kata_sandi_lama',
                Password::min(8)->mixedCase(),
                'regex:/[0-9]|[^a-zA-Z0-9]/',
            ],
        ], [
            'kata_sandi_lama.required'         => 'Kata sandi lama wajib diisi.',
            'kata_sandi_lama.current_password' => 'Kata sandi lama salah.',
            'kata_sandi.required'              => 'Kata sandi baru wajib diisi.',
            'kata_sandi.confirmed'             => 'Konfirmasi kata sandi baru tidak sama.',
            'kata_sandi.different'             => 'Kata sandi baru harus berbeda dari kata sandi lama.',
            'kata_sandi.min'                   => 'Kata sandi baru minimal 8 karakter.',
            'kata_sandi.mixed'                 => 'Kata sandi baru harus memakai huruf besar dan kecil.',
            'kata_sandi.regex'                 => 'Kata sandi baru harus memakai angka atau simbol.',
        ]);

        // Cast "hashed" di model Admin yang meng-hash kata sandinya.
        $this->admin()->update(['password' => $data['kata_sandi']]);

        return redirect()->route('admin.profil.edit')->with('success', 'Kata sandi berhasil diperbarui');
    }

    public function updateFoto(Request $request): RedirectResponse
    {
        $request->validateWithBag('foto', [
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Pilih foto terlebih dahulu.',
            'foto.mimes'    => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $admin = $this->admin();
        $disk = Storage::disk(self::DISK_FOTO);
        $fotoLama = $admin->foto;

        $admin->update(['foto' => $request->file('foto')->store(self::FOLDER_FOTO, self::DISK_FOTO)]);

        if ($fotoLama && $disk->exists($fotoLama)) {
            $disk->delete($fotoLama);
        }

        return redirect()->route('admin.profil.edit')->with('success', 'Foto profil berhasil diperbarui');
    }

    /** Menampilkan foto admin tanpa perlu `php artisan storage:link`. */
    public function foto(): StreamedResponse
    {
        $path = $this->admin()->foto;
        $disk = Storage::disk(self::DISK_FOTO);

        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path);
    }

    private function admin(): Admin
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return $admin;
    }
}
