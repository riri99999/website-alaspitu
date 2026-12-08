<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Laporan Penjualan (admin).
 *
 * Yang dihitung sebagai "penjualan" hanya pesanan berstatus terkonfirmasi
 * (pembayaran sudah diterima admin di halaman Konfirmasi Pesanan).
 * Periode laporan memakai tanggal pesanan dibuat (pesanan.created_at).
 */
class LaporanController extends Controller
{
    private const PER_HALAMAN = 5;

    /** Panjang periode bawaan kalau admin belum memilih tanggal. */
    private const HARI_BAWAAN = 30;

    /** Urutan hari di grafik (ISO: 1 = Senin ... 7 = Minggu). */
    public const HARI = [
        1 => ['Sen', 'Senin'],
        2 => ['Sel', 'Selasa'],
        3 => ['Rab', 'Rabu'],
        4 => ['Kam', 'Kamis'],
        5 => ['Jum', 'Jumat'],
        6 => ['Sab', 'Sabtu'],
        7 => ['Min', 'Minggu'],
    ];

    /**
     * GET /admin/laporan?dari=2026-11-01&sampai=2026-11-30&tiket=2
     */
    public function index(Request $request): View
    {
        $filter = $this->filter($request);
        $dasar = $this->queryDasar($filter);

        $ringkasan = (clone $dasar)
            ->selectRaw('COALESCE(SUM(detail_pesanan.subtotal), 0) as pendapatan')
            ->selectRaw('COALESCE(SUM(detail_pesanan.jumlah), 0) as tiket_terjual')
            ->selectRaw('COUNT(DISTINCT pesanan.user_id) as pengunjung')
            ->first();

        $tiketTerjual = (int) $ringkasan->tiket_terjual;
        $kapasitas = (int) Tiket::query()
            ->when($filter['tiket'], fn ($q, $id) => $q->whereKey($id))
            ->sum('kuota');

        return view('admin.laporan.index', [
            'filter'     => $filter,
            'tiketList'  => Tiket::query()->orderBy('nama_tiket')->get(['id', 'nama_tiket']),
            'statistik'  => [
                'pendapatan'    => (int) $ringkasan->pendapatan,
                'pengunjung'    => (int) $ringkasan->pengunjung,
                'tiket_terjual' => $tiketTerjual,
            ],
            'grafik'     => $this->grafikPerHari($dasar),
            'kapasitas'  => [
                'total'   => $kapasitas,
                'terjual' => $tiketTerjual,
                'tersisa' => max(0, $kapasitas - $tiketTerjual),
                'persen'  => $kapasitas > 0 ? (int) min(100, round($tiketTerjual / $kapasitas * 100)) : 0,
            ],
            'rincian'    => $this->queryRincian($dasar)
                ->paginate(self::PER_HALAMAN)
                ->withQueryString(),
        ]);
    }

    /**
     * GET /admin/laporan/unduh?dari=...&sampai=...&tiket=...
     * Rincian laporan (tanpa paginasi) sebagai file CSV yang bisa dibuka di Excel.
     */
    public function unduh(Request $request): StreamedResponse
    {
        $filter = $this->filter($request);
        $baris = $this->queryRincian($this->queryDasar($filter))->get();

        $namaFile = sprintf(
            'laporan-penjualan_%s_%s.csv',
            $filter['dari']->toDateString(),
            $filter['sampai']->toDateString()
        );

        return response()->streamDownload(function () use ($baris, $filter) {
            $keluar = fopen('php://output', 'w');
            fwrite($keluar, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar

            // Pemisah ";" mengikuti pengaturan Excel berbahasa Indonesia.
            fputcsv($keluar, ['Laporan Penjualan Alas Pitu'], ';');
            fputcsv($keluar, ['Periode', $filter['dari']->format('d/m/Y') . ' - ' . $filter['sampai']->format('d/m/Y')], ';');
            fputcsv($keluar, [], ';');
            fputcsv($keluar, ['No', 'Tanggal', 'Nama Tiket', 'Tiket Terjual', 'Harga Satuan', 'Total Penjualan'], ';');

            foreach ($baris as $i => $item) {
                fputcsv($keluar, [
                    $i + 1,
                    Carbon::parse($item->tanggal)->format('d/m/Y'),
                    $item->nama_tiket,
                    (int) $item->terjual,
                    (int) $item->harga_satuan,
                    (int) $item->total,
                ], ';');
            }

            fputcsv($keluar, ['', '', 'Total', (int) $baris->sum('terjual'), '', (int) $baris->sum('total')], ';');
            fclose($keluar);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Baca filter dari URL. Nilai yang tidak valid tidak membuat error,
     * cukup kembali ke bawaan (30 hari terakhir, semua tiket).
     *
     * @return array{dari: Carbon, sampai: Carbon, tiket: int|null}
     */
    private function filter(Request $request): array
    {
        $sampai = $this->tanggal($request->query('sampai')) ?? Carbon::today();
        $dari = $this->tanggal($request->query('dari')) ?? $sampai->copy()->subDays(self::HARI_BAWAAN - 1);

        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $tiket = filter_var($request->query('tiket'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return ['dari' => $dari, 'sampai' => $sampai, 'tiket' => $tiket ?: null];
    }

    private function tanggal(mixed $nilai): ?Carbon
    {
        if (! is_string($nilai) || $nilai === '') {
            return null;
        }

        try {
            $tanggal = Carbon::createFromFormat('!Y-m-d', $nilai);
        } catch (\Throwable) {
            return null;
        }

        // Tolak tanggal yang "meluber", misal 2026-02-30.
        return $tanggal && $tanggal->toDateString() === $nilai ? $tanggal : null;
    }

    /** detail_pesanan + pesanan terkonfirmasi di periode & tiket yang dipilih. */
    private function queryDasar(array $filter): Builder
    {
        return DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->join('tiket', 'tiket.id', '=', 'detail_pesanan.tiket_id')
            ->where('pesanan.status', PesananController::TERKONFIRMASI)
            ->whereBetween('pesanan.created_at', [
                $filter['dari']->copy()->startOfDay(),
                $filter['sampai']->copy()->endOfDay(),
            ])
            ->when($filter['tiket'], fn ($q, $id) => $q->where('detail_pesanan.tiket_id', $id));
    }

    /** Satu baris = satu tiket di satu tanggal (dengan harga satuan yang sama). */
    private function queryRincian(Builder $dasar): Builder
    {
        return (clone $dasar)
            ->selectRaw('DATE(pesanan.created_at) as tanggal')
            ->addSelect('tiket.nama_tiket', 'detail_pesanan.harga_satuan')
            ->selectRaw('SUM(detail_pesanan.jumlah) as terjual')
            ->selectRaw('SUM(detail_pesanan.subtotal) as total')
            ->groupByRaw('DATE(pesanan.created_at)')
            ->groupBy('detail_pesanan.tiket_id', 'tiket.nama_tiket', 'detail_pesanan.harga_satuan')
            ->orderByDesc('tanggal')
            ->orderBy('tiket.nama_tiket');
    }

    /**
     * Total penjualan (Rupiah) per hari Senin–Minggu selama periode.
     *
     * @return list<array{singkat: string, nama: string, total: int}>
     */
    private function grafikPerHari(Builder $dasar): array
    {
        $perTanggal = (clone $dasar)
            ->selectRaw('DATE(pesanan.created_at) as tanggal')
            ->selectRaw('SUM(detail_pesanan.subtotal) as total')
            ->groupByRaw('DATE(pesanan.created_at)')
            ->get();

        $total = array_fill_keys(array_keys(self::HARI), 0);
        foreach ($perTanggal as $baris) {
            $total[Carbon::parse($baris->tanggal)->dayOfWeekIso] += (int) $baris->total;
        }

        $hasil = [];
        foreach (self::HARI as $nomor => [$singkat, $nama]) {
            $hasil[] = ['singkat' => $singkat, 'nama' => $nama, 'total' => $total[$nomor]];
        }

        return $hasil;
    }
}
