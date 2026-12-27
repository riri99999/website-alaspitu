<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShowController extends Controller
{
    // READ: daftar show + form edit show yang dipilih
    public function index(Request $request): View
    {
        $shows = Event::orderBy('urutan')->orderBy('id')->get();
        $show = $request->filled('id')
            ? Event::with(['jadwalSesi', 'galeri'])->findOrFail($request->query('id'))
            : $shows->first()?->load(['jadwalSesi', 'galeri']);

        return view('admin.show.index', compact('shows', 'show'));
    }

    // CREATE: show baru kosong, lalu langsung diisi lewat form edit
    public function store(): RedirectResponse
    {
        $show = Event::create([
            'admin_id'   => Auth::guard('admin')->id(),
            'nama_event' => 'Show Baru',
            'label'      => 'Show',
            'deskripsi'  => '',
            'status'     => 'draf',
            'urutan'     => Event::max('urutan') + 1,
        ]);

        return redirect()->route('admin.show.index', ['id' => $show->id])
            ->with('success', 'Show baru ditambahkan');
    }

    // UPDATE
    public function update(Request $request, Event $show): RedirectResponse
    {
        $data = $request->validate([
            'nama_event'        => 'required|string|max:100',
            'label'             => 'nullable|string|max:50',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi'         => 'nullable|string|max:2000',
            'hari'              => 'required_with:jam|array',
            'hari.*'            => 'in:' . implode(',', Event::HARI),
            'jam'               => 'required_with:hari|array',
            'jam.*'             => 'date_format:H:i|distinct',
            'durasi'            => 'nullable|string|max:50',
            'lokasi'            => 'nullable|string|max:100',
            'catatan'           => 'nullable|string|max:255',
            'sampul'            => 'nullable|image|max:2048',
            'galeri.*'          => 'image|max:2048',
        ], [
            'nama_event.required' => 'Nama show wajib diisi.',
            'hari.required_with'  => 'Pilih minimal satu hari tayang.',
            'jam.required_with'   => 'Isi minimal satu jam tayang.',
            'jam.*.distinct'      => 'Jam tayang tidak boleh sama.',
        ]);

        // Jam yang sudah dipesan pengunjung jangan dihapus, nanti jadwal di pesanannya hilang
        $jamDipesan = $show->jadwalSesi()
            ->whereIn('id', DetailPesanan::whereNotNull('jadwal_sesi_id')->select('jadwal_sesi_id'))
            ->pluck('jam')
            ->map(fn ($jam) => substr($jam, 0, 5))
            ->diff($data['jam'] ?? []);

        if ($jamDipesan->isNotEmpty()) {
            throw ValidationException::withMessages([
                'jam' => 'Jam ' . $jamDipesan->implode(', ') . ' sudah dipesan pengunjung, jadi tidak bisa dihapus.',
            ]);
        }

        DB::transaction(function () use ($request, $show, $data) {
            $isi = collect($data)->only([
                'nama_event', 'label', 'deskripsi_singkat', 'durasi', 'lokasi', 'catatan',
            ])->all();
            $isi['deskripsi'] = $data['deskripsi'] ?? '';
            $isi['status'] = $request->input('aksi') === 'terbit' ? 'terbit' : 'draf';

            if ($request->boolean('hapus_sampul')) {
                $isi['gambar'] = null;
            }
            if ($request->hasFile('sampul')) {
                $isi['gambar'] = $this->simpan($request->file('sampul'), 'images/event');
            }
            $show->update($isi);

            $this->simpanJadwal($show, $data['hari'] ?? [], $data['jam'] ?? []);

            // Galeri: hapus yang dibuang di form, lalu tambah yang baru
            $show->galeri()->whereNotIn('id', $request->input('galeri_lama', []))->delete();
            foreach ($request->file('galeri', []) as $file) {
                $show->galeri()->create(['foto' => $this->simpan($file, 'images/galeri')]);
            }

            // Urutan dan saklar dari daftar show di kiri
            $aktif = $request->input('aktif', []);
            foreach ($request->input('urutan', []) as $posisi => $id) {
                Event::whereKey($id)->update([
                    'urutan' => $posisi + 1,
                    'aktif'  => in_array($id, $aktif),
                ]);
            }
        });

        return redirect()->route('admin.show.index', ['id' => $show->id])
            ->with('success', $show->status === 'terbit' ? 'Show berhasil diterbitkan' : 'Draf berhasil disimpan');
    }

    // DELETE
    public function destroy(Event $show): RedirectResponse
    {
        if ($show->tiket()->exists()) {
            return redirect()->route('admin.show.index', ['id' => $show->id])
                ->with('error', 'Show masih dipakai tiket. Matikan saklarnya saja.');
        }

        $show->delete(); // jadwal dan galeri ikut terhapus (cascade)

        return redirect()->route('admin.show.index')->with('success', 'Show berhasil dihapus');
    }

    // Jam yang tetap ada tidak dibuat ulang, karena sudah dipakai di detail_pesanan
    private function simpanJadwal(Event $show, array $hari, array $jam): void
    {
        $teksHari = implode(', ', array_intersect(Event::HARI, $hari));
        $lama = $show->jadwalSesi()->get()->toBase()->groupBy(fn ($s) => substr($s->jam, 0, 5));

        foreach ($jam as $j) {
            if ($lama->has($j)) {
                $show->jadwalSesi()->whereKey($lama[$j]->pluck('id'))->update(['hari' => $teksHari]);
            } else {
                $show->jadwalSesi()->create(['hari' => $teksHari, 'jam' => $j]);
            }
        }

        $dibuang = $lama->except($jam)->flatten()->pluck('id');
        $show->jadwalSesi()->whereKey($dibuang)->delete();
    }

    private function simpan(UploadedFile $file, string $folder): string
    {
        $nama = uniqid('show-') . '.' . $file->extension();
        $file->move(public_path($folder), $nama);

        return "{$folder}/{$nama}";
    }
}
