<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tiket wisata (ERD: ID_Tiket, Nama_Tiket, Kategori, Harga, Deskripsi, Kuota, Status).
 * Admin 1 - N Tiket; Tiket 1 - N Detail_Pesanan.
 */
class Tiket extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    /** Kolom kategori wajib diisi di database, tapi tidak dipilih lagi di form (desain terbaru). */
    public const KATEGORI_BAWAAN = 'Masuk';

    protected $table = 'tiket';

    protected $fillable = [
        'admin_id',
        'event_id',
        'nama_tiket',
        'kategori',
        'harga',
        'deskripsi',
        'kuota',
        'status',
    ];

    protected $casts = [
        'harga' => 'integer',
    ];

    /* ---------- Relasi ---------- */

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /** Hanya terisi untuk tiket show. */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'tiket_id');
    }

    /* ---------- Scope ---------- */

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /* ---------- Helper untuk tampilan ---------- */

    /**
     * Kuota kosong = tidak dibatasi. Dikembalikan sebagai angka terbesar, supaya
     * pengecekan "jumlah > kuota" di halaman pemesanan tetap lolos.
     */
    public function getKuotaAttribute(mixed $kuota): int
    {
        return $kuota === null ? PHP_INT_MAX : (int) $kuota;
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /** Dipakai untuk memilih gambar dan tampilan di halaman pemesanan. */
    public function isPremium(): bool
    {
        return str_contains(strtolower($this->nama_tiket), 'premium');
    }

    /** "Rp 25.000" */
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
