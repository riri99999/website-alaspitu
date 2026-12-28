<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HalamanErrorTest extends TestCase
{
    public function test_alamat_yang_tidak_ada_menampilkan_halaman_404_sendiri(): void
    {
        $this->get('/alamat-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Kamu tersesat di alas')
            ->assertSee('Kembali ke Beranda')
            ->assertSee(url('/tiket'));
    }

    public function test_404_di_halaman_admin_mengarah_ke_dashboard(): void
    {
        $this->get('/admin/alamat-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Kembali ke Dashboard')
            ->assertDontSee('Lihat Tiket');
    }

    #[DataProvider('daftarError')]
    public function test_kode_error_lain_punya_halaman_sendiri(int $kode, string $judul): void
    {
        Route::get('/uji-error', fn () => abort($kode));

        $this->get('/uji-error')->assertStatus($kode)->assertSee((string) $kode)->assertSee($judul);
    }

    public static function daftarError(): array
    {
        return [
            '403' => [403, 'Halaman ini tidak bisa dibuka'],
            '410' => [410, 'Permintaan tidak bisa diproses'],
            '419' => [419, 'Halaman sudah kedaluwarsa'],
            '429' => [429, 'Terlalu banyak percobaan'],
            '500' => [500, 'Ada gangguan di sistem kami'],
            '502' => [502, 'Ada gangguan di sistem kami'],
            '503' => [503, 'Website sedang diperbarui'],
        ];
    }

    public function test_alasan_403_ditampilkan_dengan_aman(): void
    {
        Route::get('/uji-alasan', fn () => abort(403, 'Tiket belum <b>tersedia</b>.'));

        $this->get('/uji-alasan')->assertForbidden()->assertSee('Tiket belum <b>tersedia</b>.');
    }

    public function test_error_500_tidak_membocorkan_detail_dan_tidak_memakai_database(): void
    {
        config(['app.debug' => false]);
        Route::get('/uji-rusak', fn () => throw new \RuntimeException('rahasia-server'));
        DB::enableQueryLog();

        $this->get('/uji-rusak')
            ->assertInternalServerError()
            ->assertSee('Ada gangguan di sistem kami')
            ->assertDontSee('rahasia-server');

        $this->assertSame([], DB::getQueryLog());
    }
}
