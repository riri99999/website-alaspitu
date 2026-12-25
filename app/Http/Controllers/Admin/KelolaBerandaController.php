<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BerandaKonten;
use Illuminate\Http\Request;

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
    ];

    public function index()
    {
        return redirect()->route('admin.beranda.page', 'beranda');
    }

    public function page($page)
    {
        abort_unless(array_key_exists($page, $this->pages), 404);

        $sections = $this->sections[$page] ?? [];
        $selectedSection = array_key_first($sections);

        return $this->renderPage($page, $selectedSection);
    }

    public function edit($page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->sections[$page] ?? []),
            404
        );

        return $this->renderPage($page, $section);
    }

    private function renderPage($page, $selectedSection)
{
    $sections = $this->sections[$page] ?? [];

    foreach ($sections as $key => $label) {
        BerandaKonten::firstOrCreate(
            [
                'section' => $key,
                'page_slug' => $page,
            ],
            [
                'sort_order' => array_search($key, array_keys($sections)),
                'is_visible' => true,
            ]
        );
    }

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

    public function saveDraft(Request $request, $page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->sections[$page] ?? []),
            404
        );

        $validated = $request->validate([
            'content' => ['required', 'array'],
        ]);

        $konten = BerandaKonten::firstOrCreate(
            [
                'section' => $section,
                'page_slug' => $page,
            ]
        );

        $konten->update([
            'draft_content' => $validated['content'],
        ]);

        return redirect()
            ->route('admin.beranda.edit', [$page, $section])
            ->with('success', 'Draft berhasil disimpan.');
    }

    public function publish($page, $section)
    {
        abort_unless(
            array_key_exists($page, $this->pages) &&
            array_key_exists($section, $this->sections[$page] ?? []),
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

    public function toggleVisibility($page, $section)
    {
    abort_unless(
        array_key_exists($page, $this->pages) &&
        array_key_exists($section, $this->sections[$page] ?? []),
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
}
