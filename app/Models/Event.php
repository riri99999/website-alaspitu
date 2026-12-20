<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';

    protected $fillable = [
        'admin_id',
        'nama_event',
        'deskripsi',
        'gambar',
        'lokasi',
        'durasi'
    ];

    public function jadwalSesi()
    {
        return $this->hasMany(JadwalSesi::class, 'event_id');
    }

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'event_id');
    }
}
