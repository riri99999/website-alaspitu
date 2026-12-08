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

    /** Pilihan kategori di form Kelola Tiket (sama dengan data seeder). */
    public const KATEGORI = ['Masuk', 'Paket', 'Show', 'Wahana'];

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
        'kuota' => 'integer',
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

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /** "Rp 25.000" */
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
