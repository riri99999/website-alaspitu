<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Wahana;
use Illuminate\Database\Seeder;

class WahanaSeeder extends Seeder
{
    /**
     * Isi 4 wahana awal sesuai desain, tanpa migrate:fresh:
     * php artisan db:seed --class=WahanaSeeder
     *
     * Aman dijalankan ulang: wahana yang sudah ada tidak diubah.
     * Butuh minimal 1 admin di tabel "admin".
     */
    public function run(): void
    {
        $data = [
            ['Mini Zoo', 'Edukasi dan Satwa', 'images/event-minizoo.jpg',
                'wisata yang memadukan hiburan dan pembelajaran bersama satwa.',
                'Minizoo menghadirkan beragam satwa yang bisa dilihat dan disapa dari dekat. Pengunjung dapat belajar tentang satwa lewat papan informasi dan sesi bersama petugas.'],
            ['Cowboy Teater', 'Pertunjukan', 'images/event-cowboy.jpg', 'Pertunjukan yang menarik dan menghibur', null],
            ['Edutaiment', 'Edukasi dan Satwa', 'images/event-edutaiment.jpg', 'wisata yang memadukan hiburan dan pembelajaran.', null],
            ['WaterPark', 'Wisata Air', 'images/event-waterpark.jpg', 'wisata yang memadukan hiburan dan pembelajaran.', null],
        ];

        foreach ($data as $i => [$nama, $kategori, $gambar, $singkat, $lengkap]) {
            Wahana::firstOrCreate(['nama' => $nama], [
                'admin_id'          => Admin::query()->value('id'),
                'kategori'          => $kategori,
                'gambar'            => $gambar,
                'deskripsi_singkat' => ucfirst($singkat),
                'deskripsi'         => $lengkap,
                'jam_operasional'   => '08.00 - 17.00',
                'unggulan'          => true,
                'urutan'            => $i + 1,
            ]);
        }
    }
}
