<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Tiket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=TiketTest
 * Isian mengikuti desain terbaru: nama, harga, deskripsi, status.
 */
class TiketTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'nama'     => 'Admin Alas Pitu',
            'email'    => 'admin@alaspitu.com',
            'password' => 'password',
            'role'     => 'admin',
        ]);
    }

    private function loginAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    /** Buat tiket langsung di database (untuk test lihat/edit/hapus). */
    private function buatTiket(array $ubah = []): Tiket
    {
        return Tiket::create(array_merge([
            'admin_id'   => $this->admin->id,
            'nama_tiket' => 'Tiket ATV',
            'kategori'   => 'Wahana',
            'harga'      => 25000,
            'status'     => Tiket::STATUS_AKTIF,
        ], $ubah));
    }

    /** Data yang dikirim form. */
    private function dataForm(array $ubah = []): array
    {
        return array_merge([
            'nama_tiket' => 'Tiket Masuk',
            'harga'      => '25.000',
            'deskripsi'  => 'Tiket masuk area wisata',
            'status'     => '1',
        ], $ubah);
    }

    public function test_tamu_tidak_bisa_membuka_kelola_tiket(): void
    {
        $this->get('/admin/tiket')->assertRedirect();
    }

    public function test_admin_bisa_melihat_daftar_tiket(): void
    {
        $this->buatTiket();

        $this->loginAdmin()
            ->get('/admin/tiket')
            ->assertOk()
            ->assertSee('Kelola Tiket')
            ->assertSee('Tiket ATV')
            ->assertDontSee('Kuota')
            ->assertDontSee('Kategori')
            ->assertSee('Rp 25.000');
    }

    public function test_admin_bisa_menambah_tiket(): void
    {
        $this->loginAdmin()
            ->post('/admin/tiket', $this->dataForm())
            ->assertRedirect('/admin/tiket')
            ->assertSessionHas('success', 'Tiket berhasil ditambahkan');

        $tiket = Tiket::first();
        $this->assertSame('Tiket Masuk', $tiket->nama_tiket);
        $this->assertSame('Masuk', $tiket->kategori);
        $this->assertSame(25000, $tiket->harga);
        $this->assertSame(Tiket::STATUS_AKTIF, $tiket->status);
        $this->assertSame($this->admin->id, $tiket->admin_id);
        $this->assertDatabaseHas('tiket', ['id' => $tiket->id, 'kuota' => null]);
    }

    public function test_status_tidak_dicentang_berarti_nonaktif(): void
    {
        $data = $this->dataForm();
        unset($data['status']);

        $this->loginAdmin()->post('/admin/tiket', $data);

        $this->assertSame(Tiket::STATUS_NONAKTIF, Tiket::first()->status);
    }

    public function test_field_wajib_divalidasi(): void
    {
        $this->loginAdmin()
            ->from('/admin/tiket')
            ->post('/admin/tiket', ['nama_tiket' => '', 'harga' => ''])
            ->assertRedirect('/admin/tiket')
            ->assertSessionHasErrors(['nama_tiket', 'harga']);

        $this->assertDatabaseCount('tiket', 0);
    }

    public function test_admin_bisa_mengedit_tiket(): void
    {
        $tiket = $this->buatTiket(['nama_tiket' => 'Tiket Lama']);

        $this->loginAdmin()
            ->get("/admin/tiket/{$tiket->id}/edit")
            ->assertOk()
            ->assertSee('Edit Tiket')
            ->assertSee('Tiket Lama');

        $this->loginAdmin()
            ->put("/admin/tiket/{$tiket->id}", $this->dataForm(['nama_tiket' => 'Tiket Baru', 'status' => '0']))
            ->assertRedirect('/admin/tiket')
            ->assertSessionHas('success', 'Tiket berhasil diperbarui');

        $tiket->refresh();
        $this->assertSame('Tiket Baru', $tiket->nama_tiket);
        $this->assertSame(Tiket::STATUS_NONAKTIF, $tiket->status);
    }

    public function test_edit_tidak_mengubah_data_lama_yang_tidak_ada_di_form(): void
    {
        $eventId = DB::table('event')->insertGetId([
            'admin_id' => $this->admin->id, 'nama_event' => 'Kowboy Show', 'deskripsi' => 'Pertunjukan koboi',
        ]);
        $tiket = $this->buatTiket(['kategori' => 'Show', 'event_id' => $eventId, 'kuota' => 50]);

        $this->loginAdmin()->put("/admin/tiket/{$tiket->id}", $this->dataForm());

        $this->assertDatabaseHas('tiket', [
            'id' => $tiket->id, 'nama_tiket' => 'Tiket Masuk', 'kategori' => 'Show', 'event_id' => $eventId, 'kuota' => 50,
        ]);
    }

    public function test_kartu_statistik_hanya_menghitung_pesanan_terkonfirmasi(): void
    {
        $tiket = $this->buatTiket(['harga' => 35000]);
        $this->buatTiket(['status' => Tiket::STATUS_NONAKTIF]);
        $this->buatPesanan($tiket);

        $this->loginAdmin()->get('/admin/tiket')
            ->assertSeeInOrder(['Total Tiket Terjual', '0', 'Tiket Aktif', '1', 'Total Pendapatan', 'Rp 0']);

        DB::table('pesanan')->update(['status' => 'terkonfirmasi']);

        $this->loginAdmin()->get('/admin/tiket')
            ->assertSeeInOrder(['Total Tiket Terjual', '1', 'Tiket Aktif', '1', 'Total Pendapatan', 'Rp 35.000']);
    }

    public function test_seeder_tiket_membuat_reguler_dan_premium(): void
    {
        $lama = $this->buatTiket();

        $this->seed(\Database\Seeders\TiketSeeder::class);

        $this->assertSame(Tiket::STATUS_NONAKTIF, $lama->fresh()->status);
        $this->assertSame(['Tiket Reguler', 'Tiket Premium'], Tiket::aktif()->orderBy('id')->pluck('nama_tiket')->all());
    }

    public function test_admin_bisa_menghapus_tiket(): void
    {
        $tiket = $this->buatTiket(['nama_tiket' => 'Tiket Hapus']);

        $this->loginAdmin()
            ->delete("/admin/tiket/{$tiket->id}")
            ->assertRedirect('/admin/tiket')
            ->assertSessionHas('success', 'Tiket berhasil dihapus');

        $this->assertDatabaseMissing('tiket', ['id' => $tiket->id]);
    }

    public function test_tiket_yang_sudah_dipesan_tidak_bisa_dihapus(): void
    {
        $tiket = $this->buatTiket(['nama_tiket' => 'Tiket Masuk', 'kategori' => 'Masuk']);
        $this->buatPesanan($tiket);

        $this->loginAdmin()
            ->delete("/admin/tiket/{$tiket->id}")
            ->assertRedirect('/admin/tiket')
            ->assertSessionHas('error', 'Tiket sudah dipakai di pesanan. Ubah statusnya jadi Nonaktif saja.');

        $this->assertDatabaseHas('tiket', ['id' => $tiket->id]);
    }

    /** Buat 1 pesanan berisi tiket ini, seperti hasil submit /pesan. */
    private function buatPesanan(Tiket $tiket): void
    {
        $userId = DB::table('user')->insertGetId([
            'nama'       => 'Pengunjung',
            'email'      => 'pengunjung@example.com',
            'no_hp'      => '081234567890',
            'password'   => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pesananId = DB::table('pesanan')->insertGetId([
            'user_id'           => $userId,
            'kode_booking'      => 'AP20260101001',
            'tanggal_kunjungan' => now()->toDateString(),
            'total_harga'       => 30000,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        DB::table('detail_pesanan')->insert([
            'pesanan_id'   => $pesananId,
            'tiket_id'     => $tiket->id,
            'jumlah'       => 1,
            'harga_satuan' => $tiket->harga,
            'subtotal'     => $tiket->harga,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    public function test_daftar_tiket_dipaginasi_lima_per_halaman(): void
    {
        foreach (range(1, 6) as $i) {
            $this->buatTiket(['nama_tiket' => "Tiket {$i}"]);
        }

        $this->loginAdmin()
            ->get('/admin/tiket')
            ->assertSee('Menampilkan 1–5 dari 6 data');
    }
}
