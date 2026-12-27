<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=ProfilSayaTest
 */
class ProfilSayaTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->user = User::create([
            'nama' => 'Desi', 'email' => 'desi@example.com', 'no_hp' => '0812', 'password' => 'password',
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/profil-saya')->assertRedirect('/login');
        $this->get('/profil-saya/foto')->assertRedirect('/login');
    }

    public function test_halaman_profil_bisa_dibuka_dari_dashboard(): void
    {
        $this->actingAs($this->user);

        $this->followingRedirects()->get('/dashboard')->assertOk()->assertSee(route('profile.index'), false);
        $this->get('/profil-saya')->assertOk()
            ->assertSee('Informasi Pribadi')
            ->assertSee('desi@example.com');
    }

    public function test_data_diri_bisa_diubah(): void
    {
        $this->actingAs($this->user)->put('/profil-saya', [
            'nama' => 'Desi Maulani', 'email' => 'desi@example.com', 'no_hp' => '081234', 'alamat' => 'Purwokerto',
        ])->assertRedirect('/profil-saya')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('user', [
            'id' => $this->user->id, 'nama' => 'Desi Maulani', 'no_hp' => '081234', 'alamat' => 'Purwokerto',
        ]);
    }

    public function test_email_orang_lain_ditolak(): void
    {
        User::create(['nama' => 'Siti', 'email' => 'siti@example.com', 'no_hp' => '0813', 'password' => 'password']);

        $this->actingAs($this->user)
            ->put('/profil-saya', ['nama' => 'Desi', 'email' => 'siti@example.com'])
            ->assertSessionHasErrors(['email' => 'Email ini sudah dipakai akun lain.']);
    }

    public function test_foto_bisa_diganti_dan_ditampilkan(): void
    {
        $this->actingAs($this->user);

        $this->post('/profil-saya/foto', ['foto_profil' => UploadedFile::fake()->create('a.png', 50, 'image/png')]);
        $lama = $this->user->fresh()->foto_profil;
        Storage::disk('public')->assertExists($lama);
        $this->get('/profil-saya')->assertSee(route('profile.photo'), false);
        $this->get('/profil-saya/foto')->assertOk();

        $this->post('/profil-saya/foto', ['foto_profil' => UploadedFile::fake()->create('b.png', 50, 'image/png')]);
        Storage::disk('public')->assertMissing($lama);
    }

    public function test_foto_yang_salah_memunculkan_pesan(): void
    {
        $this->actingAs($this->user)->from('/profil-saya')->followingRedirects()
            ->post('/profil-saya/foto', ['foto_profil' => UploadedFile::fake()->create('a.png', 3000, 'image/png')])
            ->assertSee('Ukuran foto maksimal 2 MB.');

        $this->assertNull($this->user->fresh()->foto_profil);
    }

    public function test_hapus_akun_tidak_menghapus_pesanan(): void
    {
        $id = DB::table('pesanan')->insertGetId([
            'user_id' => $this->user->id, 'kode_booking' => 'AP20261226001', 'tanggal_kunjungan' => '2026-12-30',
            'total_harga' => 35000, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($this->user)->delete('/profil-saya/hapus-akun')->assertRedirect('/');

        $this->assertGuest('web');
        $this->assertDatabaseMissing('user', ['id' => $this->user->id]);
        $this->assertDatabaseHas('pesanan', ['id' => $id, 'user_id' => null]);
    }
}
