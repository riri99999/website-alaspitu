<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pesan tiket → bayar → diperiksa admin → e-ticket.
 * Jalankan: php artisan test --filter=PemesananTest
 */
class PemesananTest extends TestCase
{
    use RefreshDatabase;

    private User $pengunjung;
    private Tiket $reguler;
    private Tiket $premium;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $admin = Admin::create(['nama' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password']);
        $this->pengunjung = $this->buatUser('desi@example.com');
        $this->reguler = $this->buatTiket($admin, 'Tiket Reguler', 35000);
        $this->premium = $this->buatTiket($admin, 'Tiket Premium', 190000);
    }

    private function buatUser(string $email): User
    {
        return User::create(['nama' => 'Desi', 'email' => $email, 'no_hp' => '081200000000', 'password' => 'password']);
    }

    private function buatTiket(Admin $admin, string $nama, int $harga): Tiket
    {
        return Tiket::create([
            'admin_id' => $admin->id, 'nama_tiket' => $nama, 'kategori' => Tiket::KATEGORI_BAWAAN,
            'harga' => $harga, 'deskripsi' => 'Tiket', 'kuota' => null, 'status' => Tiket::STATUS_AKTIF,
        ]);
    }

    private function pesan(array $ubah = []): Pesanan
    {
        $this->actingAs($this->pengunjung)->post('/pesan', $ubah + [
            'no_whatsapp' => '0812-3456-7890',
            'tanggal_kunjungan' => now()->addDay()->toDateString(),
            'tiket' => [$this->reguler->id => 2],
            'setuju' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect();

        return Pesanan::latest('id')->firstOrFail();
    }

    private function unggah(Pesanan $pesanan, string $halaman = 'pembayaran')
    {
        return $this->actingAs($this->pengunjung)->post("/pesan/{$pesanan->kode_booking}/{$halaman}", [
            'metode' => 'qris',
            'bukti_bayar' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
            'setuju' => '1',
        ])->assertSessionHasNoErrors();
    }

    private function admin(): static
    {
        return $this->actingAs(Admin::first(), 'admin');
    }

    public function test_pesan_wajib_login_lalu_kembali_ke_halaman_pesan(): void
    {
        $this->get('/pesan')->assertRedirect(route('login'));
        $this->post('/login', ['email' => 'desi@example.com', 'password' => 'password'])->assertRedirect(url('/pesan'));
        $this->get('/pesan')->assertOk()->assertSee('desi@example.com');
    }

    public function test_pengunjung_tidak_diarahkan_ke_halaman_admin_setelah_login(): void
    {
        $this->get('/admin/tiket');
        $this->post('/login', ['email' => 'desi@example.com', 'password' => 'password'])->assertRedirect(route('dashboard'));
    }

    public function test_tiket_mengikuti_kelola_tiket_admin(): void
    {
        $baru = $this->buatTiket(Admin::first(), 'Tiket Rombongan', 30000);
        $mati = $this->buatTiket(Admin::first(), 'Tiket Lama', 1000);
        $mati->update(['status' => Tiket::STATUS_NONAKTIF]);

        $this->actingAs($this->pengunjung)->get('/pesan')->assertOk()
            ->assertSee('Tiket Reguler')->assertSee('Tiket Premium')->assertSee('Tiket Rombongan')->assertDontSee('Tiket Lama');
        $this->get("/pesan?tiket={$this->premium->id}")->assertOk()->assertSee('Rp190.000');
        $this->get("/pesan?tiket={$baru->id}")->assertOk()->assertSee('Rp30.000');
    }

    public function test_halaman_pesan_tetap_terbuka_kalau_belum_ada_tiket(): void
    {
        Tiket::query()->update(['status' => Tiket::STATUS_NONAKTIF]);
        $this->actingAs($this->pengunjung)->get('/pesan')->assertOk()->assertSee('Tiket belum tersedia');
    }

    public function test_pesanan_atas_nama_akun_yang_login(): void
    {
        $orangLain = $this->buatUser('lain@example.com');

        // Email orang lain yang diselipkan ke form harus diabaikan
        $pesanan = $this->pesan(['email_pemesan' => 'lain@example.com', 'nama_pemesan' => 'Orang Iseng']);

        $this->assertSame($this->pengunjung->id, $pesanan->user_id);
        $this->assertSame(70000, (int) $pesanan->total_harga);
        $this->assertSame('Desi', $orangLain->fresh()->nama);
        $this->assertSame('081200000000', $orangLain->fresh()->no_hp);
        $this->assertSame('081234567890', $this->pengunjung->fresh()->no_hp);
    }

    public function test_alur_sampai_e_ticket(): void
    {
        $pesanan = $this->pesan();
        $alamat = "/pesan/{$pesanan->kode_booking}";

        $this->get("{$alamat}/pembayaran")->assertOk()->assertSee('QRIS')->assertDontSee('Bayar di Tempat');
        $this->unggah($pesanan)->assertRedirect("{$alamat}/sukses");
        $this->get("{$alamat}/sukses")->assertOk()->assertSee('Menunggu Verifikasi');
        $this->get("{$alamat}/e-ticket")->assertForbidden();

        $this->admin()->patch("/admin/pesanan/{$pesanan->id}/konfirmasi")->assertSessionHas('success');

        foreach (['sukses', 'detail', 'e-ticket', 'e-ticket?unduh=1'] as $halaman) {
            $this->get("{$alamat}/{$halaman}")->assertOk()->assertSee($pesanan->kode_booking);
        }
        $this->get('/riwayat-pemesanan')->assertOk()->assertSee($pesanan->kode_booking)->assertSee('Terverifikasi');
    }

    public function test_ditolak_lalu_unggah_ulang_tanpa_pesanan_dobel(): void
    {
        $pesanan = $this->pesan();
        $alamat = "/pesan/{$pesanan->kode_booking}";
        $this->unggah($pesanan);
        $buktiLama = $pesanan->pembayaran()->value('bukti_bayar');

        $this->admin()->patch("/admin/pesanan/{$pesanan->id}/tolak", ['alasan_penolakan' => 'Foto buram sekali']);

        foreach (['sukses', 'detail', 'unggah-ulang'] as $halaman) {
            $this->get("{$alamat}/{$halaman}")->assertOk()->assertSee('Foto buram sekali');
        }
        $this->get('/riwayat-pemesanan')->assertSee('Foto buram sekali');
        $this->get("{$alamat}/pembayaran")->assertRedirect("{$alamat}/unggah-ulang");

        $this->unggah($pesanan, 'unggah-ulang')->assertRedirect("{$alamat}/sukses");

        $pembayaran = Pembayaran::where('pesanan_id', $pesanan->id)->sole();
        $this->assertSame(Pembayaran::STATUS_MENUNGGU, $pembayaran->status);
        $this->assertNull($pembayaran->alasan_penolakan);
        Storage::disk('public')->assertExists($pembayaran->bukti_bayar);
        Storage::disk('public')->assertMissing($buktiLama);

        $this->admin()->patch("/admin/pesanan/{$pesanan->id}/konfirmasi")->assertSessionHas('success');
        $this->get("{$alamat}/e-ticket")->assertOk();
    }

    public function test_bukti_tidak_bisa_dikirim_dua_kali(): void
    {
        $pesanan = $this->pesan();
        $this->unggah($pesanan);
        $this->unggah($pesanan)->assertRedirect("/pesan/{$pesanan->kode_booking}/sukses");
        $this->assertSame(1, Pembayaran::where('pesanan_id', $pesanan->id)->count());
    }

    public function test_pesanan_orang_lain_tidak_bisa_dibuka(): void
    {
        $pesanan = $this->pesan();
        $this->actingAs($this->buatUser('lain@example.com'));

        foreach (['pembayaran', 'sukses', 'detail', 'e-ticket', 'unggah-ulang'] as $halaman) {
            $this->get("/pesan/{$pesanan->kode_booking}/{$halaman}")->assertNotFound();
        }
        $this->get('/riwayat-pemesanan')->assertOk()->assertDontSee($pesanan->kode_booking);
    }

    public function test_tidak_ada_link_kosong(): void
    {
        $pesanan = $this->pesan();
        $this->unggah($pesanan);

        foreach (['/pesan', '/riwayat-pemesanan', "/pesan/{$pesanan->kode_booking}/sukses", "/pesan/{$pesanan->kode_booking}/detail"] as $halaman) {
            $this->get($halaman)->assertOk()->assertDontSee('href="#"', false);
        }
        $this->get('/testing/pembayaran')->assertNotFound();
    }
}
