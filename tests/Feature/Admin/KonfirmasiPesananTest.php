<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Tiket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=KonfirmasiPesananTest
 */
class KonfirmasiPesananTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private Tiket $tiket;
    private int $nomor = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'nama'     => 'Admin Alas Pitu',
            'email'    => 'admin@alaspitu.com',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        $this->tiket = Tiket::create([
            'admin_id'   => $this->admin->id,
            'nama_tiket' => 'Tiket Masuk',
            'kategori'   => 'Masuk',
            'harga'      => 25000,
            'kuota'      => 1500,
            'status'     => Tiket::STATUS_AKTIF,
        ]);
    }

    private function loginAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    /**
     * Buat pesanan 2 x Tiket Masuk (+ biaya layanan 5.000) milik pengunjung baru.
     * $pembayaran: null = belum bayar, array = kolom pembayaran yang diubah.
     */
    private function buatPesanan(string $nama, string $status, ?array $pembayaran = []): Pesanan
    {
        $this->nomor++;

        $userId = DB::table('user')->insertGetId([
            'nama'       => $nama,
            'email'      => "pengunjung{$this->nomor}@example.com",
            'no_hp'      => '0812000000' . $this->nomor,
            'password'   => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pesanan = Pesanan::create([
            'user_id'           => $userId,
            'kode_booking'      => 'AP2026120600' . $this->nomor,
            'tanggal_kunjungan' => now()->addDays(3)->toDateString(),
            'biaya_layanan'     => 5000,
            'total_harga'       => 55000,
            'status'            => $status,
        ]);

        DB::table('detail_pesanan')->insert([
            'pesanan_id'   => $pesanan->id,
            'tiket_id'     => $this->tiket->id,
            'jumlah'       => 2,
            'harga_satuan' => 25000,
            'subtotal'     => 50000,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        if ($pembayaran !== null) {
            Pembayaran::create(array_merge([
                'pesanan_id'    => $pesanan->id,
                'metode'        => 'qris',
                'jumlah'        => 55000,
                'bukti_bayar'   => 'bukti/bukti-' . $this->nomor . '.jpg',
                'status'        => Pembayaran::STATUS_MENUNGGU,
                'tanggal_bayar' => now(),
            ], $pembayaran));
        }

        return $pesanan;
    }

    public function test_tamu_tidak_bisa_membuka_konfirmasi_pesanan(): void
    {
        $this->get('/admin/pesanan')->assertRedirect();
    }

    public function test_admin_melihat_statistik_daftar_dan_detail_pesanan(): void
    {
        $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');
        $this->buatPesanan('Andika Putra', 'terkonfirmasi', ['status' => Pembayaran::STATUS_DITERIMA]);
        $this->buatPesanan('Desi', 'menunggu_pembayaran', null);

        $this->loginAdmin()
            ->get('/admin/pesanan')
            ->assertOk()
            ->assertSee('Konfirmasi Pesanan')
            ->assertSeeInOrder(['Total Tiket Terjual', '2', 'Menunggu Konfirmasi', '1', 'Pesanan Dikonfirmasi', '1'])
            // Yang menunggu konfirmasi tampil paling atas dan langsung jadi detail.
            ->assertSeeInOrder(['Daftar Pesanan', 'Siti Nurhaliza', 'Detail Pesanan', 'Siti Nurhaliza'])
            ->assertSee('Andika Putra')
            ->assertSee('Desi')
            ->assertSee('#AP20261206001')
            ->assertSee('Tiket Masuk')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 5.000')
            ->assertSee('Rp 55.000')
            ->assertSee('QRIS');
    }

    public function test_admin_bisa_mencari_pesanan_berdasarkan_nama_atau_kode(): void
    {
        $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');
        $andika = $this->buatPesanan('Andika Putra', 'menunggu_konfirmasi');

        $this->loginAdmin()
            ->get('/admin/pesanan?cari=andika')
            ->assertOk()
            ->assertSee('Andika Putra')
            ->assertDontSee('Siti Nurhaliza');

        $this->loginAdmin()
            ->get('/admin/pesanan?cari=' . $andika->kode_booking)
            ->assertSee('Andika Putra')
            ->assertDontSee('Siti Nurhaliza');
    }

    public function test_admin_bisa_membuka_detail_pesanan_lain(): void
    {
        $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');
        $desi = $this->buatPesanan('Desi', 'menunggu_pembayaran', null);

        $this->loginAdmin()
            ->get("/admin/pesanan/{$desi->id}")
            ->assertOk()
            ->assertSeeInOrder(['Detail Pesanan', 'Desi'])
            ->assertSee('Pengunjung belum mengunggah bukti pembayaran.')
            ->assertSee('Menunggu Pembayaran Pengunjung');
    }

    public function test_admin_bisa_mengonfirmasi_pesanan(): void
    {
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');

        $this->loginAdmin()
            ->patch("/admin/pesanan/{$pesanan->id}/konfirmasi")
            ->assertRedirect("/admin/pesanan/{$pesanan->id}")
            ->assertSessionHas('success', 'Pembayaran berhasil dikonfirmasi');

        $pesanan->refresh();
        $this->assertSame('terkonfirmasi', $pesanan->status);
        $this->assertSame(Pembayaran::STATUS_DITERIMA, $pesanan->pembayaran->status);
        $this->assertSame($this->admin->id, $pesanan->pembayaran->admin_id);
        $this->assertNotNull($pesanan->pembayaran->tanggal_verifikasi);
    }

    public function test_pesanan_yang_belum_bayar_tidak_bisa_dikonfirmasi(): void
    {
        $pesanan = $this->buatPesanan('Desi', 'menunggu_pembayaran', null);

        $this->loginAdmin()
            ->patch("/admin/pesanan/{$pesanan->id}/konfirmasi")
            ->assertSessionHas('error', 'Pesanan ini tidak sedang menunggu konfirmasi.');

        $this->assertSame('menunggu_pembayaran', $pesanan->fresh()->status);
    }

    public function test_pesanan_yang_sudah_dikonfirmasi_tidak_dikonfirmasi_ulang(): void
    {
        $pesanan = $this->buatPesanan('Andika Putra', 'terkonfirmasi', [
            'status'             => Pembayaran::STATUS_DITERIMA,
            'tanggal_verifikasi' => now()->subDay(),
        ]);
        $waktuLama = $pesanan->pembayaran->tanggal_verifikasi;

        $this->loginAdmin()
            ->patch("/admin/pesanan/{$pesanan->id}/konfirmasi")
            ->assertSessionHas('error');

        $this->assertEquals($waktuLama, $pesanan->pembayaran->fresh()->tanggal_verifikasi);
    }

    /* ---------- Tolak pembayaran ---------- */

    public function test_tombol_tolak_hanya_muncul_untuk_pesanan_yang_menunggu_konfirmasi(): void
    {
        $siti = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');
        $andika = $this->buatPesanan('Andika Putra', 'terkonfirmasi', ['status' => Pembayaran::STATUS_DITERIMA]);

        $this->loginAdmin()
            ->get("/admin/pesanan/{$siti->id}")
            ->assertSee('Tolak Pembayaran')
            ->assertSee('Alasan Penolakan')
            ->assertSee(route('admin.pesanan.tolak', $siti), false);

        $this->loginAdmin()
            ->get("/admin/pesanan/{$andika->id}")
            ->assertDontSee('Alasan Penolakan')
            ->assertSee('Pesanan Sudah Dikonfirmasi');
    }

    public function test_admin_bisa_menolak_pembayaran(): void
    {
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');

        $this->loginAdmin()
            ->patch("/admin/pesanan/{$pesanan->id}/tolak", ['alasan_penolakan' => 'Nominal tidak sesuai'])
            ->assertRedirect("/admin/pesanan/{$pesanan->id}")
            ->assertSessionHas('success', "Pesanan #{$pesanan->kode_booking} berhasil ditolak. Alasan penolakan disimpan untuk pengunjung.")
            ->assertSessionHas('judul_popup', 'Pembayaran Berhasil Ditolak');

        $pesanan->refresh();
        // Pesanan kembali menunggu pembayaran supaya pengunjung bisa upload bukti lagi.
        $this->assertSame('menunggu_pembayaran', $pesanan->status);
        $this->assertSame(Pembayaran::STATUS_DITOLAK, $pesanan->pembayaran->status);
        $this->assertSame('Nominal tidak sesuai', $pesanan->pembayaran->alasan_penolakan);
        $this->assertSame($this->admin->id, $pesanan->pembayaran->admin_id);
        $this->assertNotNull($pesanan->pembayaran->tanggal_verifikasi);

        $this->loginAdmin()
            ->get("/admin/pesanan/{$pesanan->id}")
            ->assertSee('Alasan: Nominal tidak sesuai')
            ->assertSee('Menunggu pengunjung mengunggah bukti pembayaran baru.')
            ->assertSee('Menunggu Pembayaran Pengunjung');
    }

    public function test_alasan_penolakan_wajib_diisi(): void
    {
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');

        foreach (['', '   ', str_repeat('a', 256)] as $alasan) {
            $this->loginAdmin()
                ->from("/admin/pesanan/{$pesanan->id}")
                ->patch("/admin/pesanan/{$pesanan->id}/tolak", ['alasan_penolakan' => $alasan])
                ->assertRedirect("/admin/pesanan/{$pesanan->id}")
                ->assertSessionHasErrorsIn('tolak', ['alasan_penolakan']);
        }

        $this->assertSame('menunggu_konfirmasi', $pesanan->fresh()->status);
        $this->assertSame(Pembayaran::STATUS_MENUNGGU, $pesanan->pembayaran->fresh()->status);
    }

    public function test_alasan_lama_dihapus_saat_bukti_baru_dikonfirmasi(): void
    {
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi', ['alasan_penolakan' => 'Bukti buram']);

        $this->loginAdmin()->patch("/admin/pesanan/{$pesanan->id}/konfirmasi")->assertSessionHas('success');

        $this->assertNull($pesanan->pembayaran->fresh()->alasan_penolakan);
    }

    public function test_pesanan_yang_sudah_dikonfirmasi_tidak_bisa_ditolak(): void
    {
        $pesanan = $this->buatPesanan('Andika Putra', 'terkonfirmasi', ['status' => Pembayaran::STATUS_DITERIMA]);

        $this->loginAdmin()
            ->patch("/admin/pesanan/{$pesanan->id}/tolak", ['alasan_penolakan' => 'Nominal tidak sesuai'])
            ->assertSessionHas('error', 'Pesanan ini tidak sedang menunggu konfirmasi.');

        $this->assertSame('terkonfirmasi', $pesanan->fresh()->status);
        $this->assertSame(Pembayaran::STATUS_DITERIMA, $pesanan->pembayaran->fresh()->status);
    }

    public function test_tamu_tidak_bisa_menolak_pembayaran(): void
    {
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi');

        $this->patch("/admin/pesanan/{$pesanan->id}/tolak")->assertRedirect();

        $this->assertSame('menunggu_konfirmasi', $pesanan->fresh()->status);
    }

    public function test_bukti_pembayaran_bisa_dilihat_dan_diunduh_admin(): void
    {
        Storage::fake('public');
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi', ['bukti_bayar' => 'bukti/bukti-transfer.jpg']);
        // Gambar PNG 1x1 (tanpa butuh ekstensi GD).
        Storage::disk('public')->put('bukti/bukti-transfer.jpg', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='
        ));

        $this->loginAdmin()
            ->get('/admin/pesanan')
            ->assertSee('bukti-transfer.jpg')
            ->assertSee('Unduh Disini');

        $this->loginAdmin()
            ->get("/admin/pesanan/{$pesanan->id}/bukti")
            ->assertOk();

        $this->loginAdmin()
            ->get("/admin/pesanan/{$pesanan->id}/bukti?unduh=1")
            ->assertOk()
            ->assertDownload('bukti-transfer.jpg');
    }

    public function test_bukti_pembayaran_tidak_bisa_dibuka_tamu(): void
    {
        Storage::fake('public');
        $pesanan = $this->buatPesanan('Siti Nurhaliza', 'menunggu_konfirmasi', ['bukti_bayar' => 'bukti/rahasia.jpg']);
        Storage::disk('public')->put('bukti/rahasia.jpg', 'isi');

        $this->get("/admin/pesanan/{$pesanan->id}/bukti")->assertRedirect();
    }
}
