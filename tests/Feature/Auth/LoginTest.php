<?php

namespace Tests\Feature\Auth;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=LoginTest
 */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('admin')->insert([
            'nama' => 'Admin Alas Pitu', 'email' => 'admin@alaspitu.com', 'password' => Hash::make('password'),
        ]);
        User::create([
            'nama' => 'Desi', 'email' => 'desi@example.com', 'no_hp' => '0812', 'password' => 'password',
        ]);
    }

    public function test_halaman_login_admin_mengarah_ke_halaman_login(): void
    {
        $this->get('/admin/login')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Selamat Datang');
    }

    public function test_admin_masuk_ke_dashboard_admin_lalu_keluar(): void
    {
        $this->post('/login', ['email' => 'admin@alaspitu.com', 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs(Admin::first(), 'admin');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Admin Alas Pitu');

        $this->post('/admin/logout');
        $this->assertGuest('admin');
    }

    public function test_customer_masuk_ke_dashboard_customer(): void
    {
        $this->post('/login', ['email' => 'desi@example.com', 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->followingRedirects()->get('/dashboard')->assertOk()->assertSee('Desi');
        $this->assertGuest('admin');
    }

    public function test_login_google_tanpa_kunci_kembali_ke_halaman_login(): void
    {
        config(['services.google.client_id' => null]);

        $this->get('/auth/google')
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email']);
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'desi@example.com', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email']);
        $this->assertGuest('web');
    }
}
