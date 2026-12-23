<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use Carbon\Carbon;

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
        ->where('status', 'aktif')
        ->latest()
        ->get();

        $tanggalMulai = Carbon::today()->subDays(6);
        $tanggalSelesai = Carbon::today();

        $pendapatanHarian = Pembayaran::selectRaw(
            'DATE(tanggal_verifikasi) as tanggal, SUM(jumlah) as total'
        )

        ->where('status', 'diterima')
        ->whereNotNull('tanggal_verifikasi')
        ->whereBetween('tanggal_verifikasi', [
            $tanggalMulai->startOfDay(),
            $tanggalSelesai->endOfDay()
        ])
        ->groupBy('tanggal')
        ->pluck('total', 'tanggal');


    $labelGrafik = collect(range(6, 0))->map(function ($hari) {
    return Carbon::today()
        ->subDays($hari)
        ->locale('id')
        ->translatedFormat('D');
    });

    $dataGrafik = collect(range(6, 0))->map(function ($hari) use ($pendapatanHarian) {
    $tanggal = Carbon::today()
        ->subDays($hari)
        ->format('Y-m-d');

    return (float) ($pendapatanHarian[$tanggal] ?? 0);
    });

        return view('admin.dashboard', compact(
            'totalTiketTerjual',
            'totalPendapatan',
            'pesananMenunggu',
            'totalPesanan',
            'pesananTerbaru',
            'daftarTiket',
            'labelGrafik',
            'dataGrafik'
        ));
    }
}
