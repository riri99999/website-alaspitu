<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriEvent extends Model
{
    protected $table = 'galeri_event';

    protected $fillable = ['event_id', 'foto'];
}
