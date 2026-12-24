<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TiketRequest;
use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TiketController extends Controller
{
    private const PER_HALAMAN = 5;

    /**
     * GET /admin/tiket
     * Satu halaman: form "Tambah Tiket Baru" (kiri) + "Daftar Tiket" (kanan).
     */
    public function index(): View
    {
        return view('admin.tiket.index', $this->dataHalaman());
    }

    /**
     * GET /admin/tiket/create
     * Desain tidak punya halaman create terpisah: form ada di halaman index.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('admin.tiket.index');
    }

    /**
     * POST /admin/tiket
     * admin_id diisi admin yang sedang login (ERD: Admin mengelola Tiket).
     */
    public function store(TiketRequest $request): RedirectResponse
    {
        Tiket::create($this->ambilData($request) + [
            'admin_id' => Auth::guard('admin')->id(),
        ]);

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil ditambahkan');
    }

    /**
     * GET /admin/tiket/{tiket}
     * Detail tiket sudah terlihat di tabel; arahkan ke mode edit.
     */
    public function show(Tiket $tiket): RedirectResponse
    {
        return redirect()->route('admin.tiket.edit', $tiket);
    }

    /**
     * GET /admin/tiket/{tiket}/edit
     * Pakai halaman yang sama; panel kiri berubah jadi form edit.
     */
    public function edit(Tiket $tiket): View
    {
        return view('admin.tiket.index', $this->dataHalaman($tiket));
    }

    /**
     * PUT/PATCH /admin/tiket/{tiket}
     */
    public function update(TiketRequest $request, Tiket $tiket): RedirectResponse
    {
        $tiket->update($this->ambilData($request));

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil diperbarui');
    }

    /**
     * DELETE /admin/tiket/{tiket}
     */
    public function destroy(Tiket $tiket): RedirectResponse
    {
        $pesanTerpakai = 'Tiket sudah dipakai di pesanan. Ubah statusnya jadi Nonaktif saja.';

        // Tiket yang sudah dipesan lewat /pesan (tabel detail_pesanan) tidak boleh dihapus,
        // supaya riwayat pesanan & laporan penjualan tetap utuh.
        if ($tiket->detailPesanan()->exists()) {
            return redirect()
                ->route('admin.tiket.index')
                ->with('error', $pesanTerpakai);
        }

        try {
            $tiket->delete();
        } catch (QueryException $e) {
            // Cadangan kalau foreign key tetap menolak.
            return redirect()
                ->route('admin.tiket.index')
                ->with('error', $pesanTerpakai);
        }

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil dihapus');
    }

    /* ======================= Helper ======================= */

    /**
     * Data yang dibutuhkan view: daftar tiket, angka kartu statistik, pilihan form, dan tiket yang sedang diedit.
     */
    private function dataHalaman(?Tiket $tiketEdit = null): array
    {
        return [
            'tikets'    => Tiket::latest()->paginate(self::PER_HALAMAN)->withQueryString(),
            'statistik' => [
                'total_tiket' => Tiket::count(),
                'tiket_aktif' => Tiket::aktif()->count(),
                'total_kuota' => (int) Tiket::sum('kuota'),
            ],
            'kategoriList' => Tiket::KATEGORI,
            'events'       => Event::orderBy('nama_event')->pluck('nama_event', 'id'),
            'tiketEdit'    => $tiketEdit,
        ];
    }

    /**
     * Ambil field yang boleh disimpan dari request yang sudah tervalidasi.
     */
    private function ambilData(TiketRequest $request): array
    {
        $valid = $request->validated();

        return [
            'nama_tiket' => $valid['nama_tiket'],
            'kategori'   => $valid['kategori'],
            'event_id'   => $valid['event_id'] ?? null,
            'harga'      => (int) $valid['harga'],
            'kuota'      => (int) $valid['kuota'],
            'deskripsi'  => $valid['deskripsi'] ?? null,
            'status'     => $request->boolean('status') ? Tiket::STATUS_AKTIF : Tiket::STATUS_NONAKTIF,
        ];
    }
}
