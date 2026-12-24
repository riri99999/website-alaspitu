<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const HARI = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

    protected $table = 'event';

    protected $fillable = [
        'admin_id', 'nama_event', 'label', 'deskripsi_singkat', 'deskripsi', 'gambar',
        'lokasi', 'durasi', 'catatan', 'status', 'aktif', 'urutan',
    ];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function jadwalSesi(): HasMany
    {
        return $this->hasMany(JadwalSesi::class, 'event_id');
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(GaleriEvent::class, 'event_id');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'event_id');
    }

    /** "Senin - Rabu" atau "Sen, Sel, Rab" menjadi ['Sen', 'Sel', 'Rab'] */
    public function hariTayang(): array
    {
        $hasil = [];
        foreach ($this->jadwalSesi->pluck('hari')->unique() as $teks) {
            foreach (explode(',', $teks) as $bagian) {
                $ujung = array_map(
                    fn ($h) => array_search(substr(trim($h), 0, 3), self::HARI),
                    explode('-', $bagian)
                );
                if (in_array(false, $ujung, true)) {
                    continue;
                }
                $hasil = array_merge($hasil, array_slice(self::HARI, $ujung[0], end($ujung) - $ujung[0] + 1));
            }
        }

        return array_values(array_intersect(self::HARI, $hasil));
    }
}
