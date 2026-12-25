<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Tiket;
use Illuminate\Database\Seeder;

class TiketSeeder extends Seeder
{
    /**
     * Isi tiket sesuai desain terbaru (Reguler dan Premium) tanpa migrate:fresh:
     * php artisan db:seed --class=TiketSeeder
     *
     * Tiket contoh yang lama hanya dinonaktifkan, supaya pesanan lama tetap utuh.
     * Butuh minimal 1 admin di tabel "admin".
     */
    public function run(): void
    {
        Tiket::whereIn('nama_tiket', ['Tiket Masuk', 'Tiket All Access', 'Tiket Kowboy Show', 'Tiket ATV'])
            ->update(['status' => Tiket::STATUS_NONAKTIF]);

        $reguler = 'Kolam Renang, Mini Zoo, Aviary, Playground, Curug, Show';

        $data = [
            ['nama_tiket' => 'Tiket Reguler', 'harga' => 35000, 'deskripsi' => $reguler],
            ['nama_tiket' => 'Tiket Premium', 'harga' => 190000, 'deskripsi' => $reguler . ', ATV, Berkuda, Sepeda Air, Naik Kano, Flying Fox, Rainbow Slide'],
        ];

        foreach ($data as $tiket) {
            Tiket::updateOrCreate(
                ['nama_tiket' => $tiket['nama_tiket']],
                $tiket + [
                    'admin_id' => Admin::query()->value('id'),
                    'kategori' => Tiket::KATEGORI_BAWAAN,
                    'status'   => Tiket::STATUS_AKTIF,
                ]
            );
        }
    }
}
