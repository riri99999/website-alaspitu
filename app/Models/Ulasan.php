<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Rating dan ulasan pengunjung untuk Alas Pitu. Satu akun satu ulasan. */
class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = ['user_id', 'rating', 'komentar', 'tampil'];

    protected $casts = [
        'rating' => 'integer',
        'tampil' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('tampil', true);
    }
}
