<?php

namespace App\Models;

use App\Support\Foto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Wahana di website, diatur admin lewat Kelola Website → Wahana. */
class Wahana extends Model
{
    public const KATEGORI = ['Edukasi dan Satwa', 'Pertunjukan', 'Wisata Air', 'Permainan', 'Alam'];

    protected $table = 'wahana';

    protected $fillable = [
        'admin_id', 'nama', 'kategori', 'deskripsi_singkat', 'deskripsi', 'jam_operasional', 'buka',
        'gambar', 'galeri', 'unggulan', 'status', 'aktif', 'urutan',
    ];

    protected function casts(): array
    {
        return ['buka' => 'boolean', 'unggulan' => 'boolean', 'aktif' => 'boolean', 'galeri' => 'array'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /** Yang boleh dilihat pengunjung: sudah diterbitkan dan saklarnya menyala. */
    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('status', 'terbit')->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }

    public function gambarUrl(): string
    {
        return Foto::url($this->gambar, 'images/hero-alas-pitu.webp');
    }
}
