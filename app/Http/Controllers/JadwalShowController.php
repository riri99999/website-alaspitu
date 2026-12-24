<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class JadwalShowController extends Controller
{
    // Data contoh disimpan di session, belum memakai database
    private function shows(): array
    {
        return session('shows', [
            1 => $this->baru('Animal Show', [
                'singkat' => 'Aksi dan tingkah lucu satwa dalam pertunjukan edukatif yang seru untuk keluarga.',
                'lengkap' => 'Pertunjukan hiburan berisi aksi menarik, seperti pertunjukan dan kisah petualangan di tengah suasana yang seru. Cocok dinikmati bersama keluarga dan teman.',
                'hari' => ['Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                'jam' => ['09:00'],
                'durasi' => '20 - 30 Menit',
                'lokasi' => 'Animal Show',
                'catatan' => 'Datang lebih awal, maksimal 30 menit sebelum show dimulai',
                'sampul' => 'animal-show-photo.jpg',
                'galeri' => ['galeri-1.jpg', 'galeri-2.jpg'],
            ]),
            2 => $this->baru('Magic Show'),
            3 => $this->baru('Mahabharata'),
            4 => $this->baru('Cowboy Fantasy'),
        ]);
    }

    private function baru(string $nama, array $data = []): array
    {
        return array_merge([
            'nama' => $nama, 'label' => 'Show', 'singkat' => '', 'lengkap' => '',
            'hari' => [], 'jam' => [], 'durasi' => '', 'lokasi' => '', 'catatan' => '',
            'sampul' => null, 'galeri' => [], 'aktif' => true, 'status' => 'draf',
        ], $data);
    }

    public function index(Request $request)
    {
        $shows = $this->shows();
        $id = (int) $request->query('id', array_key_first($shows));
        abort_unless(isset($shows[$id]), 404);

        return view('admin.jadwal-show', ['shows' => $shows, 'id' => $id, 'show' => $shows[$id]]);
    }

    public function update(Request $request, int $id)
    {
        $shows = $this->shows();
        abort_unless(isset($shows[$id]), 404);

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'label' => 'nullable|string|max:50',
            'singkat' => 'nullable|string|max:255',
            'lengkap' => 'nullable|string|max:2000',
            'hari' => 'nullable|array',
            'hari.*' => 'in:Sen,Sel,Rab,Kam,Jum,Sab,Min',
            'jam' => 'nullable|array',
            'jam.*' => 'date_format:H:i',
            'durasi' => 'nullable|string|max:50',
            'lokasi' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:255',
            'sampul' => 'nullable|image|max:2048',
            'galeri.*' => 'image|max:2048',
        ]);

        $show = $shows[$id];
        foreach (['nama', 'label', 'singkat', 'lengkap', 'durasi', 'lokasi', 'catatan'] as $f) {
            $show[$f] = $data[$f] ?? '';
        }
        $show['hari'] = $data['hari'] ?? [];
        $show['jam'] = $data['jam'] ?? [];
        $show['status'] = $request->input('aksi') === 'terbit' ? 'terbit' : 'draf';

        if ($request->boolean('hapus_sampul')) {
            $show['sampul'] = null;
        }
        if ($request->hasFile('sampul')) {
            $show['sampul'] = $this->simpan($request->file('sampul'));
        }

        // Hanya nama file yang memang sudah ada di show ini yang dipertahankan
        $show['galeri'] = array_values(array_intersect($show['galeri'], $request->input('galeri_lama', [])));
        foreach ($request->file('galeri', []) as $file) {
            $show['galeri'][] = $this->simpan($file);
        }
        $shows[$id] = $show;

        // Terapkan urutan dan saklar dari daftar show
        $hasil = [];
        $aktif = $request->input('aktif', []);
        foreach ($request->input('urutan', []) as $key) {
            if (isset($shows[$key])) {
                $hasil[$key] = array_merge($shows[$key], ['aktif' => in_array($key, $aktif)]);
            }
        }
        $hasil += $shows;

        $pesan = $show['status'] === 'terbit' ? 'Show diterbitkan.' : 'Draf disimpan.';

        if ($request->input('aksi') === 'tambah') {
            $id = max(array_keys($hasil)) + 1;
            $hasil[$id] = $this->baru('Show Baru');
            $pesan = 'Show baru ditambahkan.';
        }

        session(['shows' => $hasil]);

        return redirect()->route('show.index', ['id' => $id])->with('sukses', $pesan);
    }

    private function simpan(UploadedFile $file): string
    {
        $nama = uniqid('show-') . '.' . $file->extension();
        $file->move(public_path('images'), $nama);

        return $nama;
    }
}