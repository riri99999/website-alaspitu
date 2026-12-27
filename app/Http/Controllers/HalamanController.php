<?php

namespace App\Http\Controllers;

use App\Models\BerandaKonten;
use App\Models\Event;
use App\Models\Tiket;
use App\Models\Wahana;
use Illuminate\View\View;

/** Halaman company profile. Isinya diatur admin lewat Kelola Website dan Kelola Tiket. */
class HalamanController extends Controller
{
    public function beranda(): View
    {
        return view('home', ['bagian' => BerandaKonten::untukHalaman('beranda')]);
    }

    public function tentang(): View
    {
        return view('tentang-kami', ['bagian' => BerandaKonten::untukHalaman('tentang-kami')]);
    }

    public function event(): View
    {
        return view('pengunjung.event', ['shows' => Event::tampil()->with('jadwalSesi')->get()]);
    }

    public function detailEvent(int $id): View
    {
        return view('pengunjung.detail-event', [
            'show' => Event::tampil()->with(['jadwalSesi', 'galeri'])->findOrFail($id),
        ]);
    }

    public function wahana(): View
    {
        return view('pengunjung.wahana', ['daftar' => Wahana::tampil()->get()]);
    }

    public function detailWahana(int $id): View
    {
        return view('pengunjung.detail-wahana', ['wahana' => Wahana::tampil()->findOrFail($id)]);
    }

    public function tiket(): View
    {
        return view('pengunjung.tiket', ['tikets' => Tiket::aktif()->orderBy('harga')->get()]);
    }
}
