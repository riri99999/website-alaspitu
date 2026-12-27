<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Memastikan bagian pengunjung dan bagian admin jalan bareng setelah digabung.
 *
 * Jalankan: php artisan test --filter=AlurAdminPengunjungTest
 */
class AlurAdminPengunjungTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'nama' => 'Admin Alas Pitu', 'email' => 'admin@alaspitu.com', 'password' => 'password', 'role' => 'admin',
        ]);
        $this->user = User::create([
            'nama' => 'Desi', 'email' => 'desi@example.com', 'no_hp' => '0812', 'password' => 'password',
        ]);
    }

    public function test_admin_login_lalu_bisa_membuka_semua_menu(): void
    {
        $this->post('/login', ['email' => 'admin@alaspitu.com', 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertNotNull($this->admin->fresh()->login_terakhir);

        $dashboard = $this->get('/admin/dashboard')->assertOk();

        foreach (['tiket.index', 'pesanan.index', 'riwayat.index', 'laporan.index', 'profil.edit'] as $menu) {
            $dashboard->assertSee(route("admin.$menu"), false);
            $this->get(route("admin.$menu"))->assertOk();
        }
    }

    public function test_pengunjung_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs($this->user);

        foreach (['dashboard', 'tiket', 'pesanan', 'riwayat', 'laporan', 'profil'] as $halaman) {
            $this->get("/admin/$halaman")->assertRedirect('/admin/login');
        }
    }

    public function test_login_admin_sementara_sudah_dihapus(): void
    {
        $this->get('/dev-login-admin')->assertNotFound();
    }

    public function test_pesanan_tetap_tampil_di_admin_setelah_akun_dihapus(): void
    {
        foreach (['terkonfirmasi', 'menunggu_konfirmasi'] as $i => $status) {
            Pesanan::create([
                'user_id' => $this->user->id, 'kode_booking' => "AP2026122700$i",
                'tanggal_kunjungan' => '2026-12-30', 'total_harga' => 35000, 'status' => $status,
            ]);
        }

        // Pengunjung melihat pesanannya, lalu menghapus akunnya
        $this->actingAs($this->user);
        $this->get('/profil-saya')->assertOk();
        $this->delete('/profil-saya/hapus-akun')->assertRedirect('/');

        $this->actingAs($this->admin, 'admin');
        $this->get('/admin/riwayat')->assertOk()->assertSee('AP20261227000')->assertSee('Pengunjung');
        $this->get('/admin/pesanan')->assertOk()->assertSee('AP20261227001')->assertSee('Pengunjung');
    }
}
