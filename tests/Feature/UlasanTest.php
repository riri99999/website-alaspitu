<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Rating dari pengunjung dan tombol WhatsApp admin.
 * Jalankan: php artisan test --filter=UlasanTest
 */
class UlasanTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $nama): User
    {
        return User::create(['nama' => $nama, 'email' => strtolower($nama) . '@example.com', 'no_hp' => '0812', 'password' => 'password']);
    }

    public function test_tamu_bisa_membaca_tapi_harus_login_untuk_menulis(): void
    {
        $this->user('Desi');
        $this->get('/ulasan')->assertOk()->assertSee('Belum ada ulasan')->assertDontSee('Kirim Ulasan');
        $this->post('/ulasan', ['rating' => 5])->assertRedirect(route('login'));
        $this->assertSame(0, Ulasan::count());

        $this->get('/ulasan/tulis')->assertRedirect(route('login'));
        $this->post('/login', ['email' => 'desi@example.com', 'password' => 'password'])->assertRedirect(route('ulasan.tulis'));
        $this->get('/ulasan/tulis')->assertRedirect(route('ulasan') . '#tulis');
        $this->get('/ulasan')->assertSee('Kirim Ulasan');
    }

    public function test_satu_akun_satu_ulasan_dan_rata_rata_dihitung(): void
    {
        $this->actingAs($this->user('Desi'))->post('/ulasan', ['rating' => 5, 'komentar' => 'Seru <b>sekali</b>'])->assertSessionHas('success');
        $this->actingAs($this->user('Budi'))->post('/ulasan', ['rating' => 2]);
        $this->get('/ulasan')->assertSee('3,5')->assertSee('dari 2 ulasan')->assertSee('Seru <b>sekali</b>')->assertDontSee('<b>sekali</b>', false);

        $this->post('/ulasan', ['rating' => 4, 'komentar' => 'Ternyata bagus']);
        $this->assertSame(2, Ulasan::count());
        $this->get('/ulasan')->assertSee('4,5')->assertSee('Ubah ulasanmu');
    }

    public function test_rating_harus_1_sampai_5(): void
    {
        $this->actingAs($this->user('Desi'));
        foreach ([null, 0, 6, 'abc', 4.5] as $salah) {
            $this->post('/ulasan', ['rating' => $salah])->assertSessionHasErrors(['rating' => 'Pilih rating 1 sampai 5 bintang.']);
        }
        $this->post('/ulasan', ['rating' => 5, 'komentar' => str_repeat('a', 501)])->assertSessionHasErrors('komentar');
        $this->assertSame(0, Ulasan::count());
    }

    public function test_admin_bisa_menyembunyikan_dan_pengunjung_tidak_bisa_membatalkannya(): void
    {
        $desi = $this->user('Desi');
        $this->actingAs($desi)->post('/ulasan', ['rating' => 1, 'komentar' => 'Kata kasar']);
        $ulasan = Ulasan::first();
        $this->patch("/admin/ulasan/{$ulasan->id}")->assertRedirect(); // pengunjung bukan admin
        $this->assertTrue($ulasan->fresh()->tampil);

        $admin = Admin::create(['nama' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password']);
        $this->actingAs($admin, 'admin')->get('/admin/ulasan')->assertOk()->assertSee('Kata kasar')->assertSee('Rata-rata 1,0');
        $this->get('/admin/kelola-beranda/halaman/ulasan')->assertRedirect(route('admin.ulasan.index'));
        $this->patch("/admin/ulasan/{$ulasan->id}")->assertSessionHas('success', 'Ulasan disembunyikan');

        $this->app['auth']->guard('web')->login($desi);
        $this->post('/ulasan', ['rating' => 1, 'komentar' => 'Kata kasar lagi']);
        $this->assertFalse($ulasan->fresh()->tampil);
        $this->get('/ulasan')->assertSee('Belum ada ulasan')->assertSee('disembunyikan admin');
    }

    public function test_ulasan_ikut_terhapus_bersama_akunnya(): void
    {
        $desi = $this->user('Desi');
        Ulasan::create(['user_id' => $desi->id, 'rating' => 5]);
        $desi->delete();
        $this->assertSame(0, Ulasan::count());
    }

    public function test_whatsapp_admin_ada_di_semua_halaman_dan_nomornya_bisa_diganti(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        $halaman = ['/', '/tentang', '/event', '/event/1', '/wahana', '/wahana/1', '/tiket', '/ulasan', '/pesan', '/riwayat-pemesanan', '/profil-saya'];
        foreach ($halaman as $alamat) {
            $this->get($alamat)->assertOk()->assertSee('class="tombol-wa" href="https://wa.me/6282227727476', false);
        }
        $this->get('/')->assertSee('082227727476');

        $this->actingAs(Admin::first(), 'admin');
        $this->get('/admin/kelola-beranda/halaman/beranda');
        $this->post('/admin/kelola-beranda/halaman/beranda/kontak-peta/draft', ['content' => ['whatsapp' => '+62 811-222-333'], 'aksi' => 'terbit']);
        $this->get('/tiket')->assertSee('https://wa.me/62811222333', false);

        $this->post('/admin/kelola-beranda/halaman/beranda/kontak-peta/draft', ['content' => ['whatsapp' => ''], 'aksi' => 'terbit']);
        $this->get('/')->assertOk()->assertDontSee('wa.me', false);
    }
}
