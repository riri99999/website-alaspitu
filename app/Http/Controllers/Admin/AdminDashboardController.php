<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Support\RingkasanPenjualan;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Angka penjualan diambil dari RingkasanPenjualan supaya sama dengan Laporan Penjualan
        $totalTiketTerjual = RingkasanPenjualan::tiketTerjual();
        $totalPendapatan = RingkasanPenjualan::pendapatan();

        // Pesanan menunggu konfirmasi pembayaran
        $pesananMenunggu = Pesanan::where('status', PesananController::MENUNGGU_KONFIRMASI)->count();

        // Pesanan terbaru
        $pesananTerbaru = Pesanan::with('user')
            ->latest()
            ->latest('id')
            ->take(5)
            ->get();

        // Tiket yang sedang dijual, beserta jumlah yang sudah terjual
        $daftarTiket = Tiket::aktif()
            ->withSum(['detailPesanan as terjual' => function ($query) {
                $query->whereHas('pesanan', fn ($q) => $q->where('status', PesananController::TERKONFIRMASI));
            }], 'jumlah')
            ->orderBy('harga')
            ->take(3)
            ->get();

        // Grafik pendapatan 7 hari terakhir
        $pendapatanHarian = RingkasanPenjualan::pendapatanPerHari(7);
        $labelGrafik = array_map(
            fn ($tanggal) => LaporanController::HARI[Carbon::parse($tanggal)->dayOfWeekIso][0],
            array_keys($pendapatanHarian)
        );
        $dataGrafik = array_values($pendapatanHarian);

        return view('admin.dashboard', compact(
            'totalTiketTerjual',
            'totalPendapatan',
            'pesananMenunggu',
            'pesananTerbaru',
            'daftarTiket',
            'labelGrafik',
            'dataGrafik'
        ));
    }
}
