<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\BerandaKonten;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=KelolaWebsiteTest
 */
class KelolaWebsiteTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/admin/kelola-beranda/halaman/beranda';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        DB::table('admin')->insert([
            'nama' => 'Admin', 'email' => 'admin@alaspitu.com', 'password' => bcrypt('password'),
        ]);
        $this->actingAs(Admin::first(), 'admin');
        $this->get(self::URL)->assertOk();
    }

    private function bagian(string $nama): ?BerandaKonten
    {
        return BerandaKonten::where('page_slug', 'beranda')->where('section', $nama)->first();
    }

    private function urutan(): array
    {
        return array_keys($this->get(self::URL)->viewData('sections'));
    }

    public function test_tamu_tidak_bisa_membuka(): void
    {
        $this->app['auth']->forgetGuards();
        $this->flushSession();

        $this->get(self::URL)->assertRedirect();
    }

    public function test_bagian_bisa_ditambah_disimpan_dan_diterbitkan(): void
    {
        $this->post(self::URL . '/bagian', ['section_label' => 'Promo Akhir Tahun', 'section_type' => 'cta'])
            ->assertRedirect(self::URL . '/promo-akhir-tahun');

        $this->post(self::URL . '/promo-akhir-tahun/draft', ['content' => ['title' => 'Diskon']]);
        $this->assertSame('Diskon', $this->bagian('promo-akhir-tahun')->draft_content['title']);
        $this->assertNull($this->bagian('promo-akhir-tahun')->published_content);

        // Terbitkan: yang baru diketik ikut tersimpan, bukan draf lama
        $this->post(self::URL . '/promo-akhir-tahun/draft', ['content' => ['title' => 'Diskon 7%'], 'aksi' => 'terbit'])
            ->assertSessionHas('success', 'Konten berhasil diterbitkan.');
        $this->assertSame('Diskon 7%', $this->bagian('promo-akhir-tahun')->published_content['title']);
    }

    public function test_nama_yang_pernah_dihapus_bisa_dipakai_lagi(): void
    {
        $data = ['section_label' => 'Promo', 'section_type' => 'cta'];

        $this->post(self::URL . '/bagian', $data);
        $this->post(self::URL . '/promo/draft', ['content' => ['title' => 'Lama']]);
        $this->delete(self::URL . '/promo/hapus');
        $this->assertNotContains('promo', $this->urutan());

        $this->post(self::URL . '/bagian', $data)->assertRedirect(self::URL . '/promo');
        $this->assertContains('promo', $this->urutan());
        $this->assertNull($this->bagian('promo')->draft_content);
    }

    public function test_bagian_bawaan_yang_dihapus_kembali_dengan_isinya(): void
    {
        $this->post(self::URL . '/hero/draft', ['content' => ['title' => 'Judul Hero']]);
        $this->delete(self::URL . '/hero/hapus');

        $this->post(self::URL . '/bagian', ['section_label' => 'Hero', 'section_type' => 'hero'])->assertRedirect(self::URL . '/hero');

        $this->assertSame('Judul Hero', $this->bagian('hero')->draft_content['title']);
        $this->assertFalse($this->bagian('hero')->is_custom);
    }

    public function test_urutan_bagian_tersimpan(): void
    {
        $awal = $this->urutan();
        $baru = array_reverse($awal);

        $this->postJson(self::URL . '/urutan', ['urutan' => [...$baru, 'tidak-ada']])->assertOk();

        $this->assertSame($baru, $this->urutan());
    }

    public function test_jenis_bagian_wajib_dipilih_dan_pesannya_tampil(): void
    {
        $this->from(self::URL)->followingRedirects()
            ->post(self::URL . '/bagian', ['section_label' => 'Promo', 'section_type' => ''])
            ->assertSee('Pilih jenis bagian terlebih dahulu.');
    }

    public function test_file_bukan_gambar_ditolak_dengan_pesan(): void
    {
        $this->from(self::URL . '/hero')->followingRedirects()
            ->post(self::URL . '/hero/draft', [
                'content' => ['title' => 'x'], 'hero_image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
            ])
            ->assertSee('File harus berupa gambar.');
    }
}
