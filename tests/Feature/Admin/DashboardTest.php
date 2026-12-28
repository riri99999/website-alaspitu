<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use App\Support\RingkasanPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=DashboardTest
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private Tiket $tiket;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-27 10:00:00'); // Minggu

        $this->admin = Admin::create([
            'nama' => 'Admin', 'email' => 'admin@alaspitu.com', 'password' => 'password', 'role' => 'admin',
        ]);
        $this->tiket = Tiket::create([
            'admin_id' => $this->admin->id, 'nama_tiket' => 'Tiket Reguler', 'kategori' => 'Masuk',
            'harga' => 35000, 'status' => Tiket::STATUS_AKTIF,
        ]);
    }

    private function buatPesanan(string $kode, string $status, string $waktu, int $jumlah = 1): Pesanan
    {
        $user = User::firstOrCreate(
            ['email' => 'desi@example.com'],
            ['nama' => 'Desi', 'no_hp' => '0812', 'password' => 'password']
        );
        $pesanan = Pesanan::create([
            'user_id' => $user->id, 'kode_booking' => $kode, 'tanggal_kunjungan' => '2026-12-30',
            'biaya_layanan' => 5000, 'total_harga' => 35000 * $jumlah + 5000, 'status' => $status,
        ]);
        $pesanan->forceFill(['created_at' => $waktu])->save();
        $pesanan->detailPesanan()->create([
            'tiket_id' => $this->tiket->id, 'jumlah' => $jumlah, 'harga_satuan' => 35000, 'subtotal' => 35000 * $jumlah,
        ]);

        return $pesanan;
    }

    private function dashboard()
    {
        return $this->actingAs($this->admin, 'admin')->get('/admin/dashboard')->assertOk();
    }

    public function test_tamu_tidak_bisa_membuka_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_dashboard_tetap_tampil_tanpa_data(): void
    {
        Tiket::query()->delete();

        $this->dashboard()
            ->assertSee('Belum ada pesanan.')
            ->assertSee('Belum ada tiket yang aktif.');
    }

    public function test_angka_sama_dengan_laporan_penjualan(): void
    {
        $this->buatPesanan('AP1', 'terkonfirmasi', '2026-12-26 09:00:00', 2);
        $this->buatPesanan('AP2', 'menunggu_konfirmasi', '2026-12-27 09:00:00', 3);

        $respons = $this->dashboard()
            ->assertViewHas('totalTiketTerjual', 2)
            ->assertViewHas('totalPendapatan', 70000)
            ->assertViewHas('pesananMenunggu', 1)
            ->assertSee('Terjual: 2');

        $laporan = $this->get('/admin/laporan')->viewData('statistik');
        $this->assertSame($laporan['pendapatan'], $respons->viewData('totalPendapatan'));
        $this->assertSame($laporan['tiket_terjual'], $respons->viewData('totalTiketTerjual'));
    }

    public function test_grafik_berisi_tujuh_hari_terakhir(): void
    {
        $this->buatPesanan('AP1', 'terkonfirmasi', '2026-12-21 00:00:00');     // hari pertama
        $this->buatPesanan('AP2', 'terkonfirmasi', '2026-12-27 09:00:00', 2);  // hari ini
        $this->buatPesanan('AP3', 'terkonfirmasi', '2026-12-20 23:59:59');     // sudah lewat 7 hari
        $this->buatPesanan('AP4', 'dibatalkan', '2026-12-27 09:00:00');        // tidak dihitung

        $this->dashboard()
            ->assertViewHas('labelGrafik', ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'])
            ->assertViewHas('dataGrafik', [35000, 0, 0, 0, 0, 0, 70000]);

        $this->assertCount(7, RingkasanPenjualan::pendapatanPerHari());
    }

    public function test_pesanan_terbaru_mengarah_ke_konfirmasi_pesanan(): void
    {
        $lama = $this->buatPesanan('AP-LAMA', 'menunggu_pembayaran', '2026-12-25 09:00:00');
        $baru = $this->buatPesanan('AP-BARU', 'menunggu_konfirmasi', '2026-12-27 09:00:00');

        $this->dashboard()
            ->assertSeeInOrder(['AP-BARU', 'Menunggu', 'Konfirmasi', 'AP-LAMA', 'Belum Bayar', 'Lihat'])
            ->assertSee(route('admin.pesanan.show', $baru), false)
            ->assertSee(route('admin.pesanan.show', $lama), false);
    }

    public function test_menu_kelola_website_bisa_diklik_dan_menyala(): void
    {
        $this->dashboard()
            ->assertSee('<title>Dashboard · Alas Pitu</title>', false)
            ->assertSee(route('admin.beranda.index'), false);

        $html = $this->get('/admin/kelola-beranda/halaman/beranda')->assertOk()->getContent();
        $this->assertStringContainsString('<title>Kelola Website · Alas Pitu</title>', $html);
        $this->assertMatchesRegularExpression('/nav-item is-aktif"\s+aria-current="page"\s*>.*?Kelola Website/s', $html);
    }
}
