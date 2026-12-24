<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSesi extends Model
{
    protected $table = 'jadwal_sesi';

    protected $fillable = ['event_id', 'hari', 'jam'];
}
