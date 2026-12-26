<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'kode_booking',
        'tanggal_kunjungan',
        'catatan',
        'biaya_layanan',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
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

    // Mengambil pembayaran terbaru
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id')
            ->latestOfMany();
    }

    // Mengambil seluruh riwayat pembayaran
    public function pembayaranSemua(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pesanan_id')
            ->orderBy('created_at')
            ->orderBy('id');
    }

    public function tiketSiap(): bool
    {
        return $this->status === 'terkonfirmasi' && $this->pembayaran?->status === 'diterima';
    }

    public function judulTiket(): string
    {
        return $this->detailPesanan->map(fn ($item) => match ($item->tiket?->kategori) {
            'Masuk' => 'Tiket Reguler',
            'Premium' => 'Tiket Premium',
            default => $item->tiket?->nama_tiket ?? 'Tiket Alas Pitu',
        })->unique()->implode(', ');
    }

    public function labelStatus(): string
    {
        return match (true) {
            $this->status === 'dibatalkan' => 'Dibatalkan',
            $this->tiketSiap() => 'Terverifikasi',
            $this->pembayaran?->status === 'ditolak' => 'Ditolak',
            $this->pembayaran?->metode === 'bayar_di_tempat' => 'Bayar di Loket',
            $this->status === 'menunggu_pembayaran' => 'Menunggu Pembayaran',
            default => 'Menunggu Verifikasi',
        };
    }
}
