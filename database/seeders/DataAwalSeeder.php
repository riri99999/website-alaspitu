<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    /**
     * Data contoh buat semua anggota tim, diambil dari desain Figma Alas Pitu.
     * Jalankan: php artisan migrate:fresh --seed
     *
     * Akun buat login:
     *   Admin    : admin@alaspitu.com / password
     *   Customer : desi123@gmail.com  / password
     */
    public function run(): void
    {
        $now = now();

        // ========== ADMIN ==========
        $adminId = DB::table('admin')->insertGetId([
            'nama'       => 'Admin Alas Pitu',
            'email'      => 'admin@alaspitu.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ========== CUSTOMER (tabel user) ==========
        $desiId = DB::table('user')->insertGetId([
            'nama'       => 'Desi',
            'email'      => 'desi123@gmail.com',
            'password'   => Hash::make('password'),
            'no_hp'      => '081234567890',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $sitiId = DB::table('user')->insertGetId([
            'nama'       => 'Siti Nurhaliza',
            'email'      => 'nurhaliza@gmail.com',
            'password'   => Hash::make('password'),
            'no_hp'      => '0812344566826',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $andikaId = DB::table('user')->insertGetId([
            'nama'       => 'Andika Putra',
            'email'      => 'andika@gmail.com',
            'password'   => Hash::make('password'),
            'no_hp'      => '081298765432',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ========== EVENT ==========
        // Lokasi yang belum ada di Figma masih dugaan, ganti kalau udah pasti
        $animalId = DB::table('event')->insertGetId([
            'admin_id'   => $adminId,
            'nama_event' => 'Animal Show',
            'deskripsi'  => 'Aksi dan tingkah lucu satwa dalam pertunjukan edukatif yang seru untuk keluarga.',
            'gambar'     => 'images/event/animal-show.jpg',
            'lokasi'     => 'Area Animal Show',
            'durasi'     => '20-30 menit',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $magicId = DB::table('event')->insertGetId([
            'admin_id'   => $adminId,
            'nama_event' => 'Magic Show',
            'deskripsi'  => 'Pertunjukan sulap penuh kejutan! Trik ajaib, dan momen seru yang menghibur segala usia.',
            'gambar'     => 'images/event/magic-show.jpg',
            'lokasi'     => 'Panggung Magic Show',
            'durasi'     => '20-30 menit',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $kowboyId = DB::table('event')->insertGetId([
            'admin_id'   => $adminId,
            'nama_event' => 'Kowboy Show',
            'deskripsi'  => 'Kowboy show adalah pertunjukan hiburan bertema koboi yang menampilkan aksi menarik, seperti pertunjukan berkuda, akrobatik, dan kisah petualangan ala koboi di tengah suasana wisata yang seru. Cocok untuk dinikmati bersama keluarga maupun teman-teman!',
            'gambar'     => 'images/event/kowboy-show.jpg',
            'lokasi'     => 'Kowboy Teater',
            'durasi'     => '20-30 menit',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $mahabharataId = DB::table('event')->insertGetId([
            'admin_id'   => $adminId,
            'nama_event' => 'Mahabharata',
            'deskripsi'  => 'Mahabharata adalah pertunjukan seni peran bertema kolosal yang menampilkan kisah legenda pahlawan epik, aksi pertarungan yang dramatis, serta kostum megah di tengah suasana wisata yang seru. Cocok untuk dinikmati bersama keluarga maupun teman-teman!',
            'gambar'     => 'images/event/mahabharata.jpg',
            'lokasi'     => 'Panggung Utama',
            'durasi'     => '20-30 menit',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ========== JADWAL SESI (1 baris = 1 jam tayang) ==========
        $jadwal = [
            [$animalId,      'Selasa - Sabtu', '09:00'],
            [$magicId,       'Senin - Jumat',  '10:00'],
            [$magicId,       'Senin - Jumat',  '13:00'],
            [$magicId,       'Senin - Jumat',  '15:00'],
            [$kowboyId,      'Sabtu',          '10:30'],
            [$kowboyId,      'Sabtu',          '14:00'],
            [$mahabharataId, 'Minggu',         '10:30'],
        ];

        $sesiId = [];
        foreach ($jadwal as [$eventId, $hari, $jam]) {
            $sesiId["{$eventId}-{$jam}"] = DB::table('jadwal_sesi')->insertGetId([
                'event_id'   => $eventId,
                'hari'       => $hari,
                'jam'        => $jam,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Dipakai di contoh pesanan di bawah
        $sesiKowboy14 = $sesiId["{$kowboyId}-14:00"];

        // ========== GALERI EVENT (nama-1.jpg sampai nama-3.jpg, yang ada filenya saja) ==========
        $galeri = [
            $animalId      => 'animal-show',
            $magicId       => 'magic-show',
            $kowboyId      => 'kowboy-show',
            $mahabharataId => 'mahabharata',
        ];

        foreach ($galeri as $eventId => $slug) {
            for ($i = 1; $i <= 3; $i++) {
                if (! is_file(public_path("images/galeri/{$slug}-{$i}.jpg"))) {
                    continue;
                }

                DB::table('galeri_event')->insert([
                    'event_id'   => $eventId,
                    'foto'       => "images/galeri/{$slug}-{$i}.jpg",
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // ========== TIKET (sesuai desain Kelola Tiket) ==========
        $tiketMasukId = DB::table('tiket')->insertGetId([
            'admin_id'   => $adminId,
            'event_id'   => null,
            'nama_tiket' => 'Tiket Masuk',
            'kategori'   => 'Masuk',
            'harga'      => 25000,
            'deskripsi'  => 'Tiket masuk kawasan wisata Alas Pitu.',
            'kuota'      => 1500,
            'status'     => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $tiketAllAccessId = DB::table('tiket')->insertGetId([
            'admin_id'   => $adminId,
            'event_id'   => null,
            'nama_tiket' => 'Tiket All Access',
            'kategori'   => 'Paket',
            'harga'      => 80000,
            'deskripsi'  => 'Masuk kawasan + akses semua wahana dan pertunjukan.',
            'kuota'      => 1500,
            'status'     => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $tiketKowboyId = DB::table('tiket')->insertGetId([
            'admin_id'   => $adminId,
            'event_id'   => $kowboyId,
            'nama_tiket' => 'Tiket Kowboy Show',
            'kategori'   => 'Show',
            'harga'      => 45000,
            'deskripsi'  => 'Tiket nonton Kowboy Show, pilih sesinya saat pemesanan.',
            'kuota'      => 1500,
            'status'     => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('tiket')->insert([
            'admin_id'   => $adminId,
            'event_id'   => null,
            'nama_tiket' => 'Tiket ATV',
            'kategori'   => 'Wahana',
            'harga'      => 25000,
            'deskripsi'  => 'Tiket naik ATV keliling kawasan.',
            'kuota'      => 1500,
            'status'     => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ========== CONTOH PESANAN ==========
        // Biar Dashboard, Riwayat, Konfirmasi Pesanan & Laporan bisa langsung dikerjain
        $biayaLayanan = 5000;

        // 1) Siti: sudah bayar, menunggu dikonfirmasi admin (sama kayak contoh di desain admin)
        $pesananSiti = DB::table('pesanan')->insertGetId([
            'user_id'           => $sitiId,
            'kode_booking'      => 'AP20261206001',
            'tanggal_kunjungan' => '2026-12-13',
            'catatan'           => null,
            'biaya_layanan'     => $biayaLayanan,
            'total_harga'       => 2 * 25000 + $biayaLayanan, // 55.000
            'status'            => 'menunggu_konfirmasi',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        DB::table('detail_pesanan')->insert([
            'pesanan_id'     => $pesananSiti,
            'tiket_id'       => $tiketMasukId,
            'jadwal_sesi_id' => null,
            'jumlah'         => 2,
            'harga_satuan'   => 25000,
            'subtotal'       => 50000,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        DB::table('pembayaran')->insert([
            'pesanan_id'         => $pesananSiti,
            'admin_id'           => null,
            'metode'             => 'qris',
            'jumlah'             => 55000,
            'bukti_bayar'        => 'bukti/contoh-bukti.jpg',
            'status'             => 'menunggu',
            'tanggal_bayar'      => $now,
            'tanggal_verifikasi' => null,
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);

        // 2) Andika: Kowboy Show sesi Sabtu 14.00, sudah dikonfirmasi admin
        $pesananAndika = DB::table('pesanan')->insertGetId([
            'user_id'           => $andikaId,
            'kode_booking'      => 'AP20261206002',
            'tanggal_kunjungan' => '2026-12-12',
            'catatan'           => 'Datang berdua',
            'biaya_layanan'     => $biayaLayanan,
            'total_harga'       => 2 * 45000 + $biayaLayanan, // 95.000
            'status'            => 'terkonfirmasi',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        DB::table('detail_pesanan')->insert([
            'pesanan_id'     => $pesananAndika,
            'tiket_id'       => $tiketKowboyId,
            'jadwal_sesi_id' => $sesiKowboy14,
            'jumlah'         => 2,
            'harga_satuan'   => 45000,
            'subtotal'       => 90000,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        DB::table('pembayaran')->insert([
            'pesanan_id'         => $pesananAndika,
            'admin_id'           => $adminId,
            'metode'             => 'transfer_bank',
            'jumlah'             => 95000,
            'bukti_bayar'        => 'bukti/contoh-bukti.jpg',
            'status'             => 'diterima',
            'tanggal_bayar'      => $now,
            'tanggal_verifikasi' => $now,
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);

        // 3) Desi: baru pesan, belum bayar (belum ada data pembayaran)
        $pesananDesi = DB::table('pesanan')->insertGetId([
            'user_id'           => $desiId,
            'kode_booking'      => 'AP20261206003',
            'tanggal_kunjungan' => '2026-12-20',
            'catatan'           => null,
            'biaya_layanan'     => $biayaLayanan,
            'total_harga'       => 80000 + $biayaLayanan, // 85.000
            'status'            => 'menunggu_pembayaran',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        DB::table('detail_pesanan')->insert([
            'pesanan_id'     => $pesananDesi,
            'tiket_id'       => $tiketAllAccessId,
            'jadwal_sesi_id' => null,
            'jumlah'         => 1,
            'harga_satuan'   => 80000,
            'subtotal'       => 80000,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);
    }
}