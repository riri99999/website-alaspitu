<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=BerandaTest
 */
class BerandaTest extends TestCase
{
    use RefreshDatabase;

    /** Semua alamat link (href) di Beranda. */
    private function link(): array
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('/<a\s[^>]*href="([^"]*)"/', $html, $cocok);

        return array_values(array_unique($cocok[1]));
    }

    public function test_beranda_tampil_untuk_tamu(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Lebih Banyak Cerita')
            ->assertSee('Temukan Keseruan di Alas Pitu')
            ->assertSee(route('login'), false);
    }

    public function test_tidak_ada_link_kosong_atau_404(): void
    {
        $html = $this->get('/')->getContent();

        foreach ($this->link() as $link) {
            $this->assertNotContains($link, ['', '#'], 'Masih ada link kosong di Beranda.');

            if (str_starts_with($link, '#')) {
                // Link ke bagian halaman (#event) harus punya tujuannya
                $this->assertStringContainsString('id="' . substr($link, 1) . '"', $html);
            } elseif (str_starts_with($link, url('/'))) {
                $this->get($link)->assertOk();
            }
            // Sisanya link keluar: Instagram, TikTok, Google Maps
        }
    }

    public function test_semua_gambar_di_beranda_ada(): void
    {
        preg_match_all('#images/[^"]+#', $this->get('/')->getContent(), $gambar);
        $this->assertNotEmpty($gambar[0]);

        foreach (array_unique($gambar[0]) as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_setelah_login_tombol_akun_ke_profil_saya(): void
    {
        $user = User::create([
            'nama' => 'Desi', 'email' => 'desi@example.com', 'no_hp' => '0812', 'password' => 'password',
        ]);
        $this->actingAs($user);

        $this->get('/')->assertOk()
            ->assertSee('Desi')
            ->assertSee(route('profile.index'), false)
            ->assertSee('images/avatar-user.jpg', false)
            ->assertDontSee(route('login'), false);

        $user->update(['foto_profil' => 'foto-profil/desi.jpg']);
        $this->get('/')->assertSee(route('profile.photo'), false);
    }
}
