<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalShowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): static
    {
        return $this->actingAs(Admin::first(), 'admin');
    }

    public function test_tamu_tidak_bisa_membuka(): void
    {
        $this->get('/admin/show')->assertRedirect();
    }

    public function test_admin_melihat_dan_menambah_show(): void
    {
        $this->admin()->get('/admin/show')->assertOk()->assertSee('Magic Show');
        $this->admin()->post('/admin/show')->assertRedirect();
        $this->assertDatabaseHas('event', ['nama_event' => 'Show Baru', 'status' => 'draf']);
    }

    public function test_admin_mengubah_show_dan_jadwal(): void
    {
        $show = Event::where('nama_event', 'Magic Show')->first();
        $sesiLama = $show->jadwalSesi()->where('jam', 'like', '10:00%')->value('id');

        $this->admin()->put("/admin/show/{$show->id}", [
            'nama_event' => 'Magic Show Baru', 'hari' => ['Sab', 'Min'], 'jam' => ['10:00', '16:00'],
            'galeri_lama' => [], 'urutan' => [$show->id], 'aktif' => [], 'aksi' => 'terbit',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $show = $show->fresh();
        $this->assertSame('Magic Show Baru', $show->nama_event);
        $this->assertFalse($show->aktif);
        $this->assertSame(['Sab', 'Min'], $show->hariTayang());
        $this->assertCount(2, $show->jadwalSesi);
        $this->assertDatabaseHas('jadwal_sesi', ['id' => $sesiLama, 'hari' => 'Sab, Min']);
        $this->assertCount(0, $show->galeri);
    }

    public function test_format_hari_dari_seeder_terbaca(): void
    {
        $show = Event::where('nama_event', 'Animal Show')->first();
        $this->assertSame(['Sel', 'Rab', 'Kam', 'Jum', 'Sab'], $show->hariTayang());
    }

    public function test_admin_menghapus_show(): void
    {
        $show = Event::where('nama_event', 'Magic Show')->first();
        $this->admin()->delete("/admin/show/{$show->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('event', ['id' => $show->id]);
    }

    public function test_show_yang_punya_tiket_tidak_bisa_dihapus(): void
    {
        $show = Event::whereHas('tiket')->first();
        $this->admin()->delete("/admin/show/{$show->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('event', ['id' => $show->id]);
    }

    public function test_jam_yang_sudah_dipesan_tidak_bisa_dihapus(): void
    {
        $sesi = \App\Models\DetailPesanan::whereNotNull('jadwal_sesi_id')->first()->jadwalSesi;

        $this->admin()->put("/admin/show/{$sesi->event_id}", [
            'nama_event' => 'Show', 'hari' => ['Sab'], 'jam' => ['08:15'], 'aksi' => 'terbit',
        ])->assertSessionHasErrors('jam');

        $this->assertDatabaseHas('jadwal_sesi', ['id' => $sesi->id, 'hari' => $sesi->hari]);
    }

    public function test_tab_kelola_website_saling_terhubung(): void
    {
        $this->admin()->get('/admin/show')->assertOk()
            ->assertSee(route('admin.beranda.page', 'beranda'), false)
            ->assertSee(route('admin.beranda.page', 'tentang-kami'), false)
            ->assertDontSee('href="#"', false);

        $this->admin()->get(route('admin.beranda.page', 'tentang-kami'))->assertOk()
            ->assertSee(route('admin.show.index'), false)
            ->assertSee(route('tentang'), false);
    }
}
