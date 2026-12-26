<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=RiwayatPesananTest
 */
class RiwayatPesananTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private Tiket $tiket;
    private int $nomor = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-20 10:00:00');

        $this->admin = Admin::create([
            'nama' => 'Admin Alas Pitu', 'email' => 'admin@alaspitu.com', 'password' => 'password', 'role' => 'admin',
        ]);
        $this->tiket = Tiket::create([
            'admin_id' => $this->admin->id, 'nama_tiket' => 'Tiket Masuk', 'kategori' => 'Masuk',
            'harga' => 25000, 'kuota' => 100, 'status' => Tiket::STATUS_AKTIF,
        ]);
    }

    private function buatPesanan(string $nama, string $status, ?string $bayar = null, ?string $diverifikasi = null): Pesanan
    {
        $this->nomor++;
        $user = User::create([
            'nama' => $nama, 'email' => "p{$this->nomor}@example.com", 'no_hp' => '0812', 'password' => 'password',
        ]);
        $pesanan = Pesanan::create([
            'user_id' => $user->id, 'kode_booking' => 'AP2026122000' . $this->nomor,
            'tanggal_kunjungan' => '2026-12-25', 'biaya_layanan' => 5000, 'total_harga' => 55000, 'status' => $status,
        ]);
        $pesanan->detailPesanan()->create([
            'tiket_id' => $this->tiket->id, 'jumlah' => 2, 'harga_satuan' => 25000, 'subtotal' => 50000,
        ]);

        if ($bayar) {
            Pembayaran::create([
                'pesanan_id' => $pesanan->id, 'metode' => 'qris', 'jumlah' => 55000, 'status' => $bayar,
                'admin_id' => $diverifikasi ? $this->admin->id : null, 'tanggal_verifikasi' => $diverifikasi,
                'alasan_penolakan' => $bayar === 'ditolak' ? 'Nominal tidak sesuai' : null,
            ]);
        }

        return $pesanan;
    }

    private function riwayat(array $filter = [])
    {
        return $this->actingAs($this->admin, 'admin')
            ->get(route('admin.riwayat.index', $filter))
            ->assertOk();
    }

    private function nama($respons): array
    {
        return $respons->viewData('riwayat')->map(fn ($p) => $p->user->nama)->all();
    }

    public function test_tamu_tidak_bisa_membuka_riwayat(): void
    {
        $this->get('/admin/riwayat')->assertRedirect();
    }

    public function test_hanya_pesanan_yang_selesai_diproses_yang_tampil(): void
    {
        $this->buatPesanan('Sudah Konfirmasi', 'terkonfirmasi', 'diterima', '2026-12-19 09:00:00');
        $this->buatPesanan('Kena Tolak', 'menunggu_pembayaran', 'ditolak', '2026-12-20 09:00:00');
        $this->buatPesanan('Batal', 'dibatalkan');
        $this->buatPesanan('Belum Bayar', 'menunggu_pembayaran');
        $this->buatPesanan('Masih Menunggu', 'menunggu_konfirmasi', 'menunggu');

        $respons = $this->riwayat();

        // Urut dari yang terakhir diproses
        $this->assertSame(['Batal', 'Kena Tolak', 'Sudah Konfirmasi'], $this->nama($respons));
        $this->assertSame(
            ['dikonfirmasi' => 1, 'ditolak' => 1, 'dibatalkan' => 1],
            $respons->viewData('statistik')
        );
        $respons->assertSee('Tiket Masuk × 2')
            ->assertSee('Rp 55.000')
            ->assertSee('19 Des 2026, 09:00')
            ->assertSee('oleh Admin Alas Pitu')
            ->assertSee('Nominal tidak sesuai');
    }

    public function test_pesanan_yang_mengunggah_ulang_bukti_keluar_dari_riwayat(): void
    {
        $pesanan = $this->buatPesanan('Unggah Ulang', 'menunggu_pembayaran', 'ditolak', '2026-12-19 09:00:00');
        $this->assertCount(1, $this->nama($this->riwayat()));

        $pesanan->update(['status' => 'menunggu_konfirmasi']);
        $pesanan->pembayaran->update(['status' => 'menunggu']);

        $this->assertCount(0, $this->nama($this->riwayat()));
    }

    public function test_filter_status_pencarian_dan_tanggal(): void
    {
        $this->buatPesanan('Andika', 'terkonfirmasi', 'diterima', '2026-12-10 23:30:00');
        $this->buatPesanan('Siti', 'terkonfirmasi', 'diterima', '2026-12-18 09:00:00');
        $this->buatPesanan('Budi', 'menunggu_pembayaran', 'ditolak', '2026-12-18 10:00:00');

        $this->assertSame(['Budi'], $this->nama($this->riwayat(['status' => 'ditolak'])));
        $this->assertSame(['Siti'], $this->nama($this->riwayat(['cari' => 'sit'])));
        $this->assertSame(['Andika'], $this->nama($this->riwayat(['cari' => 'AP20261220001'])));
        $this->assertSame(['Andika'], $this->nama($this->riwayat(['dari' => '2026-12-01', 'sampai' => '2026-12-10'])));
        $this->assertSame(['Siti'], $this->nama($this->riwayat(['status' => 'dikonfirmasi', 'dari' => '2026-12-11'])));
        // Tanggal terbalik ditukar
        $this->assertSame(['Andika'], $this->nama($this->riwayat(['dari' => '2026-12-10', 'sampai' => '2026-12-01'])));
    }

    public function test_filter_tidak_valid_diabaikan(): void
    {
        $this->buatPesanan('Andika', 'terkonfirmasi', 'diterima', '2026-12-10 09:00:00');

        $this->assertSame(['Andika'], $this->nama($this->riwayat(['status' => 'ngawur', 'dari' => 'kemarin'])));
        $this->actingAs($this->admin, 'admin')->get('/admin/riwayat?status[]=x&cari[]=y&dari[]=z')->assertOk();
    }

    public function test_riwayat_kosong_dan_paginasi(): void
    {
        $this->riwayat()->assertSee('Belum ada pesanan yang selesai diproses.');

        for ($i = 0; $i < 11; $i++) {
            $this->buatPesanan("Pengunjung {$i}", 'terkonfirmasi', 'diterima', '2026-12-10 09:00:00');
        }

        $this->riwayat()->assertSee('Menampilkan 1–10 dari 11 data');
        $this->assertCount(1, $this->nama($this->riwayat(['page' => 2])));
    }
}
