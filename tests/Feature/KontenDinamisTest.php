<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BerandaKonten;
use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Yang diubah admin harus tampil di halaman pengunjung.
 * Jalankan: php artisan test --filter=KontenDinamisTest
 */
class KontenDinamisTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/admin/kelola-beranda/halaman';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(Admin::first(), 'admin');
    }

    private function simpan(string $bagian, array $isi, string $aksi = 'terbit')
    {
        $this->get(self::URL . "/{$bagian}"); // baris bagian bawaan dibuat saat halamannya dibuka

        return $this->post(self::URL . "/{$bagian}/draft", ['content' => $isi, 'aksi' => $aksi])->assertSessionHasNoErrors();
    }

    /** Buka tab-nya dulu supaya semua bagian bawaan tercatat. */
    private function bukaTab(string $halaman): void
    {
        $this->get(self::URL . "/{$halaman}")->assertOk();
    }

    public function test_draf_belum_tampil_setelah_terbit_baru_tampil(): void
    {
        $this->bukaTab('beranda');
        $this->simpan('beranda/hero', ['title' => 'Judul *Baru* Kita'], 'draf');
        $this->get('/')->assertSee('Lebih Banyak Cerita')->assertDontSee('Kita');

        $this->simpan('beranda/hero', ['title' => 'Judul *Baru* Kita']);
        $this->get('/')->assertSee('Judul <span class="accent">Baru</span> Kita', false)
            ->assertDontSee('Lebih Banyak Cerita')
            ->assertSee('udara sejuk'); // isian yang tidak diubah tetap
    }

    public function test_form_admin_berisi_teks_yang_sedang_tampil(): void
    {
        $this->get(self::URL . '/beranda')->assertOk()->assertSee('Lebih Banyak Cerita')->assertSee('images/hero.jpg', false);
        $this->get(self::URL . '/tentang-kami')->assertOk();
        $this->get(self::URL . '/tentang-kami/cerita-mereka')->assertOk()->assertSee('Budi Santono');
        $this->get(self::URL . '/tentang-kami/visi-misi')->assertOk()->assertSee('Inovasi Pertunjukan');
    }

    public function test_html_dari_isian_admin_tidak_dijalankan(): void
    {
        $this->bukaTab('beranda');
        $this->simpan('beranda/hero', ['title' => '<script>alert(1)</script> *<b>x</b>*']);
        $this->get('/')->assertDontSee('<script>alert(1)', false)->assertDontSee('<b>x</b>', false);
    }

    public function test_misi_testimoni_dan_kontak(): void
    {
        $this->bukaTab('beranda');
        $this->bukaTab('tentang-kami');
        $this->simpan('beranda/visi-misi', ['vision' => 'Visi baru', 'missions' => [['title' => 'Misi A', 'text' => 'Isi A'], 'Misi lama tanpa judul']]);
        $this->simpan('beranda/kontak-peta', ['instagram' => '@akunbaru', 'address' => 'Jalan Baru 1']);
        $this->get('/')->assertSee('Visi baru')->assertSee('Isi A')->assertSee('Misi lama tanpa judul')->assertDontSee('Inovasi Pertunjukan')
            ->assertSee('Jalan Baru 1')->assertSee('https://www.instagram.com/akunbaru', false);
        $this->get('/tentang')->assertSee('Inovasi Pertunjukan'); // halaman lain tidak ikut berubah

        $this->simpan('tentang-kami/cerita-mereka', ['testimonis' => [['name' => 'Rani', 'message' => 'Seru!', 'rating' => 4]]]);
        $this->get('/tentang')->assertSee('Rani')->assertSee('★★★★')->assertDontSee('Budi Santono');

        $this->simpan('tentang-kami/cerita-mereka', ['testimonis' => '']); // semua testimoni dihapus
        $this->get('/tentang')->assertOk()->assertDontSee('Rani')->assertDontSee('Budi Santono');
    }

    public function test_sembunyi_hapus_dan_urutan_bagian(): void
    {
        $this->bukaTab('beranda');
        $this->post(self::URL . '/beranda/visi-misi/visibility');
        $this->delete(self::URL . '/beranda/kontak-peta/hapus');
        $this->postJson(self::URL . '/beranda/urutan', ['urutan' => ['mengenal-lebih-dekat', 'hero']]);

        $this->get('/')->assertOk()->assertDontSee('Maju Bersama')->assertDontSee('id="kontak"', false)
            ->assertSeeInOrder(['Mengenal Lebih Dekat', 'Lebih Banyak Cerita']);
    }

    public function test_semua_jenis_bagian_tambahan_tampil(): void
    {
        $this->bukaTab('beranda');
        foreach (['hero', 'about', 'gallery', 'wahana', 'faq', 'cta', 'content'] as $jenis) {
            $this->post(self::URL . '/beranda/bagian', ['section_label' => "Tambahan {$jenis}", 'section_type' => $jenis]);
            $this->get('/')->assertDontSee("Judul {$jenis}");

            $this->simpan("beranda/tambahan-{$jenis}", ['title' => "Judul {$jenis}", 'button_text' => 'Klik', 'button_url' => 'javascript:alert(1)']);
            $this->get('/')->assertOk()->assertSee("Judul {$jenis}")->assertDontSee('javascript:', false);
        }
        $this->assertSame(7, BerandaKonten::where('is_custom', true)->count());
    }

    public function test_halaman_tetap_terbuka_kalau_semua_isian_dikosongkan(): void
    {
        foreach (BerandaKonten::BAGIAN as $halaman => $bagian) {
            $this->bukaTab($halaman);
            foreach (array_keys($bagian) as $kunci) {
                $kosong = array_map(fn () => '', BerandaKonten::where('page_slug', $halaman)->where('section', $kunci)->first()->isiTampil());
                $this->simpan("{$halaman}/{$kunci}", $kosong);
            }
        }
        $this->get('/')->assertOk();
        $this->get('/tentang')->assertOk();
        $this->get(self::URL . '/tentang-kami/cerita-mereka')->assertOk();
    }

    public function test_event_hanya_menampilkan_show_yang_terbit_dan_aktif(): void
    {
        $magic = Event::where('nama_event', 'Magic Show')->first();
        $this->get('/event')->assertOk()->assertSee('Magic Show')->assertSee('Senin - Jumat')->assertSee('10.00 WIB');

        $magic->update(['aktif' => false]);
        $this->get('/event')->assertDontSee('Magic Show');
        $this->get("/event/{$magic->id}")->assertNotFound();

        $magic->update(['aktif' => true, 'status' => 'draf']);
        $this->get("/event/{$magic->id}")->assertNotFound();
    }

    public function test_detail_show_menampilkan_tanggal_tayang_terdekat(): void
    {
        $magic = Event::where('nama_event', 'Magic Show')->first(); // Senin - Jumat: 10.00, 13.00, 15.00

        Carbon::setTestNow('2026-12-25 14:00'); // Jumat siang: tinggal jam 15.00
        $this->assertSame(
            ['2026-12-25' => ['15.00'], '2026-12-28' => ['10.00', '13.00', '15.00'], '2026-12-29' => ['10.00', '13.00', '15.00']],
            $magic->tanggalTerdekat(3)
        );
        $this->get("/event/{$magic->id}")->assertOk()->assertSee('Panggung Magic Show')->assertSee('15.00 WIB');

        $magic->jadwalSesi()->update(['hari' => 'Sen, Sel, Rab, Sab']);
        $this->assertSame(['Senin - Rabu, Sabtu'], array_keys($magic->fresh()->jadwalRingkas()));

        $magic->jadwalSesi()->delete();
        $this->get("/event/{$magic->id}")->assertOk()->assertSee('Jadwal menyusul');
    }

    public function test_halaman_tiket_mengikuti_kelola_tiket(): void
    {
        Tiket::where('nama_tiket', 'Tiket Premium')->update(['status' => Tiket::STATUS_NONAKTIF]);
        $reguler = Tiket::where('nama_tiket', 'Tiket Reguler')->first();

        $this->get('/tiket')->assertOk()->assertSee('Tiket Reguler')->assertSee('Rp 35.000')->assertDontSee('Tiket Premium')
            ->assertSee(route('pemesanan.create', ['tiket' => $reguler->id]), false);
    }

    public function test_semua_foto_show_bawaan_ada_filenya(): void
    {
        foreach (Event::with('galeri')->get() as $show) {
            $this->assertNotEmpty($show->galeri, $show->nama_event);
            foreach ($show->galeri->pluck('foto')->push($show->gambar) as $foto) {
                $this->assertFileExists(public_path($foto));
            }
        }
    }

    public function test_seeder_utama_langsung_menghasilkan_tiket_terbaru(): void
    {
        $this->assertSame(['Tiket Reguler', 'Tiket Premium'], Tiket::aktif()->orderBy('harga')->pluck('nama_tiket')->all());
        $this->get('/tiket')->assertOk()->assertSee('Tiket Reguler')->assertDontSee('Tiket Masuk');
    }

    public function test_jam_website_memakai_wib(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
    }
}
