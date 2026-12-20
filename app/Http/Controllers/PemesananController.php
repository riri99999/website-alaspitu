<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\JadwalSesi;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PemesananController extends Controller
{
    private const BIAYA_LAYANAN = 5000;


public function create(): View
{
    $tikets = Tiket::where('status', 'aktif')
        ->orderBy('id')->get();

    $jadwalSesis = JadwalSesi::orderBy('event_id')
        ->orderBy('jam')->get()->groupBy('event_id');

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
            return back()->withInput()->withErrors([
                'tiket' => 'Pilih minimal 1 tiket.',
            ]);
        }

        $tikets = Tiket::whereIn('id', $dipilih->keys())
            ->where('status', 'aktif')
            ->get()->keyBy('id');

        $detailItems = [];
        $subtotalSemua = 0;

        foreach ($dipilih as $tiketId => $jumlah) {
            $tiket = $tikets->get($tiketId);

            if (! $tiket || $jumlah > $tiket->kuota) {
                return back()->withInput()->withErrors([
                    'tiket' => 'Tiket tidak tersedia atau kuota tidak cukup.',
                ]);
            }

            $jadwalSesiId = null;

            if ($tiket->event_id !== null) {
                $sesiDipilih = $request->input("sesi.{$tiket->id}");

                $sesiValid = JadwalSesi::where('id', $sesiDipilih)
                    ->where('event_id', $tiket->event_id)
                    ->exists();

                if (! $sesiValid) {
                    return back()->withInput()->withErrors([
                        "sesi.{$tiket->id}" => 'Pilih jadwal sesi.',
                    ]);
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

        $userId = Auth::id() ?? User::value('id');

        $pesanan = DB::transaction(function () use (
            $validated, $userId, $subtotalSemua, $detailItems
        ) {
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


        return redirect()->route(
            'pemesanan.pembayaran',
            $pesanan->kode_booking
        );
    }

    public function pembayaran(string $kodeBooking): View
    {
        $pesanan = Pesanan::with([
            'user',
            'detailPesanan.tiket',
        ])->where('kode_booking', $kodeBooking)->firstOrFail();

        return view('pemesanan.pembayaran', compact('pesanan'));
    }

    public function simpanPembayaran(Request $request, string $kodeBooking): RedirectResponse
{ $metode = $request->input('metode');
$validated = $request->validate([
    'metode' => ['required', 'in:qris,bayar_di_tempat'],
    'bukti_bayar' => [
        $metode === 'qris' ? 'required' : 'nullable',
        'file',
        'mimes:jpg,jpeg,png,pdf',
        'max:2048',
    ],
    'setuju' => ['accepted'],
]);
$pesanan = Pesanan::where('kode_booking', $kodeBooking)
    ->firstOrFail();
    $pathBukti = null;

if ($request->hasFile('bukti_bayar')) {
    $pathBukti = $request->file('bukti_bayar')
        ->store('bukti-pembayaran', 'public');
}
DB::transaction(function () use ($pesanan, $validated, $pathBukti) {

    $metode = $validated['metode'];

    Pembayaran::updateOrCreate(
        ['pesanan_id' => $pesanan->id],
        [
            'metode' => $metode,
            'jumlah' => $pesanan->total_harga,
            'bukti_bayar' => $pathBukti,
            'status' => 'menunggu',
            'tanggal_bayar' => $metode === 'qris' ? now() : null,
        ]
    );

        $pesanan->update([
        'status' => $metode === 'qris'
            ? 'menunggu_konfirmasi'
            : 'menunggu_pembayaran',
    ]);

});

return redirect()->route(
    'pemesanan.sukses',
    $pesanan->kode_booking
);


}
    public function sukses(string $kodeBooking): View
    {
        $pesanan = Pesanan::with([
            'user',
            'detailPesanan.tiket',
            'detailPesanan.jadwalSesi',
            'pembayaran',
        ])->where('kode_booking', $kodeBooking)->firstOrFail();

        return view('pemesanan.sukses', compact('pesanan'));
    }

    private function buatKodeBooking(): string
    {
        $prefix = 'AP' . now()->format('Ymd');

        $urutan = Pesanan::where(
            'kode_booking',
            'like',
            "{$prefix}%"
        )->count() + 1;

        do {
            $kode = $prefix . str_pad(
                (string) $urutan,
                3,
                '0',
                STR_PAD_LEFT
            );

            $urutan++;
        } while (Pesanan::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
