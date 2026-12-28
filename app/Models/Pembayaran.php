<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pembayaran 1 pesanan (ERD: Pesanan 1 - 1 Pembayaran).
 * Diisi pengunjung saat upload bukti, lalu diverifikasi admin di Konfirmasi Pesanan.
 */
class Pembayaran extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'admin_id',
        'metode',
        'jumlah',
        'bukti_bayar',
        'status',
        'alasan_penolakan',
        'tanggal_bayar',
        'tanggal_verifikasi',
    ];

    protected $casts = [
        'jumlah'             => 'integer',
        'tanggal_bayar'      => 'datetime',
        'tanggal_verifikasi' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    /** Admin yang memverifikasi (kosong selama belum diverifikasi). */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /** "qris" → "QRIS", "transfer_bank" → "Transfer Bank" */
    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode) {
            'qris'          => 'QRIS',
            'transfer_bank' => 'Transfer Bank',
            default         => ucwords(str_replace('_', ' ', (string) $this->metode)),
        };
    }
}
