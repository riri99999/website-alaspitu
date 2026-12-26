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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function create(): View
    {
        $tikets = Tiket::where('status', 'aktif')
            ->where('kategori', 'Masuk')
            ->orderBy('id')
            ->get();

        $jadwalSesis = JadwalSesi::orderBy('event_id')
            ->orderBy('jam')
            ->get()
            ->groupBy('event_id');

        return view('pemesanan.create', [
            'tikets' => $tikets,
            'jadwalSesis' => $jadwalSesis,
            'biayaLayanan' => 0,
        ]);
    }

    public function createPremium(): View
    {
        $tiket = Tiket::where('status', 'aktif')
            ->where('kategori', 'Premium')
            ->firstOrFail();

        return view('pemesanan.create-premium', [
            'tiket' => $tiket,
            'biayaLayanan' => 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemesan' => [
                'required',
                'string',
                'max:255',
            ],

            'email_pemesan' => [
                'required',
                'email',
                'max:255',
            ],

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
            ->where('status', 'aktif')
            ->whereIn('kategori', ['Masuk', 'Premium'])
            ->get()
            ->keyBy('id');

        if ($tikets->pluck('kategori')->unique()->count() > 1) {
            return back()->withInput()->withErrors([
                'tiket' => 'Tiket Reguler dan Premium harus dipesan secara terpisah.',
            ]);
        }

        $detailItems = [];
        $subtotalSemua = 0;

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

            $subtotalSemua += $subtotal;

            $detailItems[] = [
                'tiket_id' => $tiket->id,
                'jadwal_sesi_id' => $jadwalSesiId,
                'jumlah' => $jumlah,
                'harga_satuan' => (int) $tiket->harga,
                'subtotal' => $subtotal,
            ];
        }

        $email = mb_strtolower(
            trim($validated['email_pemesan'])
        );

        $nomorWhatsApp = preg_replace(
            '/\D+/',
            '',
            $validated['no_whatsapp']
        );

        $pesanan = DB::transaction(function () use (
            $validated,
            $email,
            $nomorWhatsApp,
            $subtotalSemua,
            $detailItems
        ) {

            // Cari pelanggan berdasarkan email.
            $user = User::whereRaw(
                'LOWER(email) = ?',
                [$email]
            )->first();

            // Buat pelanggan baru jika belum tersedia.
            if (! $user) {
                $user = new User();
                $user->password = Str::random(40);
            }

            $user->nama = trim($validated['nama_pemesan']);
            $user->email = $email;
            $user->no_hp = $nomorWhatsApp;
            $user->save();

            // Simpan pesanan tanpa biaya tambahan.
            $pesanan = Pesanan::create([
                'user_id' => $user->id,
                'kode_booking' => $this->buatKodeBooking(),
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'catatan' => $validated['catatan'] ?? null,
                'biaya_layanan' => 0,
                'total_harga' => $subtotalSemua,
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

        // Batasi akses tamu pada pesanan yang dibuat dari sesi ini.
        session()->push('pemesanan.ids', $pesanan->getKey());
        session([
            'pemesanan.email' => $email,
            'pemesanan.no_whatsapp' => $nomorWhatsApp,
        ]);

        return redirect()->route(
            'pemesanan.pembayaran',
            $pesanan->kode_booking
        );
    }

    public function pembayaran(string $kodeBooking): View
    {
        $pesanan = $this->pesananSaya()->with([
            'user',
            'detailPesanan.tiket',
            'detailPesanan.jadwalSesi',
            'pembayaran',
        ])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        return view(
            'pemesanan.pembayaran',
            compact('pesanan')
        );
    }

    public function simpanPembayaran(
        Request $request,
        string $kodeBooking
    ): RedirectResponse {

        $metode = $request->input('metode');

        $validated = $request->validate([
            'metode' => [
                'required',
                'in:qris,bayar_di_tempat',
            ],

            'bukti_bayar' => [
                Rule::requiredIf($metode === 'qris'),
                'nullable',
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

        if ($pesanan->status === 'terkonfirmasi') {
            return redirect()->route(
                'pemesanan.sukses',
                $kodeBooking
            );
        }

        $pathBukti = null;

        if ($request->hasFile('bukti_bayar')) {
            $pathBukti = $request->file('bukti_bayar')
                ->store('bukti-pembayaran', 'public');
        }

        DB::transaction(function () use (
            $pesanan,
            $validated,
            $pathBukti
        ) {

            $metodePembayaran = $validated['metode'];

            // Setiap pembayaran disimpan sebagai riwayat baru.
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode' => $metodePembayaran,
                'jumlah' => $pesanan->total_harga,
                'bukti_bayar' => $pathBukti,
                'status' => 'menunggu',
                'catatan_admin' => null,
                'tanggal_bayar' => $metodePembayaran === 'qris'
                    ? now()
                    : null,
                'tanggal_verifikasi' => null,
            ]);

            $pesanan->update([
                'status' => $metodePembayaran === 'qris'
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
        $pesanan = $this->pesananSaya()->with([
            'user',
            'detailPesanan.tiket.event',
            'detailPesanan.jadwalSesi',
            'pembayaran',
            'pembayaranSemua',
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
            'pembayaranSemua',
            'pembayaran',
        ])->where('kode_booking', $kodeBooking)
          ->firstOrFail();

        $pembayaranTerakhir = $pesanan->pembayaran;

        abort_unless(
            $pembayaranTerakhir &&
            $pembayaranTerakhir->status === 'ditolak',
            404
        );

        $jumlahTerverifikasi = (int) $pesanan
            ->pembayaranSemua
            ->where('status', 'diterima')
            ->sum('jumlah');

        $sisaTagihan = max(
            0,
            (int) $pesanan->total_harga - $jumlahTerverifikasi
        );

        $tanggalPenolakan = $pembayaranTerakhir->tanggal_verifikasi
            ?? $pembayaranTerakhir->updated_at;

        $batasUnggahUlang = $tanggalPenolakan
            ->copy()
            ->addHours(24);

        if (now()->greaterThan($batasUnggahUlang)) {
            abort(403, 'Batas waktu unggah ulang bukti pembayaran telah berakhir.');
        }

        $riwayatPembayaran = $pesanan->pembayaranSemua
            ->sortByDesc('created_at')
            ->values();

        return view('pemesanan.unggah-ulang', compact(
            'pesanan',
            'pembayaranTerakhir',
            'riwayatPembayaran',
            'jumlahTerverifikasi',
            'sisaTagihan',
            'batasUnggahUlang'
        ));
    }

    // MENYIMPAN BUKTI PEMBAYARAN ULANG
    public function simpanUnggahUlang(
        Request $request,
        string $kodeBooking
    ): RedirectResponse {

        $pesanan = $this->pesananSaya()->with([
            'pembayaranSemua',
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

        $jumlahTerverifikasi = (int) $pesanan
            ->pembayaranSemua
            ->where('status', 'diterima')
            ->sum('jumlah');

        $sisaTagihan = max(
            0,
            (int) $pesanan->total_harga - $jumlahTerverifikasi
        );

        if ($sisaTagihan <= 0) {
            return redirect()
                ->route('pemesanan.sukses', $kodeBooking);
        }

        $pathBukti = $validated['bukti_bayar']
            ->store('bukti-pembayaran', 'public');

        DB::transaction(function () use (
            $pesanan,
            $pembayaranTerakhir,
            $sisaTagihan,
            $pathBukti
        ) {

            // Simpan sebagai riwayat pembayaran baru.
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode' => $pembayaranTerakhir->metode,
                'jumlah' => $sisaTagihan,
                'bukti_bayar' => $pathBukti,
                'status' => 'menunggu',
                'catatan_admin' => null,
                'tanggal_bayar' => now(),
                'tanggal_verifikasi' => null,
            ]);

            $pesanan->update([
                'status' => 'menunggu_konfirmasi',
            ]);
        });

        return redirect()
            ->route('pemesanan.sukses', $kodeBooking)
            ->with(
                'success',
                'Bukti pembayaran ulang berhasil dikirim dan menunggu verifikasi.'
            );
    }


    private function pesananSaya(): \Illuminate\Database\Eloquent\Builder
    {
        return Pesanan::query()->whereIn('id', session('pemesanan.ids', []));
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
