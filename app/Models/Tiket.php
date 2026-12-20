<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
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

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'tiket_id');
    }
}