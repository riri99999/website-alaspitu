<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Database\Seeder;

class TiketSeeder extends Seeder
{
    /**
     * Isi ulang tiket saja tanpa migrate:fresh:  php artisan db:seed --class=TiketSeeder
     * Datanya sama dengan bagian TIKET di DataAwalSeeder (kolom sesuai ERD).
     * Butuh minimal 1 admin di tabel "admin".
     */
    public function run(): void
    {
        $adminId = Admin::query()->value('id');
        $kowboyId = Event::where('nama_event', 'like', '%Kowboy%')->value('id');

        $data = [
            ['nama_tiket' => 'Tiket Masuk',       'kategori' => 'Masuk',  'harga' => 25000, 'event_id' => null,      'deskripsi' => 'Tiket masuk kawasan wisata Alas Pitu.'],
            ['nama_tiket' => 'Tiket All Access',  'kategori' => 'Paket',  'harga' => 80000, 'event_id' => null,      'deskripsi' => 'Masuk kawasan + akses semua wahana dan pertunjukan.'],
            ['nama_tiket' => 'Tiket Kowboy Show', 'kategori' => 'Show',   'harga' => 45000, 'event_id' => $kowboyId, 'deskripsi' => 'Tiket nonton Kowboy Show, pilih sesinya saat pemesanan.'],
            ['nama_tiket' => 'Tiket ATV',         'kategori' => 'Wahana', 'harga' => 25000, 'event_id' => null,      'deskripsi' => 'Tiket naik ATV keliling kawasan.'],
        ];

        foreach ($data as $tiket) {
            Tiket::updateOrCreate(
                ['nama_tiket' => $tiket['nama_tiket']],
                $tiket + [
                    'admin_id' => $adminId,
                    'kuota'    => 1500,
                    'status'   => Tiket::STATUS_AKTIF,
                ]
            );
        }
    }
}
