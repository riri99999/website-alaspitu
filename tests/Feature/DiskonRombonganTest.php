<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use App\Support\RingkasanPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Diskon rombongan (20-29 orang 7%, 30 orang ke atas 10%) dan QRIS-nya.
 * Jalankan: php artisan test --filter=DiskonRombonganTest
 */
class DiskonRombonganTest extends TestCase
{
    use RefreshDatabase;

    private Tiket $reguler;
    private Tiket $premium;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $admin = Admin::create(['nama' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password']);
        $this->reguler = $this->tiket($admin, 'Tiket Reguler', 35000);
        $this->premium = $this->tiket($admin, 'Tiket Premium', 190000);
        $this->actingAs(User::create(['nama' => 'Desi', 'email' => 'desi@example.com', 'no_hp' => '0812', 'password' => 'password']));
    }

    private function tiket(Admin $admin, string $nama, int $harga): Tiket
    {
        return Tiket::create(['admin_id' => $admin->id, 'nama_tiket' => $nama, 'kategori' => Tiket::KATEGORI_BAWAAN,
            'harga' => $harga, 'deskripsi' => 'Tiket', 'status' => Tiket::STATUS_AKTIF]);
    }

    private function pesan(array $tiket): Pesanan
    {
        $this->post('/pesan', [
            'no_whatsapp' => '081234567890', 'tanggal_kunjungan' => now()->addDay()->toDateString(), 'tiket' => $tiket, 'setuju' => '1',
            'diskon_persen' => 99, 'total_harga' => 1, // angka titipan dari form harus diabaikan
        ])->assertSessionHasNoErrors();

        return Pesanan::latest('id')->firstOrFail();
    }

    public static function jumlahOrang(): array
    {
        return [
            '19 orang' => [19, 0, 665000, false],
            '20 orang' => [20, 7, 651000, true],
            '29 orang' => [29, 7, 943950, true],
            '30 orang' => [30, 10, 945000, true],
            '100 orang' => [100, 10, 3150000, true],
        ];
    }

    #[DataProvider('jumlahOrang')]
    public function test_diskon_dan_qris_mengikuti_jumlah_orang(int $orang, int $persen, int $total, bool $rombongan): void
    {
        $pesanan = $this->pesan([$this->reguler->id => $orang]);

        $this->assertSame($persen, $pesanan->diskon_persen);
        $this->assertSame($total, (int) $pesanan->total_harga);
        $this->assertSame($orang * 35000 - $total, $pesanan->nominalDiskon());
        $this->assertSame($rombongan ? 'images/qris-rombongan.jpeg' : 'images/qris-perorangan.jpeg', $pesanan->gambarQris());

        $halaman = $this->get("/pesan/{$pesanan->kode_booking}/pembayaran")->assertOk()
            ->assertSee('Rp ' . number_format($total, 0, ',', '.'))
            ->assertSee($rombongan ? 'QRIS Rombongan' : 'QRIS Perorangan');
        $persen ? $halaman->assertSee("Diskon Rombongan ({$persen}%)") : $halaman->assertDontSee('Diskon Rombongan');
    }

    public function test_beda_jenis_tiket_dihitung_sebagai_satu_rombongan(): void
    {
        $pesanan = $this->pesan([$this->reguler->id => 15, $this->premium->id => 5]);

        $this->assertSame(7, $pesanan->diskon_persen);
        $this->assertSame((int) ((15 * 35000 + 5 * 190000) * 0.93), (int) $pesanan->total_harga);
    }

    public function test_pembayaran_admin_dan_laporan_memakai_harga_setelah_diskon(): void
    {
        $this->reguler->update(['harga' => 33333]); // harga ganjil, supaya pembulatannya ikut teruji
        $pesanan = $this->pesan([$this->reguler->id => 21, $this->premium->id => 3]);
        $total = (int) $pesanan->total_harga;

        $this->post("/pesan/{$pesanan->kode_booking}/pembayaran", [
            'metode' => 'qris', 'bukti_bayar' => UploadedFile::fake()->create('a.jpg', 10, 'image/jpeg'), 'setuju' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertSame($total, $pesanan->fresh()->pembayaran->jumlah);

        $this->actingAs(Admin::first(), 'admin')->get("/admin/pesanan/{$pesanan->id}")->assertOk()
            ->assertSee('Diskon Rombongan (7%)')->assertSee(number_format($total, 0, ',', '.'));
        $this->patch("/admin/pesanan/{$pesanan->id}/konfirmasi");

        $this->assertSame($total, RingkasanPenjualan::pendapatan());
        $this->assertSame($total, array_sum(RingkasanPenjualan::pendapatanPerHari()));
        $this->get('/admin/laporan')->assertOk()->assertSee(number_format($total, 0, ',', '.'));
        $this->assertStringContainsString((string) $total, $this->get('/admin/laporan/unduh')->streamedContent());
        $this->get("/pesan/{$pesanan->kode_booking}/detail")->assertOk()->assertSee('Diskon Rombongan (7%)');
    }

    public function test_info_diskon_tampil_di_halaman_tiket_dan_pesan(): void
    {
        $info = 'mulai 20 orang diskon 7%, mulai 30 orang diskon 10%';
        $this->get('/tiket')->assertSee($info);
        $this->get('/pesan')->assertSee($info);
        $this->get("/pesan?tiket={$this->premium->id}")->assertSee($info);
    }

    /** Gagal kalau foto QRIS belum ditaruh di public/images. */
    public function test_foto_qris_ada(): void
    {
        $this->assertFileExists(public_path('images/qris-perorangan.jpeg'));
        $this->assertFileExists(public_path('images/qris-rombongan.jpeg'));
        $this->assertFileNotEquals(public_path('images/qris-perorangan.jpeg'), public_path('images/qris-rombongan.jpeg'));
    }
}
