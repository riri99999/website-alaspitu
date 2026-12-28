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
    /** Di storage/app/public. Admin membukanya lewat Konfirmasi Pesanan. */
    private const FOLDER_BUKTI = 'bukti-pembayaran';

    // Halaman pesan: tiket yang tampil mengikuti Kelola Tiket di admin
    public function create(Request $request): View
    {
        $tikets = Tiket::aktif()->orderBy('id')->get();
        $tiket = $tikets->firstWhere('id', (int) $request->query('tiket')) ?? $tikets->first();

        $jadwalSesis = JadwalSesi::where('event_id', $tiket?->event_id)
            ->orderBy('jam')
            ->get()
            ->groupBy('event_id');

        return view($tiket?->isPremium() ? 'pemesanan.create-premium' : 'pemesanan.create', [
            'tikets' => $tikets,
            'tiket' => $tiket,
            'jadwalSesis' => $jadwalSesis,
            'biayaLayanan' => 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_whatsapp' => [
                'required',
                'string',
                'min:8',
                'max:20',
                'regex:/^[0-9+()\-\s]+$/',
            ],

            'tanggal_kunjungan' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:500',
            ],

            'tiket' => [
                'required',
                'array',
                'min:1',
            ],

            'tiket.*' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'sesi' => [
                'nullable',
                'array',
            ],

            'setuju' => [
                'sometimes',
                'accepted',
            ],
        ]);

        $dipilih = collect($validated['tiket'])
            ->map(fn ($jumlah) => (int) $jumlah)
            ->filter(fn ($jumlah) => $jumlah > 0);

        if ($dipilih->isEmpty()) {
            return back()->withInput()->withErrors([
                'tiket' => 'Pilih minimal satu tiket.',
            ]);
        }

        $tikets = Tiket::whereIn('id', $dipilih->keys())
            ->aktif()
            ->get()
            ->keyBy('id');

        $detailItems = [];

        foreach ($dipilih as $tiketId => $jumlah) {

            $tiket = $tikets->get($tiketId);

            if (! $tiket || $jumlah > (int) $tiket->kuota) {
                return back()->withInput()->withErrors([
                    'tiket' => 'Tiket tidak tersedia atau kuota tidak mencukupi.',
                ]);
            }

            $jadwalSesiId = null;

            if ($tiket->event_id !== null) {

                $sesiDipilih = $request->input(
                    "sesi.{$tiket->id}"
                );

                $sesiValid = JadwalSesi::where(
                    'id',
                    $sesiDipilih
                )
                    ->where('event_id', $tiket->event_id)
                    ->exists();

                if (! $sesiValid) {
                    return back()->withInput()->withErrors([
                        "sesi.{$tiket->id}" => 'Silakan pilih jadwal sesi.',
                    ]);
                }

                $jadwalSesiId = (int) $sesiDipilih;
            }

            $subtotal = (int) $tiket->harga * $jumlah;

            $detailItems[] = [
                'tiket_id' => $tiket->id,
                'jadwal_sesi_id' => $jadwalSesiId,
                'jumlah' => $jumlah,
                'harga_satuan' => (int) $tiket->harga,
                'subtotal' => $subtotal,
            ];
        }

        // Diskon rombongan dihitung di sini, bukan dari angka yang dikirim form.
        $diskonPersen = Pesanan::persenDiskon($dipilih->sum());
        $totalHarga = collect($detailItems)
            ->sum(fn ($item) => $item['subtotal'] - Pesanan::potongan($item['subtotal'], $diskonPersen));

        $nomorWhatsApp = preg_replace(
            '/\D+/',
            '',
            $validated['no_whatsapp']
        );

        $pesanan = DB::transaction(function () use (
            $validated,
            $nomorWhatsApp,
            $diskonPersen,
            $totalHarga,
            $detailItems
        ) {

            // Pesanan selalu atas nama akun yang sedang login.
            /** @var User $user */
            $user = Auth::user();
            $user->update(['no_hp' => $nomorWhatsApp]);

            // Simpan pesanan tanpa biaya tambahan.
            $pesanan = Pesanan::create([
                'user_id' => $user->id,
                'kode_booking' => $this->buatKodeBooking(),
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'catatan' => $validated['catatan'] ?? null,
                'biaya_layanan' => 0,
                'diskon_persen' => $diskonPersen,
                'total_harga' => $totalHarga,
                'status' => 'menunggu_pembayaran',
            ]);

            // Simpan detail setiap tiket.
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

    public function pembayaran(string $kodeBooking): View|RedirectResponse
    {
        $pesanan = $this->pesananSaya()->with([
            'user',
            'detailPesanan.tiket',
            'detailPesanan.jadwalSesi',
            'pembayaran',
        ])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        if ($pindah = $this->pindahJikaSudahBayar($pesanan)) {
            return $pindah;
        }

        return view(
            'pemesanan.pembayaran',
            compact('pesanan')
        );
    }

    public function simpanPembayaran(
        Request $request,
        string $kodeBooking
    ): RedirectResponse {

        $validated = $request->validate([
            'metode' => [
                'required',
                'in:qris',
            ],

            'bukti_bayar' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],

            'setuju' => [
                'required',
                'accepted',
            ],
        ]);

        $pesanan = $this->pesananSaya()->where(
            'kode_booking',
            $kodeBooking
        )->firstOrFail();

        if ($pindah = $this->pindahJikaSudahBayar($pesanan)) {
            return $pindah;
        }

        $pathBukti = $request->file('bukti_bayar')->store(self::FOLDER_BUKTI, 'public');

        DB::transaction(function () use ($pesanan, $validated, $pathBukti) {
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode' => $validated['metode'],
                'jumlah' => $pesanan->total_harga,
                'bukti_bayar' => $pathBukti,
                'status' => Pembayaran::STATUS_MENUNGGU,
                'tanggal_bayar' => now(),
            ]);

            $pesanan->update(['status' => 'menunggu_konfirmasi']);
        });

        return redirect()->route(
            'pemesanan.sukses',
            $pesanan->kode_booking
        );
    }

    public function sukses(string $kodeBooking): View
    {
        $pesanan = $this->pesananSaya()->with([
            'user',
            'detailPesanan.tiket.event',
            'detailPesanan.jadwalSesi',
            'pembayaran',
        ])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        return view(
            'pemesanan.sukses',
            compact('pesanan')
        );
    }
    
    // HALAMAN UNGGAH ULANG BUKTI PEMBAYARAN
    public function unggahUlang(string $kodeBooking): View
    {
        $pesanan = $this->pesananSaya()->with([
            'user',
            'detailPesanan.tiket.event',
            'detailPesanan.jadwalSesi',
            'pembayaran',
        ])->where('kode_booking', $kodeBooking)
          ->firstOrFail();

        $pembayaranTerakhir = $pesanan->pembayaran;

        abort_unless(
            $pembayaranTerakhir &&
            $pembayaranTerakhir->status === 'ditolak',
            404
        );

        $tanggalPenolakan = $pembayaranTerakhir->tanggal_verifikasi
            ?? $pembayaranTerakhir->updated_at;

        $batasUnggahUlang = $tanggalPenolakan
            ->copy()
            ->addHours(24);

        if (now()->greaterThan($batasUnggahUlang)) {
            abort(403, 'Batas waktu unggah ulang bukti pembayaran telah berakhir.');
        }

        return view('pemesanan.unggah-ulang', compact(
            'pesanan',
            'pembayaranTerakhir',
            'batasUnggahUlang'
        ));
    }

    // MENYIMPAN BUKTI PEMBAYARAN ULANG
    public function simpanUnggahUlang(
        Request $request,
        string $kodeBooking
    ): RedirectResponse {

        $pesanan = $this->pesananSaya()->with([
            'pembayaran',
        ])->where('kode_booking', $kodeBooking)
          ->firstOrFail();

        $pembayaranTerakhir = $pesanan->pembayaran;

        abort_unless(
            $pembayaranTerakhir &&
            $pembayaranTerakhir->status === 'ditolak',
            404
        );

        $tanggalPenolakan = $pembayaranTerakhir->tanggal_verifikasi
            ?? $pembayaranTerakhir->updated_at;

        $batasUnggahUlang = $tanggalPenolakan
            ->copy()
            ->addHours(24);

        if (now()->greaterThan($batasUnggahUlang)) {
            return back()->withErrors([
                'bukti_bayar' => 'Batas waktu unggah ulang telah berakhir.',
            ]);
        }

        $validated = $request->validate([
            'bukti_bayar' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);

        $buktiLama = $pembayaranTerakhir->bukti_bayar;
        $pathBukti = $validated['bukti_bayar']->store(self::FOLDER_BUKTI, 'public');

        DB::transaction(function () use ($pesanan, $pembayaranTerakhir, $pathBukti) {
            // Data pembayaran yang sama diperbarui, lalu admin memeriksa lagi dari awal.
            $pembayaranTerakhir->update([
                'jumlah' => $pesanan->total_harga,
                'bukti_bayar' => $pathBukti,
                'status' => Pembayaran::STATUS_MENUNGGU,
                'alasan_penolakan' => null,
                'admin_id' => null,
                'tanggal_bayar' => now(),
                'tanggal_verifikasi' => null,
            ]);

            $pesanan->update(['status' => 'menunggu_konfirmasi']);
        });

        // Bukti yang ditolak sudah tidak dipakai lagi
        if ($buktiLama && str_starts_with($buktiLama, self::FOLDER_BUKTI . '/')) {
            Storage::disk('public')->delete($buktiLama);
        }

        return redirect()
            ->route('pemesanan.sukses', $kodeBooking)
            ->with(
                'success',
                'Bukti pembayaran ulang berhasil dikirim dan menunggu verifikasi.'
            );
    }


    // Hanya pesanan milik akun yang sedang login
    private function pesananSaya(): \Illuminate\Database\Eloquent\Builder
    {
        return Pesanan::query()->where('user_id', Auth::id());
    }

    // Bukti cuma bisa dikirim sekali. Kalau ditolak, lewat halaman unggah ulang.
    private function pindahJikaSudahBayar(Pesanan $pesanan): ?RedirectResponse
    {
        return match (true) {
            $pesanan->status !== 'menunggu_pembayaran' => redirect()->route('pemesanan.sukses', $pesanan->kode_booking),
            $pesanan->pembayaran !== null => redirect()->route('pemesanan.unggah-ulang', $pesanan->kode_booking),
            default => null,
        };
    }

    public function riwayat(Request $request): View
    {
        $kode = trim($request->validate(['kode' => 'nullable|string|max:64|alpha_num:ascii'])['kode'] ?? '');
        $semua = $this->pesananSaya()->count();
        $pesanans = $this->pesananSaya()
            ->with(['detailPesanan.tiket', 'pembayaran'])
            ->when($kode !== '', fn ($query) => $query->where('kode_booking', 'like', '%'.strtoupper($kode).'%'))
            ->latest('id')->paginate(8)->withQueryString();

        return view('pemesanan.riwayat', compact('pesanans', 'kode', 'semua'));
    }

    public function detail(string $kodeBooking): View
    {
        $pesanan = $this->pesananSaya()
            ->with(['user', 'detailPesanan.tiket', 'pembayaran'])
            ->where('kode_booking', $kodeBooking)->firstOrFail();

        return view('pemesanan.detail', compact('pesanan'));
    }

    public function eTicket(Request $request, string $kodeBooking): View|\Illuminate\Http\Response
    {
        $pesanan = $this->pesananSaya()
            ->with(['user', 'detailPesanan.tiket', 'detailPesanan.jadwalSesi', 'pembayaran'])
            ->where('kode_booking', $kodeBooking)->firstOrFail();
        abort_unless($pesanan->tiketSiap(), 403, 'Tiket belum tersedia.');

        $jam = $pesanan->detailPesanan->pluck('jadwalSesi.jam')->filter()->unique()
            ->map(fn ($time) => substr($time, 0, 5))->implode(', ');

        if ($request->boolean('unduh')) {
            $jam = $jam ?: '08.00 - 17.00';
            $svg = view('pemesanan.unduh', compact('pesanan', 'jam'))->render();
            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="AlasPitu-'.$pesanan->kode_booking.'.svg"',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'",
            ]);
        }

        return view('pemesanan.e-ticket', compact('pesanan', 'jam'));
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

        } while (
            Pesanan::where('kode_booking', $kode)->exists()
        );

        return $kode;
    }
}
