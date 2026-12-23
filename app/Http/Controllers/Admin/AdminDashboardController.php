<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;

class AdminDashboardController extends Controller
{
    public function index()
    {
        //total tiket terjual dari pesanan yang udah terkonfirmasi
        $totalTiketTerjual = DetailPesanan::whereHas('pesanan', function ($query) {
            $query->where('status', 'terkonfirmasi');
        })->sum('jumlah');

        //total pendapatan dari pembayaran yang udah terkonfirmasi
        $totalPendapatan = Pembayaran::where('status', 'diterima')
        ->sum('jumlah');

        //pesanan menunggu konfirmasi pembayaran
        $pesananMenunggu = Pesanan::where(
            'status',
            'menunggu_konfirmasi'
        )->count();

        //total pesanan
        $totalPesanan = Pesanan::count();

        //pesanan terbaru
        $pesananTerbaru = Pesanan::with(['user', 'pembayaran'])
        ->latest()
        ->take(5)
        ->get();

        //Data Tiket
        $daftarTiket = Tiket::with('event')
        ->latest()
        ->get();

        return view('admin.dashboard', compact(
            'totalTiketTerjual',
            'totalPendapatan',
            'pesananMenunggu',
            'totalPesanan',
            'pesananTerbaru',
            'daftarTiket'
        ));
    }
}
