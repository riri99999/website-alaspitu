<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Akun admin, dipakai untuk login lewat guard "admin" (config/auth.php).
 */
class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin';

    protected $fillable = [
        'nama',
        'jabatan',
        'email',
        'no_hp',
        'foto',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'       => 'hashed',
            'login_terakhir' => 'datetime',
        ];
    }

    /** Pembayaran yang diverifikasi (dikonfirmasi / ditolak) oleh admin ini. */
    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'admin_id');
    }
}
