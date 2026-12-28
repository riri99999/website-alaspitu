<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UlasanController extends Controller
{
    public function index(): View
    {
        return view('admin.ulasan.index', [
            'daftar' => Ulasan::with('user')->latest('updated_at')->latest('id')->paginate(10),
            'jumlah' => Ulasan::tampil()->count(),
            'rataRata' => (float) Ulasan::tampil()->avg('rating'),
        ]);
    }

    // Tampilkan ↔ sembunyikan. Isi ulasan tidak bisa diubah admin.
    public function update(Ulasan $ulasan): RedirectResponse
    {
        // Tanpa mengubah updated_at, karena itu tanggal pengunjung menulis
        $ulasan->timestamps = false;
        $ulasan->update(['tampil' => ! $ulasan->tampil]);

        return back()->with('success', $ulasan->tampil ? 'Ulasan ditampilkan' : 'Ulasan disembunyikan');
    }
}
