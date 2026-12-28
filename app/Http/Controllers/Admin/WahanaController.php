<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wahana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WahanaController extends Controller
{
    // READ: daftar wahana + form edit wahana yang dipilih
    public function index(Request $request): View
    {
        $daftar = Wahana::orderBy('urutan')->orderBy('id')->get();
        $wahana = $request->filled('id') ? Wahana::findOrFail($request->query('id')) : $daftar->first();

        return view('admin.wahana.index', compact('daftar', 'wahana'));
    }

    // CREATE: wahana baru kosong (draf), lalu langsung diisi lewat form edit
    public function store(): RedirectResponse
    {
        $wahana = Wahana::create([
            'admin_id' => Auth::guard('admin')->id(),
            'nama'     => 'Wahana Baru',
            'status'   => 'draf',
            'urutan'   => Wahana::max('urutan') + 1,
        ]);

        return redirect()->route('admin.wahana.index', ['id' => $wahana->id])
            ->with('success', 'Wahana baru ditambahkan');
    }

    // UPDATE
    public function update(Request $request, Wahana $wahana): RedirectResponse
    {
        $data = $request->validate([
            'nama'              => 'required|string|max:100',
            'kategori'          => ['nullable', Rule::in(Wahana::KATEGORI)],
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi'         => 'nullable|string|max:2000',
            'jam_operasional'   => 'nullable|string|max:50',
            'sampul'            => 'nullable|image|max:2048',
            'galeri.*'          => 'image|max:2048',
        ], [
            'nama.required'     => 'Nama wahana wajib diisi.',
            'kategori.in'       => 'Kategori tidak dikenal.',
            'sampul.image'      => 'Foto sampul harus berupa gambar.',
            'sampul.max'        => 'Ukuran foto sampul maksimal 2 MB.',
            'sampul.uploaded'   => 'Foto sampul gagal diunggah, ukurannya terlalu besar.',
            'galeri.*.image'    => 'Foto galeri harus berupa gambar.',
            'galeri.*.max'      => 'Ukuran foto galeri maksimal 2 MB.',
            'galeri.*.uploaded' => 'Foto galeri gagal diunggah, ukurannya terlalu besar.',
        ]);

        $fotoLama = $this->semuaFoto($wahana);

        $isi = collect($data)->except(['sampul', 'galeri'])->all();
        $isi['buka'] = $request->boolean('buka');
        $isi['unggulan'] = $request->boolean('unggulan');
        $isi['status'] = $request->input('aksi') === 'terbit' ? 'terbit' : 'draf';

        if ($request->boolean('hapus_sampul')) {
            $isi['gambar'] = null;
        }
        if ($request->hasFile('sampul')) {
            $isi['gambar'] = $request->file('sampul')->store('wahana', 'public');
        }

        // Galeri: foto lama yang tidak dibuang di form, ditambah yang baru
        $isi['galeri'] = array_values(array_intersect($wahana->galeri ?? [], (array) $request->input('galeri_lama', [])));
        foreach ($request->file('galeri', []) as $file) {
            $isi['galeri'][] = $file->store('wahana/galeri', 'public');
        }

        DB::transaction(function () use ($request, $wahana, $isi) {
            $wahana->update($isi);

            // Urutan dan saklar dari daftar wahana di kiri
            $aktif = (array) $request->input('aktif', []);
            foreach (array_values((array) $request->input('urutan', [])) as $posisi => $id) {
                Wahana::whereKey($id)->update(['urutan' => $posisi + 1, 'aktif' => in_array($id, $aktif)]);
            }
        });

        $this->hapusFile(array_diff($fotoLama, $this->semuaFoto($wahana)));

        return redirect()->route('admin.wahana.index', ['id' => $wahana->id])
            ->with('success', $wahana->status === 'terbit' ? 'Wahana berhasil diterbitkan' : 'Draf berhasil disimpan');
    }

    // DELETE
    public function destroy(Wahana $wahana): RedirectResponse
    {
        $wahana->delete();
        $this->hapusFile($this->semuaFoto($wahana));

        return redirect()->route('admin.wahana.index')->with('success', 'Wahana berhasil dihapus');
    }

    private function semuaFoto(Wahana $wahana): array
    {
        return array_filter([$wahana->gambar, ...($wahana->galeri ?? [])]);
    }

    /** Hanya foto unggahan. Foto bawaan project (images/...) tidak boleh ikut terhapus. */
    private function hapusFile(array $foto): void
    {
        Storage::disk('public')->delete(array_values(
            array_filter($foto, fn ($path) => str_starts_with($path, 'wahana/'))
        ));
    }
}
