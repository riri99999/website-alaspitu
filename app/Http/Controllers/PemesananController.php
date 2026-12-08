<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\JadwalSesi;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemesananController extends Controller
{
    private const BIAYA_LAYANAN = 5000;

    public function create(): View
    {
        $tikets = Tiket::query()
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        $jadwalSesis = JadwalSesi::query()
            ->orderBy('event_id')
            ->orderBy('jam')
            ->get()
            ->groupBy('event_id');

        return view('pemesanan.create', [
            'tikets' => $tikets,
            'jadwalSesis' => $jadwalSesis,
            'biayaLayanan' => self::BIAYA_LAYANAN,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'tiket' => ['required', 'array'],
            'tiket.*' => ['nullable', 'integer', 'min:0'],
            'sesi' => ['nullable', 'array'],
        ]);

        $dipilih = collect($validated['tiket'])
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($dipilih->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['tiket' => 'Pilih minimal 1 tiket untuk memesan.']);
        }

        $tikets = Tiket::query()
            ->whereIn('id', $dipilih->keys())
            ->where('status', 'aktif')
            ->get()
            ->keyBy('id');

        $detailItems = [];
        $subtotalSemua = 0;

        foreach ($dipilih as $tiketId => $jumlah) {
            $tiket = $tikets->get($tiketId);

            if (! $tiket) {
                return back()
                    ->withInput()
                    ->withErrors(['tiket' => 'Tiket yang dipilih tidak tersedia.']);
            }

            if ($jumlah > $tiket->kuota) {
                return back()
                    ->withInput()
                    ->withErrors(['tiket' => "Jumlah {$tiket->nama_tiket} melebihi kuota ({$tiket->kuota})."]);
            }

            $jadwalSesiId = null;

            if ($tiket->event_id !== null) {
                $sesiDipilih = $request->input("sesi.{$tiket->id}");
                $sesiValid = JadwalSesi::query()
                    ->where('id', $sesiDipilih)
                    ->where('event_id', $tiket->event_id)
                    ->exists();

                if (! $sesiValid) {
                    return back()
                        ->withInput()
                        ->withErrors(["sesi.{$tiket->id}" => "Pilih jadwal sesi untuk {$tiket->nama_tiket}."]);
                }

                $jadwalSesiId = (int) $sesiDipilih;
            }

            $subtotal = $tiket->harga * $jumlah;
            $subtotalSemua += $subtotal;

            $detailItems[] = [
                'tiket_id' => $tiket->id,
                'jadwal_sesi_id' => $jadwalSesiId,
                'jumlah' => $jumlah,
                'harga_satuan' => $tiket->harga,
                'subtotal' => $subtotal,
            ];
        }

        $userId = Auth::id() ?? User::query()->value('id');

        $pesanan = DB::transaction(function () use ($validated, $userId, $subtotalSemua, $detailItems) {
            $pesanan = Pesanan::create([
                'user_id' => $userId,
                'kode_booking' => $this->buatKodeBooking(),
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'catatan' => $validated['catatan'] ?? null,
                'biaya_layanan' => self::BIAYA_LAYANAN,
                'total_harga' => $subtotalSemua + self::BIAYA_LAYANAN,
                'status' => 'menunggu_pembayaran',
            ]);

            foreach ($detailItems as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'tiket_id' => $item['tiket_id'],
                    'jadwal_sesi_id' => $item['jadwal_sesi_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $pesanan;
        });

        return redirect()->route('pemesanan.sukses', $pesanan->kode_booking);
    }

    public function sukses(string $kodeBooking): View
    {
        $pesanan = Pesanan::query()
            ->with(['user', 'detailPesanan.tiket', 'detailPesanan.jadwalSesi'])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        return view('pemesanan.sukses', compact('pesanan'));
    }

    private function buatKodeBooking(): string
    {
        $prefix = 'AP' . now()->format('Ymd');
        $urutan = Pesanan::query()->where('kode_booking', 'like', "{$prefix}%")->count() + 1;

        do {
            $kode = $prefix . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
            $urutan++;
        } while (Pesanan::query()->where('kode_booking', $kode)->exists());

        return $kode;
    }
}