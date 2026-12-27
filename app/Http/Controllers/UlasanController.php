<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Rating dan ulasan pengunjung. Admin bisa menyembunyikannya lewat Kelola Website → Ulasan. */
class UlasanController extends Controller
{
    public function index(Request $request): View
    {
        $perBintang = Ulasan::tampil()->selectRaw('rating, COUNT(*) as jumlah')
            ->groupBy('rating')->pluck('jumlah', 'rating');
        $jumlah = (int) $perBintang->sum();

        return view('pengunjung.ulasan', [
            'daftar' => Ulasan::tampil()->with('user')->latest('updated_at')->latest('id')->simplePaginate(10),
            'perBintang' => $perBintang,
            'jumlah' => $jumlah,
            'rataRata' => $jumlah ? $perBintang->map(fn ($n, $rating) => $n * $rating)->sum() / $jumlah : 0,
            'punyaSaya' => $request->user('web')?->ulasan,
        ]);
    }

    // Ulasan baru, atau perubahan dari ulasan yang sudah ada
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:500',
        ], [
            'rating.*' => 'Pilih rating 1 sampai 5 bintang.',
            'komentar.max' => 'Ulasan maksimal 500 karakter.',
        ]);

        Ulasan::updateOrCreate(
            ['user_id' => $request->user('web')->id],
            ['rating' => $data['rating'], 'komentar' => $data['komentar'] ?? null]
        );

        return redirect()->route('ulasan')->with('success', 'Terima kasih! Rating kamu sudah tersimpan.');
    }
}
