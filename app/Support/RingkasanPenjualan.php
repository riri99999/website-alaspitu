<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Angka penjualan untuk kartu statistik admin.
 * Satu sumber untuk semua halaman, supaya angkanya selalu sama dengan Laporan Penjualan:
 * hanya pesanan terkonfirmasi, pendapatan sudah dipotong diskon rombongan dan tanpa biaya layanan.
 */
class RingkasanPenjualan
{
    /** Harga setelah diskon. Pembulatannya sama dengan Pesanan::potongan(). */
    public const NILAI = 'detail_pesanan.subtotal - ROUND(detail_pesanan.subtotal * pesanan.diskon_persen / 100.0)';

    public static function tiketTerjual(): int
    {
        return (int) self::terjual()->sum('detail_pesanan.jumlah');
    }

    public static function pendapatan(): int
    {
        return (int) self::terjual()->sum(DB::raw(self::NILAI));
    }

    /**
     * Pendapatan per hari untuk grafik dashboard, dari yang paling lama sampai hari ini.
     * Tanggalnya memakai tanggal pesanan dibuat, sama seperti Laporan Penjualan.
     *
     * @return array<string, int> contoh: ['2026-12-26' => 0, '2026-12-27' => 70000]
     */
    public static function pendapatanPerHari(int $jumlahHari = 7): array
    {
        $mulai = Carbon::today()->subDays($jumlahHari - 1);

        $total = self::terjual()
            ->where('pesanan.created_at', '>=', $mulai)
            ->selectRaw('DATE(pesanan.created_at) as tanggal, SUM(' . self::NILAI . ') as total')
            ->groupByRaw('DATE(pesanan.created_at)')
            ->pluck('total', 'tanggal');

        $hasil = [];
        for ($i = 0; $i < $jumlahHari; $i++) {
            $tanggal = $mulai->copy()->addDays($i)->toDateString();
            $hasil[$tanggal] = (int) ($total[$tanggal] ?? 0);
        }

        return $hasil;
    }

    private static function terjual(): Builder
    {
        return DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->where('pesanan.status', 'terkonfirmasi');
    }
}
