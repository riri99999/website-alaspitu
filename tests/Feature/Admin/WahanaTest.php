<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Wahana;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Kelola Website → Wahana, dan hasilnya di halaman pengunjung.
 * Jalankan: php artisan test --filter=WahanaTest
 */
class WahanaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    private function admin(): static
    {
        return $this->actingAs(Admin::first(), 'admin');
    }

    private function simpan(Wahana $wahana, array $ubah = [])
    {
        return $this->admin()->put("/admin/wahana/{$wahana->id}", $ubah + [
            'nama' => 'Mini Zoo Baru', 'kategori' => 'Edukasi dan Satwa', 'buka' => '1', 'unggulan' => '1',
            'urutan' => [$wahana->id], 'aktif' => [$wahana->id], 'aksi' => 'terbit',
        ]);
    }

    private function foto(string $nama): UploadedFile
    {
        // PNG 1x1 asli, karena GD belum tentu aktif di laptop
        return UploadedFile::fake()->createWithContent($nama, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    public function test_tamu_tidak_bisa_membuka(): void
    {
        $this->get('/admin/wahana')->assertRedirect();
        $this->delete('/admin/wahana/1')->assertRedirect();
        $this->assertDatabaseHas('wahana', ['id' => 1]);
    }

    public function test_tab_wahana_membuka_halaman_kelola_wahana(): void
    {
        $this->admin()->get('/admin/kelola-beranda/halaman/wahana')->assertRedirect(route('admin.wahana.index'));
        $this->get('/admin/kelola-beranda/halaman/jadwal-show')->assertRedirect(route('admin.show.index'));
        $this->get('/admin/wahana')->assertOk()->assertSee('Edit Wahana: Mini Zoo')->assertSee('WaterPark');
    }

    public function test_wahana_baru_belum_tampil_sampai_diterbitkan(): void
    {
        $this->admin()->post('/admin/wahana')->assertRedirect();
        $baru = Wahana::latest('id')->first();
        $this->get("/wahana/{$baru->id}")->assertNotFound();
        $this->get('/wahana')->assertDontSee('Wahana Baru');

        $this->simpan($baru, ['nama' => 'Flying Fox', 'deskripsi_singkat' => 'Meluncur di atas pohon'])
            ->assertSessionHas('success', 'Wahana berhasil diterbitkan');

        $this->get('/wahana')->assertSee('Flying Fox');
        $this->get("/wahana/{$baru->id}")->assertOk()->assertSee('Meluncur di atas pohon');
        $this->get('/')->assertSee('Flying Fox');
    }

    public function test_saklar_unggulan_tampil_dan_status_tutup(): void
    {
        $wahana = Wahana::first();

        $this->simpan($wahana, ['unggulan' => null, 'buka' => '0'])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Mini Zoo Baru');
        $this->get('/wahana')->assertSee('Mini Zoo Baru')->assertSee('Sedang tutup');

        $this->simpan($wahana, ['aktif' => []]);
        $this->get('/wahana')->assertDontSee('Mini Zoo Baru');
        $this->get("/wahana/{$wahana->id}")->assertNotFound();
    }

    public function test_foto_sampul_dan_galeri(): void
    {
        $wahana = Wahana::first();

        $this->simpan($wahana, ['sampul' => $this->foto('a.png'), 'galeri' => [$this->foto('b.png'), $this->foto('c.png')]])
            ->assertSessionHasNoErrors();
        $wahana->refresh();
        [$satu, $dua] = $wahana->galeri;
        $sampul = $wahana->gambar;
        Storage::disk('public')->assertExists([$sampul, $satu, $dua]);
        $this->get("/wahana/{$wahana->id}")->assertSee("storage/{$sampul}", false)->assertSee("storage/{$dua}", false);

        // Buang foto pertama dan sampul; alamat file asing tidak ikut masuk
        $this->simpan($wahana, ['hapus_sampul' => '1', 'galeri_lama' => [$dua, 'foto-admin/rahasia.png']]);
        $wahana->refresh();
        $this->assertNull($wahana->gambar);
        $this->assertSame([$dua], $wahana->galeri);
        Storage::disk('public')->assertMissing([$sampul, $satu]);

        $this->delete("/admin/wahana/{$wahana->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('wahana', ['id' => $wahana->id]);
        Storage::disk('public')->assertMissing($dua);
    }

    public function test_isian_salah_ditolak(): void
    {
        $this->simpan(Wahana::first(), ['nama' => ''])->assertSessionHasErrors(['nama' => 'Nama wahana wajib diisi.']);
        $this->simpan(Wahana::first(), ['kategori' => 'Asal'])->assertSessionHasErrors('kategori');
        $this->simpan(Wahana::first(), ['sampul' => UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')])
            ->assertSessionHasErrors('sampul');
    }

    public function test_urutan_tersimpan(): void
    {
        $id = Wahana::orderBy('urutan')->pluck('id');
        $this->simpan(Wahana::first(), ['urutan' => $id->reverse()->all(), 'aktif' => $id->all()]);
        $this->assertEquals($id->reverse()->values(), Wahana::orderBy('urutan')->pluck('id'));
    }
}
