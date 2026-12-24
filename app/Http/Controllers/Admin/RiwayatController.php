<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Throwable;

/**
 * Riwayat Pesanan: pesanan yang sudah selesai diproses admin.
 * Halaman ini hanya menampilkan data; perubahan status ada di Konfirmasi Pesanan.
 */
class RiwayatController extends Controller
{
    private const PER_HALAMAN = 10;

    public const STATUS = [
        'dikonfirmasi' => 'Dikonfirmasi',
        'ditolak'      => 'Ditolak',
        'dibatalkan'   => 'Dibatalkan',
    ];

    /** Waktu diproses: saat diverifikasi admin, atau saat pesanan dibatalkan. */
    private const WAKTU_PROSES = 'COALESCE(pembayaran.tanggal_verifikasi, pesanan.updated_at)';

    /**
     * GET /admin/riwayat?cari=...&status=ditolak&dari=2026-12-01&sampai=2026-12-31
     */
    public function index(Request $request): View
    {
        $filter = $this->filter($request);

        $riwayat = $this->queryRiwayat($filter['status'])
            ->select('pesanan.*')
            ->selectRaw(self::WAKTU_PROSES . ' as diproses_pada')
            ->withCasts(['diproses_pada' => 'datetime'])
            ->with(['user', 'detailPesanan.tiket', 'pembayaran.admin'])
            ->when($filter['cari'] !== '', function (Builder $query) use ($filter) {
                $query->where(function (Builder $q) use ($filter) {
                    $q->where('pesanan.kode_booking', 'like', "%{$filter['cari']}%")
                        ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$filter['cari']}%"));
                });
            })
            ->when($filter['dari'], fn ($q, $dari) => $q->whereRaw(
                self::WAKTU_PROSES . ' >= ?', [$dari->copy()->startOfDay()->toDateTimeString()]
            ))
            ->when($filter['sampai'], fn ($q, $sampai) => $q->whereRaw(
                self::WAKTU_PROSES . ' <= ?', [$sampai->copy()->endOfDay()->toDateTimeString()]
            ))
            ->orderByDesc('diproses_pada')
            ->orderByDesc('pesanan.id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.riwayat.index', [
            'riwayat'    => $riwayat,
            'filter'     => $filter,
            'statusList' => self::STATUS,
            'statistik'  => collect(self::STATUS)
                ->map(fn ($label, $status) => $this->queryRiwayat($status)->count())
                ->all(),
        ]);
    }

    /**
     * Pesanan yang masuk riwayat:
     * - dikonfirmasi: pesanan terkonfirmasi
     * - ditolak     : pembayaran ditolak dan pengunjung belum mengunggah bukti baru
     * - dibatalkan  : pesanan dibatalkan
     */
    private function queryRiwayat(?string $status = null): Builder
    {
        $syarat = [
            'dikonfirmasi' => fn ($q) => $q->where('pesanan.status', PesananController::TERKONFIRMASI),
            'ditolak'      => fn ($q) => $q->where('pesanan.status', PesananController::MENUNGGU_PEMBAYARAN)
                ->where('pembayaran.status', Pembayaran::STATUS_DITOLAK),
            'dibatalkan'   => fn ($q) => $q->where('pesanan.status', PesananController::DIBATALKAN),
        ];

        return Pesanan::query()
            ->leftJoin('pembayaran', 'pembayaran.pesanan_id', '=', 'pesanan.id')
            ->where(function (Builder $query) use ($syarat, $status) {
                foreach ($status ? [$syarat[$status]] : $syarat as $s) {
                    $query->orWhere($s);
                }
            });
    }

    /** Nilai filter yang tidak valid diabaikan, tidak membuat error. */
    private function filter(Request $request): array
    {
        $status = $request->query('status');
        $cari = $request->query('cari');
        $dari = $this->tanggal($request->query('dari'));
        $sampai = $this->tanggal($request->query('sampai'));

        if ($dari && $sampai && $dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [
            'cari'   => is_string($cari) ? trim($cari) : '',
            'status' => is_string($status) && isset(self::STATUS[$status]) ? $status : null,
            'dari'   => $dari,
            'sampai' => $sampai,
        ];
    }

    private function tanggal(mixed $nilai): ?Carbon
    {
        if (! is_string($nilai) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('!Y-m-d', $nilai);
        } catch (Throwable) {
            return null;
        }
    }
}
