<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    /** Diskon rombongan: minimal orang => persen, dari yang terbesar. */
    public const DISKON_ROMBONGAN = [30 => 10, 20 => 7];

    /** Mulai jumlah ini pembayarannya memakai QRIS rombongan. */
    public const MINIMAL_ROMBONGAN = 20;

    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'kode_booking',
        'tanggal_kunjungan',
        'catatan',
        'biaya_layanan',
        'diskon_persen',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'diskon_persen' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    // 1 pesanan = 1 pembayaran (sesuai ERD). Unggah ulang bukti memperbarui data yang sama.
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id');
    }

    public static function persenDiskon(int $orang): int
    {
        foreach (self::DISKON_ROMBONGAN as $minimal => $persen) {
            if ($orang >= $minimal) {
                return $persen;
            }
        }

        return 0;
    }

    public static function potongan(int $subtotal, int $persen): int
    {
        return (int) round($subtotal * $persen / 100);
    }

    /** Potongan harga pesanan ini dalam rupiah. */
    public function nominalDiskon(): int
    {
        return $this->detailPesanan->sum(fn ($item) => self::potongan((int) $item->subtotal, (int) $this->diskon_persen));
    }

    public function rombongan(): bool
    {
        return $this->detailPesanan->sum('jumlah') >= self::MINIMAL_ROMBONGAN;
    }

    /** Foto QRIS di folder public. */
    public function gambarQris(): string
    {
        return $this->rombongan() ? 'images/qris-rombongan.jpeg' : 'images/qris-perorangan.jpeg';
    }

    public function tiketSiap(): bool
    {
        return $this->status === 'terkonfirmasi' && $this->pembayaran?->status === 'diterima';
    }

    public function judulTiket(): string
    {
        return $this->detailPesanan
            ->map(fn ($item) => $item->tiket?->nama_tiket ?? 'Tiket Alas Pitu')
            ->unique()
            ->implode(', ');
    }

    public function labelStatus(): string
    {
        return match (true) {
            $this->status === 'dibatalkan' => 'Dibatalkan',
            $this->tiketSiap() => 'Terverifikasi',
            $this->pembayaran?->status === 'ditolak' => 'Ditolak',
            $this->status === 'menunggu_pembayaran' => 'Menunggu Pembayaran',
            default => 'Menunggu Verifikasi',
        };
    }
}
