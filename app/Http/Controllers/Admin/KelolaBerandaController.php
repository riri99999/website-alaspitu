<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BerandaKonten;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class KelolaBerandaController extends Controller
{
    private array $pages = [
        'beranda' => 'Beranda',
        'tentang-kami' => 'Tentang Kami',
        'wahana' => 'Wahana',
        'jadwal-show' => 'Jadwal Show',
    ];

    private array $sections = [
        'beranda' => [
            'hero' => 'Hero',
            'mengenal-lebih-dekat' => 'Mengenal Lebih Dekat',
            'visi-misi' => 'Visi dan Misi',
            'wahana-unggulan' => 'Wahana Unggulan',
            'kontak-peta' => 'Kontak & Peta',
        ],
        'tentang-kami' => [
            'mengenal-lebih-dekat' => 'Mengenal Lebih Dekat',
            'visi-misi' => 'Visi dan Misi',
            'cerita-mereka' => 'Cerita Mereka',
            'kontak-peta' => 'Kontak & Peta',
        ],
    ];

    public function index()
    {
        return redirect()->route('admin.beranda.page', 'beranda');
    }

    private function getSections($page)
    {
        $sections = $this->sections[$page] ?? [];

        $customSections = BerandaKonten::where('page_slug', $page)
        ->where('is_custom', true)
        ->where('is_deleted', false)
        ->orderBy('sort_order')
        ->get();

        foreach ($customSections as $section) {
            $sections[$section->section] = $section->section_label;
        }

        $deletedSections = BerandaKonten::where('page_slug', $page)
            ->where('is_deleted', true)
            ->pluck('section')
            ->toArray();

        foreach ($deletedSections as $deletedSection) {
            unset($sections[$deletedSection]);
        }

        // Urutkan sesuai urutan yang diatur admin
        $urutan = BerandaKonten::where('page_slug', $page)->pluck('sort_order', 'section');
        uksort($sections, fn ($a, $b) => ($urutan[$a] ?? 999) <=> ($urutan[$b] ?? 999));

        return $sections;
    }

    public function page($page)
    {
        abort_unless(array_key_exists($page, $this->pages), 404);

        $sections = $this->getSections($page);
        $selectedSection = array_key_first($sections);

        return $this->renderPage($page, $selectedSection);
    }

    public function edit($page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->getSections($page)),
            404
        );

        return $this->renderPage($page, $section);
    }

    private function renderPage($page, $selectedSection)
    {
        $defaultSections = $this->sections[$page] ?? [];

        foreach ($defaultSections as $key => $label) {
        BerandaKonten::firstOrCreate(
            [
                'section' => $key,
                'page_slug' => $page,
            ],
            [
                'section_label' => $label,
                'is_custom' => false,
                'sort_order' => array_search($key, array_keys($defaultSections)),
                'is_visible' => true,
                'is_deleted' => false,
            ]
        );
    }

        $sections = $this->getSections($page);

        $kontens = BerandaKonten::where('page_slug', $page)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section');

        $selectedKonten = $selectedSection
            ? $kontens->get($selectedSection)
            : null;

        return view('admin.kelola-beranda.index', [
            'pages' => $this->pages,
            'activePage' => $page,
            'sections' => $sections,
            'kontens' => $kontens,
            'selectedSection' => $selectedSection,
            'selectedKonten' => $selectedKonten,
            'selectedLabel' => $sections[$selectedSection] ?? 'Bagian Halaman',
        ]);
    }


    public function storeSection(Request $request, $page)
    {
        abort_unless(array_key_exists($page, $this->pages), 404);

        $validated = $request->validate([
            'section_label' => ['required', 'string', 'max:100'],
            'section_type' => [
                'required',
                'string',
                'in:hero,about,gallery,wahana,faq,cta,content'
            ],
        ], [
            'section_label.required' => 'Nama bagian wajib diisi.',
            'section_label.max' => 'Nama bagian maksimal 100 karakter.',
            'section_type.required' => 'Pilih jenis bagian terlebih dahulu.',
            'section_type.in' => 'Jenis bagian tidak dikenal.',
        ]);

        $slug = Str::slug($validated['section_label']);

        if (!$slug) {
            return back()->withInput()->withErrors([
                'section_label' => 'Nama bagian tidak valid.',
            ]);
        }

        $existingSections = $this->getSections($page);

        if (array_key_exists($slug, $existingSections)) {
            return back()->withInput()->withErrors([
                'section_label' => 'Nama bagian tersebut sudah digunakan.',
            ]);
        }

        $lastOrder = BerandaKonten::where('page_slug', $page)
            ->max('sort_order') ?? -1;

        // Bagian bawaan (misal Hero) yang pernah dihapus: munculkan lagi beserta isinya
        if (isset($this->sections[$page][$slug])) {
            BerandaKonten::where('page_slug', $page)->where('section', $slug)->update([
                'is_deleted' => false,
                'is_visible' => true,
                'sort_order' => $lastOrder + 1,
            ]);

            return redirect()
                ->route('admin.beranda.edit', [$page, $slug])
                ->with('success', 'Bagian berhasil ditampilkan lagi.');
        }

        // Nama yang pernah dihapus boleh dipakai lagi: datanya ditimpa jadi bagian baru yang kosong
        BerandaKonten::updateOrCreate(
            ['page_slug' => $page, 'section' => $slug],
            [
                'section_label' => $validated['section_label'],
                'section_type' => $validated['section_type'],
                'is_custom' => true,
                'is_deleted' => false,
                'is_visible' => true,
                'draft_content' => null,
                'published_content' => null,
                'published_at' => null,
                'sort_order' => $lastOrder + 1,
            ]
        );

        return redirect()
            ->route('admin.beranda.edit', [$page, $slug])
            ->with('success', 'Bagian baru berhasil ditambahkan.');
    }



public function saveDraft(Request $request, $page, $section)
{
    abort_unless(
        array_key_exists($page, $this->pages) &&
        array_key_exists($section, $this->getSections($page)),
        404
    );

    // Validasi data teks dan gambar.
    $validated = $request->validate([
        'content' => ['nullable', 'array'],

        'hero_image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],

        'section_image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],

        'gallery_images' => ['nullable', 'array'],
        'gallery_images.*' => [
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ], [
        '*.image' => 'File harus berupa gambar.',
        '*.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
        '*.max' => 'Ukuran gambar maksimal 5 MB.',
        '*.uploaded' => 'Gambar gagal diunggah, ukurannya terlalu besar.',
        'gallery_images.*.image' => 'File galeri harus berupa gambar.',
        'gallery_images.*.mimes' => 'Foto galeri harus berformat JPG, PNG, atau WEBP.',
        'gallery_images.*.max' => 'Ukuran foto galeri maksimal 5 MB.',
    ]);

    $konten = BerandaKonten::where('section', $section)
        ->where('page_slug', $page)
        ->firstOrFail();

    // Ambil data draft sebelumnya.
    // Jika belum ada draft, gunakan konten yang sudah diterbitkan.
    $content = array_merge(
        $konten->published_content ?? [],
        $konten->draft_content ?? [],
        $validated['content'] ?? []
    );

    // Upload gambar Hero bawaan.
    if ($request->hasFile('hero_image')) {
        $content['hero_image'] = $request->file('hero_image')
            ->store("beranda-sections/{$page}/{$section}", 'public');
    }

    // Upload gambar untuk template custom dan bagian lainnya.
    if ($request->hasFile('section_image')) {
        $content['image'] = $request->file('section_image')
            ->store("beranda-sections/{$page}/{$section}", 'public');
    }


    // Upload beberapa gambar Galeri.
    if ($request->hasFile('gallery_images')) {
        $galleryPaths = $content['gallery_images'] ?? [];

        foreach ($request->file('gallery_images') as $image) {
            $galleryPaths[] = $image->store(
                "beranda-sections/{$page}/{$section}/gallery",
                'public'
            );
        }

        $content['gallery_images'] = $galleryPaths;
    }

    // Simpan seluruh konten sebagai draft.
    $konten->update([
        'draft_content' => $content,
    ]);

    // Tombol "Terbitkan": yang baru diketik disimpan dulu, lalu langsung diterbitkan
    if ($request->input('aksi') === 'terbit') {
        return $this->publish($page, $section);
    }

    return redirect()
        ->route('admin.beranda.edit', [$page, $section])
        ->with('success', 'Draft berhasil disimpan.');
    }

    /** Simpan urutan bagian setelah diseret. */
    public function reorder(Request $request, $page)
    {
        abort_unless(array_key_exists($page, $this->pages), 404);

        $validated = $request->validate([
            'urutan' => ['required', 'array'],
            'urutan.*' => ['string', 'distinct'],
        ]);

        // Hanya bagian yang memang ada di halaman ini; yang tidak dikirim ditaruh di belakang
        $ada = array_keys($this->getSections($page));
        $urutan = array_values(array_intersect($validated['urutan'], $ada));
        $urutan = array_merge($urutan, array_diff($ada, $urutan));

        foreach ($urutan as $posisi => $section) {
            BerandaKonten::where('page_slug', $page)
                ->where('section', $section)
                ->update(['sort_order' => $posisi]);
        }

        return response()->json(['pesan' => 'Urutan bagian tersimpan.']);
    }


    public function publish($page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->getSections($page)),
            404
        );

        $konten = BerandaKonten::where('section', $section)
            ->where('page_slug', $page)
            ->firstOrFail();

        if (!$konten->draft_content) {
            return back()->with(
                'error',
                'Belum ada draft yang dapat dipublikasikan.'
            );
        }

        $konten->update([
            'published_content' => $konten->draft_content,
            'published_at' => now(),
        ]);

        return redirect()
            ->route('admin.beranda.edit', [$page, $section])
            ->with('success', 'Konten berhasil diterbitkan.');
    }

    public function deleteGalleryImage($page, $section, $image)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->getSections($page)),
            404
        );

        $konten = BerandaKonten::where('section', $section)
            ->where('page_slug', $page)
            ->firstOrFail();

        $content = $konten->draft_content
            ?? $konten->published_content
            ?? [];

        $galleryImages = $content['gallery_images'] ?? [];

        // Cari foto berdasarkan nama file.
        $matchedImage = collect($galleryImages)->first(
            fn ($path) => basename($path) === $image
        );

        abort_unless($matchedImage, 404);

        // Hapus foto dari daftar draft.
        $content['gallery_images'] = array_values(
            array_filter(
                $galleryImages,
                fn ($path) => $path !== $matchedImage
            )
        );

        $konten->update([
            'draft_content' => $content,
        ]);

        return redirect()
            ->route('admin.beranda.edit', [$page, $section])
            ->with('success', 'Foto galeri berhasil dihapus dari draft.');
    }
    public function toggleVisibility($page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->getSections($page)),
            404
        );

        $konten = BerandaKonten::where('section', $section)
            ->where('page_slug', $page)
            ->firstOrFail();

        $konten->update([
            'is_visible' => !$konten->is_visible,
        ]);

        return redirect()
            ->route('admin.beranda.edit', [$page, $section])
            ->with('success', 'Status tampilan bagian berhasil diperbarui.');
    }

    public function deleteSection($page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->getSections($page)),
            404
        );

        $konten = BerandaKonten::where('section', $section)
            ->where('page_slug', $page)
            ->firstOrFail();

        $konten->update([
            'is_deleted' => true,
            'is_visible' => false,
        ]);

        $remainingSections = $this->getSections($page);
        $nextSection = array_key_first($remainingSections);

        if ($nextSection) {
            return redirect()
                ->route('admin.beranda.edit', [$page, $nextSection])
                ->with('success', 'Bagian berhasil dihapus.');
        }

        return redirect()
            ->route('admin.beranda.page', $page)
            ->with('success', 'Bagian berhasil dihapus.');
    }
}
