<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=ProfilAdminTest
 */
class ProfilAdminTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'nama'     => 'Admin Alas Pitu',
            'email'    => 'admin@alaspitu.com',
            'password' => 'Rahasia123',
            'role'     => 'admin',
        ]);
    }

    private function sebagaiAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    /** Guard session (punya method login) — dipakai untuk memicu event Login. */
    private function guard(string $nama): StatefulGuard
    {
        /** @var StatefulGuard $guard */
        $guard = Auth::guard($nama);

        return $guard;
    }

    private function dataProfil(array $ubah = []): array
    {
        return array_merge([
            'nama'    => 'Riri Admin',
            'jabatan' => 'Kepala Loket',
            'email'   => 'riri@alaspitu.com',
            'no_hp'   => '081234567890',
        ], $ubah);
    }

    /* ======================= Halaman profil ======================= */

    public function test_tamu_tidak_bisa_membuka_profil_admin(): void
    {
        $this->get('/admin/profil')->assertRedirect();
        $this->put('/admin/profil', $this->dataProfil())->assertRedirect();
        $this->assertSame('Admin Alas Pitu', $this->admin->fresh()->nama);
    }

    public function test_admin_melihat_profil_dan_jumlah_pesanan_diverifikasi(): void
    {
        $user = User::create(['nama' => 'Andika', 'email' => 'andika@gmail.com', 'no_hp' => '0812', 'password' => 'password']);

        foreach (['diterima', 'diterima', 'ditolak'] as $i => $status) {
            $pesanan = Pesanan::create([
                'user_id' => $user->id, 'kode_booking' => 'AP2026120900' . $i, 'tanggal_kunjungan' => '2026-12-20',
                'biaya_layanan' => 0, 'total_harga' => 25000, 'status' => 'terkonfirmasi',
            ]);
            Pembayaran::create([
                'pesanan_id' => $pesanan->id, 'admin_id' => $this->admin->id, 'metode' => 'qris',
                'jumlah' => 25000, 'status' => $status,
            ]);
        }

        $this->sebagaiAdmin()->get('/admin/profil')
            ->assertOk()
            ->assertSee('Profil Admin')
            ->assertSee('Admin Alas Pitu')
            ->assertSee('admin@alaspitu.com')
            ->assertSee('Administrator')   // jabatan bawaan kalau masih kosong
            ->assertSee('Belum tercatat')  // belum pernah login lewat form
            ->assertViewHas('pesananDiverifikasi', 2);
    }

    public function test_foto_profil_di_topbar_mengarah_ke_halaman_profil(): void
    {
        $this->sebagaiAdmin()->get('/admin/tiket')
            ->assertOk()
            ->assertSee(route('admin.profil.edit'), false)
            ->assertDontSee('Notifikasi');
    }

    /* ======================= Informasi pribadi ======================= */

    public function test_admin_bisa_mengubah_informasi_pribadi(): void
    {
        $this->sebagaiAdmin()->put('/admin/profil', $this->dataProfil())
            ->assertRedirect('/admin/profil')
            ->assertSessionHas('success');

        $admin = $this->admin->fresh();
        $this->assertSame('Riri Admin', $admin->nama);
        $this->assertSame('Kepala Loket', $admin->jabatan);
        $this->assertSame('riri@alaspitu.com', $admin->email);
        $this->assertSame('081234567890', $admin->no_hp);
    }

    public function test_informasi_pribadi_divalidasi(): void
    {
        Admin::create(['nama' => 'Admin Lain', 'email' => 'lain@alaspitu.com', 'password' => 'password']);

        $this->sebagaiAdmin()->from('/admin/profil')
            ->put('/admin/profil', $this->dataProfil(['nama' => '', 'email' => 'lain@alaspitu.com', 'no_hp' => '08abc']))
            ->assertRedirect('/admin/profil')
            ->assertSessionHasErrorsIn('profil', ['nama', 'email', 'no_hp']);

        $this->assertSame('Admin Alas Pitu', $this->admin->fresh()->nama);
    }

    public function test_email_sendiri_boleh_dipakai_lagi(): void
    {
        $this->sebagaiAdmin()
            ->put('/admin/profil', $this->dataProfil(['email' => 'admin@alaspitu.com']))
            ->assertSessionHasNoErrors();
    }

    /* ======================= Ubah kata sandi ======================= */

    public function test_admin_bisa_mengubah_kata_sandi(): void
    {
        $this->sebagaiAdmin()->put('/admin/profil/kata-sandi', [
            'kata_sandi_lama'         => 'Rahasia123',
            'kata_sandi'              => 'SandiBaru#1',
            'kata_sandi_confirmation' => 'SandiBaru#1',
        ])->assertRedirect('/admin/profil')->assertSessionHas('success');

        $this->assertTrue(Hash::check('SandiBaru#1', $this->admin->fresh()->password));
    }

    public function test_kata_sandi_lama_harus_benar(): void
    {
        $this->sebagaiAdmin()->from('/admin/profil')->put('/admin/profil/kata-sandi', [
            'kata_sandi_lama'         => 'salah',
            'kata_sandi'              => 'SandiBaru#1',
            'kata_sandi_confirmation' => 'SandiBaru#1',
        ])->assertSessionHasErrorsIn('sandi', ['kata_sandi_lama']);

        $this->assertTrue(Hash::check('Rahasia123', $this->admin->fresh()->password));
    }

    public function test_kata_sandi_baru_harus_memenuhi_syarat(): void
    {
        $kasus = [
            'pendek'            => ['Ab1', 'Ab1'],
            'tanpa huruf besar' => ['sandibaru1', 'sandibaru1'],
            'tanpa angka'       => ['SandiBaru', 'SandiBaru'],
            'konfirmasi beda'   => ['SandiBaru1', 'SandiBaru2'],
            'sama dengan lama'  => ['Rahasia123', 'Rahasia123'],
        ];

        foreach ($kasus as $nama => [$baru, $konfirmasi]) {
            $this->sebagaiAdmin()->from('/admin/profil')->put('/admin/profil/kata-sandi', [
                'kata_sandi_lama'         => 'Rahasia123',
                'kata_sandi'              => $baru,
                'kata_sandi_confirmation' => $konfirmasi,
            ])->assertSessionHasErrorsIn('sandi', ['kata_sandi'], "Kasus: {$nama}");
        }

        $this->assertTrue(Hash::check('Rahasia123', $this->admin->fresh()->password));
    }

    /* ======================= Foto profil ======================= */

    public function test_admin_bisa_mengganti_foto_profil(): void
    {
        Storage::fake('public');

        $this->sebagaiAdmin()->post('/admin/profil/foto', [
            'foto' => UploadedFile::fake()->create('foto-lama.jpg', 120, 'image/jpeg'),
        ])->assertRedirect('/admin/profil');
        $fotoLama = $this->admin->fresh()->foto;
        Storage::disk('public')->assertExists($fotoLama);

        $this->sebagaiAdmin()->post('/admin/profil/foto', [
            'foto' => UploadedFile::fake()->create('foto-baru.png', 120, 'image/png'),
        ]);
        $fotoBaru = $this->admin->fresh()->foto;

        Storage::disk('public')->assertExists($fotoBaru);
        Storage::disk('public')->assertMissing($fotoLama);
        $this->sebagaiAdmin()->get('/admin/profil/foto')->assertOk();
    }

    public function test_foto_harus_gambar_maksimal_2_mb(): void
    {
        Storage::fake('public');

        $this->sebagaiAdmin()->post('/admin/profil/foto', [
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrorsIn('foto', ['foto']);

        $this->sebagaiAdmin()->post('/admin/profil/foto', [
            'foto' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ])->assertSessionHasErrorsIn('foto', ['foto']);

        $this->assertNull($this->admin->fresh()->foto);
    }

    public function test_tanpa_foto_halaman_foto_404(): void
    {
        $this->sebagaiAdmin()->get('/admin/profil/foto')->assertNotFound();
    }

    /* ======================= Login terakhir ======================= */

    public function test_login_admin_mencatat_login_terakhir(): void
    {
        $this->travelTo('2026-12-10 08:30:00');

        $this->guard('admin')->login($this->admin);

        $this->assertSame('2026-12-10 08:30:00', $this->admin->fresh()->login_terakhir->format('Y-m-d H:i:s'));

        $this->get('/admin/profil')->assertSee('10 Desember 2026');
    }

    public function test_login_customer_tidak_mengubah_data_admin(): void
    {
        $user = User::create(['nama' => 'Andika', 'email' => 'andika@gmail.com', 'no_hp' => '0812', 'password' => 'password']);

        $this->guard('web')->login($user);

        $this->assertNull($this->admin->fresh()->login_terakhir);
    }
}