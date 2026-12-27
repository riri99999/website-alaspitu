<?php

namespace App\Models;

use App\Support\Foto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Event extends Model
{
    public const HARI = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

    private const NAMA_HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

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

    /** Yang boleh dilihat pengunjung: sudah diterbitkan dan saklarnya menyala. */
    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('status', 'terbit')->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }

    public function gambarUrl(): string
    {
        return Foto::url($this->gambar, 'images/hero-alas-pitu.webp');
    }

    /** "Senin - Rabu" atau "Sen, Sel, Rab" menjadi ['Sen', 'Sel', 'Rab'] */
    public function hariTayang(): array
    {
        $hasil = [];
        foreach ($this->jadwalSesi->pluck('hari')->unique() as $teks) {
            $hasil = array_merge($hasil, self::uraikanHari($teks));
        }

        return array_values(array_intersect(self::HARI, $hasil));
    }

    /** Jadwal untuk kartu: ['Senin - Jumat' => ['10.00', '13.00']] */
    public function jadwalRingkas(): array
    {
        $jadwal = [];
        foreach ($this->jadwalSesi->sortBy('jam') as $sesi) {
            $jadwal[self::teksHari(self::uraikanHari($sesi->hari))][] = self::teksJam($sesi->jam);
        }

        return $jadwal;
    }

    /** Beberapa tanggal tayang terdekat: ['2026-12-28' => ['10.00', '13.00']] */
    public function tanggalTerdekat(int $jumlah = 4): array
    {
        $hasil = [];
        for ($i = 0; $i < 14 && count($hasil) < $jumlah; $i++) {
            $tanggal = Carbon::today()->addDays($i);
            $hari = self::HARI[$tanggal->dayOfWeekIso - 1];

            $jam = $this->jadwalSesi
                ->filter(fn ($s) => in_array($hari, self::uraikanHari($s->hari)))
                ->filter(fn ($s) => $i > 0 || substr($s->jam, 0, 5) > now()->format('H:i'))
                ->sortBy('jam')
                ->map(fn ($s) => self::teksJam($s->jam))
                ->values()->all();

            if ($jam) {
                $hasil[$tanggal->toDateString()] = $jam;
            }
        }

        return $hasil;
    }

    private static function teksJam(string $jam): string
    {
        return str_replace(':', '.', substr($jam, 0, 5));
    }

    private static function uraikanHari(string $teks): array
    {
        $hasil = [];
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

        return $hasil;
    }

    /** ['Sen', 'Sel', 'Rab', 'Sab'] menjadi "Senin - Rabu, Sabtu" */
    private static function teksHari(array $hari): string
    {
        $posisi = array_keys(array_intersect(self::HARI, $hari));
        $kelompok = [];
        foreach ($posisi as $p) {
            $akhir = array_key_last($kelompok);
            if ($akhir !== null && end($kelompok[$akhir]) === $p - 1) {
                $kelompok[$akhir][] = $p;
            } else {
                $kelompok[] = [$p];
            }
        }

        return implode(', ', array_map(function ($k) {
            $nama = array_map(fn ($p) => self::NAMA_HARI[$p], $k);

            return count($nama) > 2 ? $nama[0] . ' - ' . end($nama) : implode(', ', $nama);
        }, $kelompok));
    }
}
