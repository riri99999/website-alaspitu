<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TestingPembayaranController extends Controller
{
    private function pastikanLokal(): void
    {
        abort_unless(app()->environment('local'), 404);
    }

    // Menampilkan transaksi untuk pengujian
    public function index(): View
    {
        $this->pastikanLokal();

        $pesanans = Pesanan::with([
            'user',
            'detailPesanan.tiket',
            'pembayaran',
        ])
            ->whereHas('pembayaran')
            ->latest()
            ->limit(100)
            ->get();

        return view(
            'testing.pembayaran.index',
            compact('pesanans')
        );
    }

    // Simulasi pembayaran berhasil
    public function terima(string $kodeBooking): RedirectResponse
    {
        $this->pastikanLokal();

        $pesanan = Pesanan::with('pembayaran')
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        $pembayaran = $pesanan->pembayaran;

        abort_if(!$pembayaran, 404);

        DB::transaction(function () use ($pesanan, $pembayaran) {

            $pembayaran->update([
                'status' => 'diterima',
                'catatan_admin' => 'Simulasi lokal: pembayaran diterima.',
                'tanggal_verifikasi' => now(),
            ]);

            $pesanan->update([
                'status' => 'terkonfirmasi',
            ]);
        });

        return redirect()
            ->route('testing.pembayaran.index')
            ->with('success', 'Pembayaran berhasil disimulasikan.');
    }

    // Simulasi pembayaran gagal
    public function tolak(
        Request $request,
        string $kodeBooking
    ): RedirectResponse {

        $this->pastikanLokal();

        $validated = $request->validate([
            'catatan_admin' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        $pesanan = Pesanan::with('pembayaran')
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        $pembayaran = $pesanan->pembayaran;

        abort_if(!$pembayaran, 404);

        DB::transaction(function () use (
            $pesanan,
            $pembayaran,
            $validated
        ) {

            $pembayaran->update([
                'status' => 'ditolak',
                'catatan_admin' => $validated['catatan_admin'],
                'tanggal_verifikasi' => now(),
            ]);

            $pesanan->update([
                'status' => 'menunggu_pembayaran',
            ]);
        });

        return redirect()
            ->route('testing.pembayaran.index')
            ->with('success', 'Pembayaran berhasil disimulasikan sebagai ditolak.');
    }
}
