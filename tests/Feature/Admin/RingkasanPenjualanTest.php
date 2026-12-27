<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=RingkasanPenjualanTest
 */
class RingkasanPenjualanTest extends TestCase
{
    use RefreshDatabase;

    public function test_angka_penjualan_sama_di_semua_halaman_admin(): void
    {
        $admin = Admin::create([
            'nama' => 'Admin', 'email' => 'admin@alaspitu.com', 'password' => 'password', 'role' => 'admin',
        ]);
        $user = User::create([
            'nama' => 'Siti', 'email' => 'siti@example.com', 'no_hp' => '0812', 'password' => 'password',
        ]);
        $tiket = Tiket::create([
            'admin_id' => $admin->id, 'nama_tiket' => 'Tiket Reguler', 'kategori' => 'Masuk',
            'harga' => 35000, 'kuota' => 100, 'status' => Tiket::STATUS_AKTIF,
        ]);

        // Hanya pesanan terkonfirmasi yang dihitung, dan biaya layanan tidak ikut.
        foreach (['terkonfirmasi' => 3, 'menunggu_konfirmasi' => 5, 'dibatalkan' => 7] as $status => $jumlah) {
            Pesanan::create([
                'user_id' => $user->id, 'kode_booking' => "AP-{$status}", 'tanggal_kunjungan' => now(),
                'biaya_layanan' => 5000, 'total_harga' => 35000 * $jumlah + 5000, 'status' => $status,
            ])->detailPesanan()->create([
                'tiket_id' => $tiket->id, 'jumlah' => $jumlah, 'harga_satuan' => 35000, 'subtotal' => 35000 * $jumlah,
            ]);
        }

        $this->actingAs($admin, 'admin');

        $this->get('/admin/tiket')->assertOk()
            ->assertSeeInOrder(['Total Tiket Terjual', '3', 'Tiket Aktif', '1', 'Total Pendapatan', 'Rp 105.000']);
        $this->get('/admin/pesanan')->assertOk()->assertSeeInOrder(['Total Tiket Terjual', '3']);
        $this->get('/admin/laporan')->assertOk()
            ->assertViewHas('statistik', ['pendapatan' => 105000, 'tiket_terjual' => 3]);
    }
}
