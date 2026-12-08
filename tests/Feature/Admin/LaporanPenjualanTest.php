<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\Tiket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=LaporanPenjualanTest
 */
class LaporanPenjualanTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private Tiket $tiketMasuk;
    private Tiket $tiketAtv;
    private int $nomor = 0;

    protected function setUp(): void
    {
        parent::setUp();

        // Rabu, 9 Desember 2026
        Carbon::setTestNow('2026-12-09 10:00:00');

        $this->admin = Admin::create([
            'nama'     => 'Admin Alas Pitu',
            'email'    => 'admin@alaspitu.com',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        $this->tiketMasuk = $this->buatTiket('Tiket Masuk', 25000, 1500);
        $this->tiketAtv = $this->buatTiket('ATV', 50000, 500);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function buatTiket(string $nama, int $harga, int $kuota): Tiket
    {
        return Tiket::create([
            'admin_id'   => $this->admin->id,
            'nama_tiket' => $nama,
            'kategori'   => 'Masuk',
            'harga'      => $harga,
            'kuota'      => $kuota,
            'status'     => Tiket::STATUS_AKTIF,
        ]);
    }

    private function loginAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    /**
     * Buat pesanan pada tanggal tertentu.
     * $isi: [[Tiket, jumlah], ...]
     */
    private function buatPesanan(string $tanggal, array $isi, string $status = 'terkonfirmasi', ?int $userId = null): Pesanan
    {
        $this->nomor++;
        $waktu = Carbon::parse($tanggal . ' 09:00:00');

        $userId ??= DB::table('user')->insertGetId([
            'nama'       => 'Pengunjung ' . $this->nomor,
            'email'      => "pengunjung{$this->nomor}@example.com",
            'no_hp'      => '0812000000' . $this->nomor,
            'password'   => bcrypt('password'),
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        $subtotal = array_sum(array_map(fn ($baris) => $baris[0]->harga * $baris[1], $isi));

        $pesanan = Pesanan::create([
            'user_id'           => $userId,
            'kode_booking'      => 'AP' . str_pad((string) $this->nomor, 11, '0', STR_PAD_LEFT),
            'tanggal_kunjungan' => $waktu->copy()->addDays(3)->toDateString(),
            'biaya_layanan'     => 5000,
            'total_harga'       => $subtotal + 5000,
            'status'            => $status,
        ]);
        $pesanan->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->save();

        foreach ($isi as [$tiket, $jumlah]) {
            DB::table('detail_pesanan')->insert([
                'pesanan_id'   => $pesanan->id,
                'tiket_id'     => $tiket->id,
                'jumlah'       => $jumlah,
                'harga_satuan' => $tiket->harga,
                'subtotal'     => $tiket->harga * $jumlah,
                'created_at'   => $waktu,
                'updated_at'   => $waktu,
            ]);
        }

        return $pesanan;
    }

    public function test_tamu_tidak_bisa_membuka_laporan(): void
    {
        $this->get('/admin/laporan')->assertRedirect();
        $this->get('/admin/laporan/unduh')->assertRedirect();
    }

    public function test_hanya_pesanan_terkonfirmasi_yang_dihitung(): void
    {
        $this->buatPesanan('2026-12-07', [[$this->tiketMasuk, 2], [$this->tiketAtv, 1]]); // 100.000
        $this->buatPesanan('2026-12-08', [[$this->tiketMasuk, 4]]);                       // 100.000
        $this->buatPesanan('2026-12-08', [[$this->tiketAtv, 9]], 'menunggu_konfirmasi');
        $this->buatPesanan('2026-12-08', [[$this->tiketAtv, 9]], 'menunggu_pembayaran');
        $this->buatPesanan('2026-12-08', [[$this->tiketAtv, 9]], 'dibatalkan');

        $respon = $this->loginAdmin()->get('/admin/laporan')->assertOk();

        $respon->assertViewHas('statistik', [
            'pendapatan'    => 200000,
            'pengunjung'    => 2,
            'tiket_terjual' => 7,
        ]);
        $respon->assertSee('Rp 200rb');
        $respon->assertSee('Laporan Penjualan');
        $respon->assertSee('Tiket Masuk');
    }

    public function test_pengunjung_dihitung_per_orang_bukan_per_pesanan(): void
    {
        $pertama = $this->buatPesanan('2026-12-07', [[$this->tiketMasuk, 1]]);
        $this->buatPesanan('2026-12-08', [[$this->tiketMasuk, 1]], 'terkonfirmasi', $pertama->user_id);

        $this->loginAdmin()->get('/admin/laporan')
            ->assertViewHas('statistik', fn ($s) => $s['pengunjung'] === 1 && $s['tiket_terjual'] === 2);
    }

    public function test_bawaan_periode_30_hari_terakhir(): void
    {
        $this->buatPesanan('2026-11-10', [[$this->tiketMasuk, 1]]); // hari pertama periode
        $this->buatPesanan('2026-11-09', [[$this->tiketMasuk, 5]]); // sudah lewat 30 hari

        $respon = $this->loginAdmin()->get('/admin/laporan')->assertOk();

        $respon->assertViewHas('filter', fn ($f) => $f['dari']->toDateString() === '2026-11-10'
            && $f['sampai']->toDateString() === '2026-12-09'
            && $f['tiket'] === null);
        $respon->assertViewHas('statistik', fn ($s) => $s['tiket_terjual'] === 1);
    }

    public function test_filter_periode_dan_jenis_tiket(): void
    {
        $this->buatPesanan('2026-10-01', [[$this->tiketMasuk, 2], [$this->tiketAtv, 3]]);
        $this->buatPesanan('2026-10-31', [[$this->tiketAtv, 1]]);
        $this->buatPesanan('2026-11-01', [[$this->tiketAtv, 10]]); // di luar periode

        $respon = $this->loginAdmin()
            ->get('/admin/laporan?dari=2026-10-01&sampai=2026-10-31&tiket=' . $this->tiketAtv->id)
            ->assertOk();

        $respon->assertViewHas('statistik', [
            'pendapatan'    => 200000,
            'pengunjung'    => 2,
            'tiket_terjual' => 4,
        ]);
        // Kapasitas hanya dari tiket yang dipilih (ATV = 500).
        $respon->assertViewHas('kapasitas', ['total' => 500, 'terjual' => 4, 'tersisa' => 496, 'persen' => 1]);
    }

    public function test_tabel_rincian_dikelompokkan_per_tanggal_dan_tiket(): void
    {
        $this->buatPesanan('2026-12-07', [[$this->tiketMasuk, 2]]);
        $this->buatPesanan('2026-12-07', [[$this->tiketMasuk, 3], [$this->tiketAtv, 1]]);
        $this->buatPesanan('2026-12-08', [[$this->tiketMasuk, 1]]);

        $respon = $this->loginAdmin()->get('/admin/laporan')->assertOk();

        $rincian = $respon->viewData('rincian');
        $this->assertSame(3, $rincian->total());

        $baris = collect($rincian->items())
            ->map(fn ($b) => [$b->tanggal, $b->nama_tiket, (int) $b->terjual, (int) $b->total])
            ->all();

        $this->assertSame([
            ['2026-12-08', 'Tiket Masuk', 1, 25000],
            ['2026-12-07', 'ATV', 1, 50000],
            ['2026-12-07', 'Tiket Masuk', 5, 125000],
        ], $baris);

        $respon->assertSee('07 Des 2026');
        $respon->assertSee('Rp 125.000');
    }

    public function test_grafik_menjumlahkan_penjualan_per_hari(): void
    {
        $this->buatPesanan('2026-11-30', [[$this->tiketMasuk, 2]]); // Senin  50.000
        $this->buatPesanan('2026-12-07', [[$this->tiketMasuk, 4]]); // Senin 100.000
        $this->buatPesanan('2026-12-06', [[$this->tiketAtv, 1]]);   // Minggu 50.000

        $grafik = $this->loginAdmin()->get('/admin/laporan')->assertOk()->viewData('grafik');

        $this->assertSame(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'], array_column($grafik, 'singkat'));
        $this->assertSame([150000, 0, 0, 0, 0, 0, 50000], array_column($grafik, 'total'));
    }

    public function test_filter_tidak_valid_kembali_ke_bawaan(): void
    {
        $this->loginAdmin()
            ->get('/admin/laporan?dari=kemarin&sampai=2026-02-30&tiket=abc')
            ->assertOk()
            ->assertViewHas('filter', fn ($f) => $f['dari']->toDateString() === '2026-11-10'
                && $f['sampai']->toDateString() === '2026-12-09'
                && $f['tiket'] === null);
    }

    public function test_tanggal_terbalik_ditukar(): void
    {
        $this->loginAdmin()
            ->get('/admin/laporan?dari=2026-12-01&sampai=2026-11-01')
            ->assertOk()
            ->assertViewHas('filter', fn ($f) => $f['dari']->toDateString() === '2026-11-01'
                && $f['sampai']->toDateString() === '2026-12-01');
    }

    public function test_halaman_tetap_tampil_tanpa_data(): void
    {
        $this->loginAdmin()->get('/admin/laporan')
            ->assertOk()
            ->assertSee('Belum ada penjualan di periode ini')
            ->assertViewHas('kapasitas', ['total' => 2000, 'terjual' => 0, 'tersisa' => 2000, 'persen' => 0]);
    }

    public function test_unduh_laporan_csv_sesuai_filter(): void
    {
        $this->buatPesanan('2026-12-07', [[$this->tiketMasuk, 2], [$this->tiketAtv, 1]]);
        $this->buatPesanan('2026-12-08', [[$this->tiketAtv, 2]], 'menunggu_konfirmasi');

        $respon = $this->loginAdmin()->get('/admin/laporan/unduh?dari=2026-12-01&sampai=2026-12-09');

        $respon->assertOk();
        $respon->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString(
            'laporan-penjualan_2026-12-01_2026-12-09.csv',
            $respon->headers->get('content-disposition')
        );

        $isi = $respon->streamedContent();
        $this->assertStringContainsString('No;Tanggal;"Nama Tiket";"Tiket Terjual";"Harga Satuan";"Total Penjualan"', $isi);
        $this->assertStringContainsString('1;07/12/2026;ATV;1;50000;50000', $isi);
        $this->assertStringContainsString('2;07/12/2026;"Tiket Masuk";2;25000;50000', $isi);
        $this->assertStringContainsString(';;Total;3;;100000', $isi);
    }
}
