<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Angka penjualan untuk kartu statistik admin.
 * Satu sumber untuk semua halaman, supaya angkanya selalu sama dengan Laporan Penjualan:
 * hanya pesanan terkonfirmasi, dan pendapatan tanpa biaya layanan.
 */
class RingkasanPenjualan
{
    public static function tiketTerjual(): int
    {
        return (int) self::terjual()->sum('detail_pesanan.jumlah');
    }

    public static function pendapatan(): int
    {
        return (int) self::terjual()->sum('detail_pesanan.subtotal');
    }

    private static function terjual(): Builder
    {
        return DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->where('pesanan.status', 'terkonfirmasi');
    }
}
