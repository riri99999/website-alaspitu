<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'admin_id',
        'metode',
        'jumlah',
        'bukti_bayar',
        'status',
        'catatan_admin',
        'tanggal_bayar',
        'tanggal_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}