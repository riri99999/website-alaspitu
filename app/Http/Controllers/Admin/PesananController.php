<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Support\RingkasanPenjualan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PesananController extends Controller
{
    private const PER_HALAMAN = 4;

    /** Status pesanan (sama dengan enum di migration pesanan). */
    public const MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';
    public const TERKONFIRMASI = 'terkonfirmasi';
    public const DIBATALKAN = 'dibatalkan';

    /** Bukti bayar disimpan di storage/app/public (disk "public"), contoh: bukti/xxx.jpg */
    private const DISK_BUKTI = 'public';

    /**
     * GET /admin/pesanan
     * Daftar pesanan (kiri) + detail pesanan pertama di daftar (kanan).
     */
    public function index(Request $request): View
    {
        return view('admin.pesanan.index', $this->dataHalaman($request));
    }

    /**
     * GET /admin/pesanan/{pesanan}
     * Halaman yang sama, panel kanan menampilkan pesanan yang diklik.
     */
    public function show(Request $request, Pesanan $pesanan): View
    {
        return view('admin.pesanan.index', $this->dataHalaman($request, $pesanan));
    }

    /**
     * PATCH /admin/pesanan/{pesanan}/konfirmasi
     * Pembayaran → diterima (dicatat admin & waktunya), pesanan → terkonfirmasi.
     */
    public function konfirmasi(Pesanan $pesanan): RedirectResponse
    {
        return $this->verifikasi(
            $pesanan,
            Pembayaran::STATUS_DITERIMA,
            self::TERKONFIRMASI,
            'Pembayaran berhasil dikonfirmasi'
        );
    }

    /**
     * PATCH /admin/pesanan/{pesanan}/tolak
     * Bukti bayar tidak valid: pembayaran → ditolak (dicatat admin & waktunya),
     * pesanan kembali ke menunggu_pembayaran supaya pengunjung bisa upload bukti lagi.
     * Alasan wajib diisi supaya pengunjung tahu apa yang harus diperbaiki.
     */
    public function tolak(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $data = $request->validateWithBag('tolak', [
            'alasan_penolakan' => ['required', 'string', 'max:255'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max'      => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        return $this->verifikasi(
            $pesanan,
            Pembayaran::STATUS_DITOLAK,
            self::MENUNGGU_PEMBAYARAN,
            "Pesanan #{$pesanan->kode_booking} berhasil ditolak. Alasan penolakan disimpan untuk pengunjung.",
            $data['alasan_penolakan']
        )->with('judul_popup', 'Pembayaran Berhasil Ditolak');
    }

    /**
     * GET /admin/pesanan/{pesanan}/bukti            → tampilkan gambar bukti bayar
     * GET /admin/pesanan/{pesanan}/bukti?unduh=1    → unduh file bukti bayar
     * Lewat route admin supaya bukti bayar pengunjung tidak bisa dibuka publik.
     */
    public function bukti(Request $request, Pesanan $pesanan): StreamedResponse
    {
        $path = $pesanan->pembayaran?->bukti_bayar;
        $disk = Storage::disk(self::DISK_BUKTI);

        abort_unless($path && $disk->exists($path), 404);

        return $request->boolean('unduh')
            ? $disk->download($path)
            : $disk->response($path);
    }

    /* ======================= Helper ======================= */

    /**
     * Dipakai Konfirmasi & Tolak: hanya pesanan yang sudah upload bukti
     * (status menunggu_konfirmasi) yang boleh diverifikasi.
     */
    private function verifikasi(Pesanan $pesanan, string $statusBayar, string $statusPesanan, string $pesanSukses, ?string $alasan = null): RedirectResponse
    {
        $pembayaran = $pesanan->pembayaran;

        if ($pesanan->status !== self::MENUNGGU_KONFIRMASI || ! $pembayaran) {
            return redirect()
                ->route('admin.pesanan.show', $pesanan)
                ->with('error', 'Pesanan ini tidak sedang menunggu konfirmasi.');
        }

        DB::transaction(function () use ($pesanan, $pembayaran, $statusBayar, $statusPesanan, $alasan) {
            $pembayaran->update([
                'status'             => $statusBayar,
                'alasan_penolakan'   => $alasan,
                'admin_id'           => Auth::guard('admin')->id(),
                'tanggal_verifikasi' => now(),
            ]);

            $pesanan->update(['status' => $statusPesanan]);
        });

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('success', $pesanSukses);
    }

    private function dataHalaman(Request $request, ?Pesanan $dipilih = null): array
    {
        $cari = trim((string) $request->query('cari', ''));

        $pesanans = Pesanan::query()
            ->with('user')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('kode_booking', 'like', "%{$cari}%")
                        ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$cari}%"));
                });
            })
            // Yang perlu dikonfirmasi tampil paling atas, sisanya dari yang terbaru.
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [self::MENUNGGU_KONFIRMASI])
            ->latest()
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        $dipilih ??= $pesanans->first();
        $dipilih?->load(['user', 'detailPesanan.tiket', 'detailPesanan.jadwalSesi', 'pembayaran']);

        return [
            'pesanans'  => $pesanans,
            'dipilih'   => $dipilih,
            'bukti'     => $this->infoBukti($dipilih),
            'cari'      => $cari,
            'statistik' => [
                'tiket_terjual' => RingkasanPenjualan::tiketTerjual(),
                'menunggu'      => Pesanan::where('status', self::MENUNGGU_KONFIRMASI)->count(),
                'dikonfirmasi'  => Pesanan::where('status', self::TERKONFIRMASI)->count(),
            ],
        ];
    }

    /** Nama, ukuran, dan ada/tidaknya file bukti bayar untuk panel detail. */
    private function infoBukti(?Pesanan $pesanan): ?array
    {
        $pembayaran = $pesanan?->pembayaran;

        if (! $pembayaran) {
            return null;
        }

        $path = $pembayaran->bukti_bayar;
        $disk = Storage::disk(self::DISK_BUKTI);
        $adaFile = $path && $disk->exists($path);

        return [
            'ada_file' => $adaFile,
            'nama'     => $path ? basename($path) : null,
            'ukuran'   => $adaFile ? max(1, (int) round($disk->size($path) / 1024)) . ' KB' : null,
            'metode'   => $pembayaran->metode_label,
            'diunggah' => $pembayaran->tanggal_bayar,
            'jumlah'   => $pembayaran->jumlah,
            'ditolak'  => $pembayaran->status === Pembayaran::STATUS_DITOLAK,
            'alasan'   => $pembayaran->alasan_penolakan,
        ];
    }
}
