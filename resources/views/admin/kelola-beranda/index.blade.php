
@extends('layouts.admin')

@section('title', 'Kelola Website')
@section('page-heading', 'Kelola Website')
@section('page-subheading', 'Ubah dan atur konten halaman website Alas Pitu')

@section('content')

@php
    $selectedSection = $selectedSection ?? array_key_first($sections ?? []);
    $selectedKonten = $selectedSection ? $kontens->get($selectedSection) : null;
    $selectedLabel = $selectedSection ? ($sections[$selectedSection] ?? 'Bagian Halaman') : null;

    $editorContent = $selectedKonten?->draft_content
        ?? $selectedKonten?->published_content
        ?? [];
@endphp

<div class="cms-container">

    {{-- NAVIGASI HALAMAN --}}
    <div class="cms-navigation">
        <div class="cms-tabs">
            @foreach ($pages as $slug => $label)
                <a href="{{ route('admin.beranda.page', $slug) }}"
                   class="cms-tab {{ $activePage === $slug ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @php
        $previewUrls = [
            'beranda' => url('/'),
            'tentang-kami' => url('/tentang-kami'),
            'wahana' => url('/wahana'),
            'jadwal-show' => url('/jadwal-show'),
        ];
    @endphp

    <a href="{{ $previewUrls[$activePage] ?? url('/') }}"
    target="_blank"
    class="cms-preview">
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
        Lihat Tampilan
    </a>
    </div>

    {{-- WORKSPACE --}}
    <div class="cms-workspace">

        {{-- PANEL KIRI --}}
        <aside class="cms-sidebar">

            <div class="cms-panel-title">
                <h3>Bagian Halaman</h3>
            </div>

            <div class="cms-section-help">
                Seret untuk mengubah urutan. Saklar untuk tampil atau sembunyi.
            </div>


        <div class="cms-section-list">
            @forelse ($sections as $key => $label)
                @php $item = $kontens->get($key); @endphp

                <div class="cms-section-item {{ $selectedSection === $key ? 'active' : '' }}">

                    <a href="{{ route('admin.beranda.edit', [$activePage, $key]) }}"
                    class="cms-section-link">

                        <i class="fa-solid fa-grip-vertical cms-grip"></i>

                        <strong>{{ $label }}</strong>
                    </a>

                    <div class="cms-section-actions">

                        {{-- Toggle tampil/sembunyi --}}
                        <form action="{{ route('admin.beranda.visibility', [$activePage, $key]) }}"
                            method="POST">
                            @csrf

                            <button type="submit"
                                    class="cms-toggle {{ $item?->is_visible ? 'on' : '' }}"
                                    title="{{ $item?->is_visible ? 'Sembunyikan bagian' : 'Tampilkan bagian' }}">
                                <span></span>
                            </button>
                        </form>

                        {{-- Hapus bagian --}}
                        <form action="{{ route('admin.beranda.section.delete', [$activePage, $key]) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus bagian {{ $label }}? Bagian ini akan dihapus dari daftar dan website.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="cms-delete-section"
                                    title="Hapus bagian">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>

                    </div>
                </div>
            @empty
                <p class="cms-empty-sections">
                    Belum ada bagian halaman yang dikonfigurasi.
                </p>
            @endforelse
        </div>


            <button type="button" class="cms-add-section" onclick="bukaModalBagian()">
                <i class="fa-solid fa-plus"></i>
                Tambah Bagian
            </button>

        </aside>

        {{-- PANEL KANAN --}}
        <main class="cms-editor">

            @if ($selectedSection)

                <div class="cms-editor-title">
                    <div>
                        <h3>Edit Bagian: {{ $selectedLabel }}</h3>
                        <p>
                            @if ($selectedSection === 'hero')
                                Tampilan paling atas di halaman Beranda
                            @else
                                Atur konten {{ $selectedLabel }} pada halaman {{ $pages[$activePage] }}
                            @endif
                        </p>
                    </div>

                    <i class="fa-regular fa-pen-to-square"></i>
                </div>

                @if (session('success'))
                    <div class="cms-alert success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="cms-alert error">{{ session('error') }}</div>
                @endif

                {{-- FORM DRAFT --}}
                <form id="cmsDraftForm"
                      action="{{ route('admin.beranda.draft', [$activePage, $selectedSection]) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="cms-editor-body">

                        @if ($selectedSection === 'hero')

                            <div class="cms-form-section">
                                <div class="cms-field">
                                    <label>Judul Utama</label>
                                    <input type="text"
                                           name="content[title]"
                                           value="{{ old('content.title', $editorContent['title'] ?? '') }}"
                                           placeholder="Masukkan judul utama">
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]"
                                              rows="3"
                                              placeholder="Masukkan deskripsi">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>

                                <div class="cms-field">
                                    <label>Gambar Utama</label>

                                    <label class="cms-upload-box">
                                        <span class="cms-upload-icon">
                                            <i class="fa-regular fa-image"></i>
                                        </span>

                                        <span class="cms-upload-text">
                                            <strong>Pilih gambar utama</strong>
                                            <small>Format JPG, JPEG, atau PNG</small>
                                        </span>

                                        <input type="file"
                                            name="hero_image"
                                            class="cms-image-input"
                                            accept="image/png,image/jpeg">
                                    </label>

                                    <div class="cms-image-preview">
                                        <img src="" alt="Preview gambar">
                                        <span class="cms-image-filename"></span>
                                    </div>
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi Gambar</label>
                                    <input type="text"
                                           name="content[image_description]"
                                           value="{{ old('content.image_description', $editorContent['image_description'] ?? '') }}"
                                           placeholder="Masukkan deskripsi gambar">
                                </div>
                            </div>

                        @elseif ($selectedSection === 'mengenal-lebih-dekat')

                            <div class="cms-form-section">
                                <div class="cms-field">
                                    <label>Judul</label>
                                    <input type="text" name="content[title]"
                                           value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]" rows="5">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>

                                <div class="cms-field">
                                    <label>Gambar Utama</label>

                                    <label class="cms-upload-box">
                                        <span class="cms-upload-icon">
                                            <i class="fa-regular fa-image"></i>
                                        </span>

                                        <span class="cms-upload-text">
                                            <strong>Pilih gambar utama</strong>
                                            <small>Format JPG, JPEG, atau PNG</small>
                                        </span>

                                        <input type="file"
                                            name="section_image"
                                            class="cms-image-input"
                                            accept="image/png,image/jpeg">
                                    </label>

                                    <div class="cms-image-preview">
                                        <img src="" alt="Preview gambar">
                                        <span class="cms-image-filename"></span>
                                    </div>
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi Gambar</label>
                                    <input type="text" name="content[image_description]"
                                           value="{{ old('content.image_description', $editorContent['image_description'] ?? '') }}"
                                           placeholder="Masukkan deskripsi gambar">
                                </div>
                            </div>

                        @elseif ($selectedSection === 'visi-misi')



                        @php
                            $missions = $editorContent['missions'] ?? [];

                            // Menjaga data misi lama agar tidak hilang.
                            if (!is_array($missions)) {
                                $missions = $missions ? [$missions] : [];
                            }

                            if (empty($missions) && !empty($editorContent['mission'])) {
                                $missions = [$editorContent['mission']];
                            }

                            if (empty($missions)) {
                                $missions = [''];
                            }
                        @endphp

                        <div class="cms-form-section">

                            {{-- VISI --}}
                            <div class="cms-field">
                                <label>Visi</label>
                                <textarea
                                    name="content[vision]"
                                    rows="4"
                                    placeholder="Masukkan visi Alas Pitu">{{ old('content.vision', $editorContent['vision'] ?? '') }}</textarea>
                            </div>

                            {{-- MISI --}}
                            <div class="cms-field">
                                <label>Misi</label>
                                <small>Tambahkan misi satu per satu. Setiap misi akan ditampilkan sebagai satu card di website.</small>
                            </div>

                            <div class="cms-mission-list" id="cmsMissionList"
                                data-next-index="{{ count($missions) }}">

                                @foreach ($missions as $index => $mission)
                                    <div class="cms-mission-item">
                                        <div class="cms-mission-header">
                                            <strong>Misi {{ $index + 1 }}</strong>

                                            <button type="button"
                                                    class="cms-remove-mission"
                                                    title="Hapus misi">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>

                                        <textarea
                                            name="content[missions][{{ $index }}]"
                                            rows="3"
                                            placeholder="Masukkan isi misi">{{ old("content.missions.$index", $mission) }}</textarea>
                                    </div>
                                @endforeach

                            </div>

                            <button type="button" class="cms-add-mission" id="cmsAddMission">
                                <i class="fa-solid fa-plus"></i>
                                Tambah Misi
                            </button>

                        </div>
                        @elseif ($selectedSection === 'wahana-unggulan')

                            <div class="cms-form-section">
                                <div class="cms-field">
                                    <label>Judul</label>
                                    <input type="text" name="content[title]"
                                           value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]" rows="4">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>
                            </div>


                        @elseif ($selectedSection === 'cerita-mereka')

                            <div class="cms-form-section">
                                <div class="cms-field">
                                    <label>Judul Bagian</label>
                                    <input type="text" name="content[title]"
                                           value="{{ old('content.title', $editorContent['title'] ?? 'Cerita Mereka') }}">
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]" rows="3">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>

                                <div class="cms-field">
                                    <label>Daftar Testimoni</label>

                                    <div id="testimoni-list">
                                        @php
                                            $testimonis = old('content.testimonis', $editorContent['testimonis'] ?? [
                                                ['name' => '', 'role' => '', 'message' => '', 'rating' => 5, 'photo' => '']
                                            ]);
                                        @endphp

                                        @foreach ($testimonis as $index => $testimoni)
                                            <div class="cms-field" style="border: 1px solid #ddd; padding: 16px; border-radius: 10px; margin-bottom: 16px;">
                                                <h4>Testimoni {{ $index + 1 }}</h4>

                                                <label>Nama Pengunjung</label>
                                                <input type="text" name="content[testimonis][{{ $index }}][name]"
                                                       value="{{ $testimoni['name'] ?? '' }}">

                                                <label>Keterangan</label>
                                                <input type="text" name="content[testimonis][{{ $index }}][role]"
                                                       value="{{ $testimoni['role'] ?? '' }}"
                                                       placeholder="Contoh: Pengunjung Alas Pitu">

                                                <label>Isi Testimoni</label>
                                                <textarea name="content[testimonis][{{ $index }}][message]" rows="3">{{ $testimoni['message'] ?? '' }}</textarea>

                                                <label>Rating</label>

                                                <div class="rating-input">
                                                    @for ($rating = 5; $rating >= 1; $rating--)
                                                        <input
                                                            type="radio"
                                                            id="rating-{{ $index }}-{{ $rating }}"
                                                            name="content[testimonis][{{ $index }}][rating]"
                                                            value="{{ $rating }}"
                                                            {{ (int) ($testimoni['rating'] ?? 5) === $rating ? 'checked' : '' }}
                                                        >

                                                        <label for="rating-{{ $index }}-{{ $rating }}">★</label>
                                                    @endfor
                                                </div>

                                                <label>Link Foto Profil</label>
                                                <input type="url" name="content[testimonis][{{ $index }}][photo]"
                                                       value="{{ $testimoni['photo'] ?? '' }}"
                                                       placeholder="https://...">
                                            </div>
                                        @endforeach
                                    </div>

                                    <button type="button" class="cms-btn-secondary" onclick="tambahTestimoni()">
                                        + Tambah Testimoni
                                    </button>
                                </div>
                            </div>

                        @elseif ($selectedSection === 'kontak-peta')

                            <div class="cms-form-section">
                                <div class="cms-field">
                                    <label>Alamat</label>
                                    <textarea name="content[address]" rows="3">{{ old('content.address', $editorContent['address'] ?? '') }}</textarea>
                                </div>

                                <div class="cms-field">
                                    <label>Instagram</label>
                                    <input type="text" name="content[instagram]"
                                           value="{{ old('content.instagram', $editorContent['instagram'] ?? '') }}">
                                </div>

                                <div class="cms-field">
                                    <label>Link Google Maps</label>
                                    <input type="url" name="content[maps_url]"
                                           value="{{ old('content.maps_url', $editorContent['maps_url'] ?? '') }}">
                                </div>
                            </div>

                                                @elseif ($selectedKonten?->is_custom)

                            <div class="cms-form-section">

                                @if ($selectedKonten->section_type === 'hero')

                                    <div class="cms-field">
                                        <label>Judul Utama</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Deskripsi</label>
                                        <textarea name="content[description]" rows="4">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Gambar Banner</label>
                                        <input type="file" name="section_image"
                                            class="cms-image-input" accept="image/*">
                                        <div class="cms-image-preview">
                                            <img src="" alt="Preview gambar">
                                            <span class="cms-image-filename"></span>
                                        </div>
                                    </div>

                                    <div class="cms-field">
                                        <label>Teks Tombol</label>
                                        <input type="text" name="content[button_text]"
                                            value="{{ old('content.button_text', $editorContent['button_text'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Link Tombol</label>
                                        <input type="text" name="content[button_url]"
                                            value="{{ old('content.button_url', $editorContent['button_url'] ?? '') }}">
                                    </div>

                                @elseif ($selectedKonten->section_type === 'about')

                                    <div class="cms-field">
                                        <label>Judul</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Deskripsi</label>
                                        <textarea name="content[description]" rows="5">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Gambar</label>
                                        <input type="file" name="section_image"
                                            class="cms-image-input" accept="image/*">
                                        <div class="cms-image-preview">
                                            <img src="" alt="Preview gambar">
                                            <span class="cms-image-filename"></span>
                                        </div>
                                    </div>

                                @elseif ($selectedKonten->section_type === 'gallery')

                                    <div class="cms-field">
                                        <label>Judul Galeri</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Deskripsi</label>
                                        <textarea name="content[description]" rows="3">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Upload Foto Galeri</label>
                                        <input type="file" name="gallery_images[]"
                                            multiple accept="image/*">
                                        <small>Pilih beberapa foto sekaligus.</small>
                                    </div>

                                @elseif ($selectedKonten->section_type === 'wahana')

                                    <div class="cms-field">
                                        <label>Judul Bagian</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Deskripsi</label>
                                        <textarea name="content[description]" rows="4">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Nama Wahana</label>
                                        <input type="text" name="content[item_name]"
                                            value="{{ old('content.item_name', $editorContent['item_name'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Deskripsi Wahana</label>
                                        <textarea name="content[item_description]" rows="3">{{ old('content.item_description', $editorContent['item_description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Foto Wahana</label>
                                        <input type="file" name="section_image"
                                            class="cms-image-input" accept="image/*">
                                        <div class="cms-image-preview">
                                            <img src="" alt="Preview gambar">
                                            <span class="cms-image-filename"></span>
                                        </div>
                                    </div>

                                @elseif ($selectedKonten->section_type === 'faq')

                                    <div class="cms-field">
                                        <label>Judul FAQ</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? 'Pertanyaan Umum') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Pertanyaan</label>
                                        <input type="text" name="content[question]"
                                            value="{{ old('content.question', $editorContent['question'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Jawaban</label>
                                        <textarea name="content[answer]" rows="4">{{ old('content.answer', $editorContent['answer'] ?? '') }}</textarea>
                                    </div>

                                @elseif ($selectedKonten->section_type === 'cta')

                                    <div class="cms-field">
                                        <label>Judul Ajakan</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Deskripsi</label>
                                        <textarea name="content[description]" rows="4">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Teks Tombol</label>
                                        <input type="text" name="content[button_text]"
                                            value="{{ old('content.button_text', $editorContent['button_text'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Link Tombol</label>
                                        <input type="text" name="content[button_url]"
                                            value="{{ old('content.button_url', $editorContent['button_url'] ?? '') }}">
                                    </div>

                                @elseif ($selectedKonten->section_type === 'content')

                                    <div class="cms-field">
                                        <label>Judul</label>
                                        <input type="text" name="content[title]"
                                            value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    </div>

                                    <div class="cms-field">
                                        <label>Isi Konten</label>
                                        <textarea name="content[description]" rows="6">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                    </div>

                                    <div class="cms-field">
                                        <label>Gambar (Opsional)</label>
                                        <input type="file" name="section_image"
                                            class="cms-image-input" accept="image/*">
                                        <div class="cms-image-preview">
                                            <img src="" alt="Preview gambar">
                                            <span class="cms-image-filename"></span>
                                        </div>
                                    </div>

                                @endif

                            </div>

                        @endif




                    </div>
                </form>

                {{-- TOMBOL AKSI --}}
                <div class="cms-action-row">

                    <button type="submit" form="cmsDraftForm" class="cms-save-button">
                        <i class="fa-regular fa-floppy-disk"></i>
                        Simpan Draf
                    </button>

                    <form action="{{ route('admin.beranda.publish', [$activePage, $selectedSection]) }}"
                          method="POST"
                          onsubmit="return confirm('Terbitkan konten ini?')">
                        @csrf

                        <button type="submit" class="cms-publish-button">
                            <i class="fa-solid fa-globe"></i>
                            Terbitkan
                        </button>
                    </form>

                </div>

            @else

                <div class="cms-empty-editor">
                    <i class="fa-regular fa-rectangle-list"></i>
                    <h3>Belum Ada Bagian Halaman</h3>
                    <p>Pilih halaman yang memiliki bagian untuk mulai mengatur kontennya.</p>
                </div>

            @endif

        </main>
    </div>
</div>

<script>

// PREVIEW GAMBAR
document.querySelectorAll('.cms-image-input').forEach(input => {
    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const preview = this.closest('.cms-field')
            .querySelector('.cms-image-preview');

        const image = preview.querySelector('img');
        const filename = preview.querySelector('.cms-image-filename');

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            this.value = '';
            preview.style.display = 'none';
            return;
        }

        image.src = URL.createObjectURL(file);
        filename.textContent = file.name;
        preview.style.display = 'flex';
    });
});


// TAMBAH DAN HAPUS MISI
const missionList = document.getElementById('cmsMissionList');
const addMissionButton = document.getElementById('cmsAddMission');

if (missionList && addMissionButton) {

    function updateMissionNumbers() {
        const items = missionList.querySelectorAll('.cms-mission-item');

        items.forEach((item, index) => {
            item.querySelector('.cms-mission-header strong').textContent =
                `Misi ${index + 1}`;
        });
    }

    addMissionButton.addEventListener('click', function () {
        const index = Number(missionList.dataset.nextIndex);

        const item = document.createElement('div');
        item.className = 'cms-mission-item';

        item.innerHTML = `
            <div class="cms-mission-header">
                <strong>Misi</strong>
                <button type="button"
                        class="cms-remove-mission"
                        title="Hapus misi">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>

            <textarea
                name="content[missions][${index}]"
                rows="3"
                placeholder="Masukkan isi misi"></textarea>
        `;

        missionList.appendChild(item);
        missionList.dataset.nextIndex = index + 1;

        updateMissionNumbers();
    });

    missionList.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.cms-remove-mission');

        if (!removeButton) return;

        const items = missionList.querySelectorAll('.cms-mission-item');

        if (items.length <= 1) {
            alert('Minimal harus ada satu misi.');
            return;
        }

        removeButton.closest('.cms-mission-item').remove();
        updateMissionNumbers();
    });
}


// TAMBAH TESTIMONI
function tambahTestimoni() {
    const list = document.getElementById('testimoni-list');
    if (!list) return;

    const index = list.querySelectorAll(':scope > .cms-field').length;

    const item = document.createElement('div');
    item.className = 'cms-field';
    item.style.cssText =
        'border:1px solid #ddd;padding:16px;border-radius:10px;margin-bottom:16px;';

    item.innerHTML = `
        <h4>Testimoni ${index + 1}</h4>

        <label>Nama Pengunjung</label>
        <input type="text" name="content[testimonis][${index}][name]">

        <label>Keterangan</label>
        <input type="text" name="content[testimonis][${index}][role]"
               placeholder="Contoh: Pengunjung Alas Pitu">

        <label>Isi Testimoni</label>
        <textarea name="content[testimonis][${index}][message]" rows="3"></textarea>

        <label>Rating</label>
        <div class="rating-input">
            ${[5, 4, 3, 2, 1].map(rating => `
                <input type="radio"
                    id="rating-${index}-${rating}"
                    name="content[testimonis][${index}][rating]"
                    value="${rating}"
                    ${rating === 5 ? 'checked' : ''}>
                <label for="rating-${index}-${rating}">★</label>
            `).join('')}
        </div>

        <label>Link Foto Profil</label>
        <input type="url" name="content[testimonis][${index}][photo]"
               placeholder="https://...">

        <button type="button"
                onclick="this.parentElement.remove()">
            Hapus Testimoni
        </button>
    `;

    list.appendChild(item);
}


// MODAL TAMBAH BAGIAN
function bukaModalBagian() {
    document.getElementById('modalTambahBagian')
        .classList.add('active');
}

function tutupModalBagian() {
    document.getElementById('modalTambahBagian')
        .classList.remove('active');
}

document.addEventListener('click', function(event) {
    const modal = document.getElementById('modalTambahBagian');

    if (event.target === modal) {
        tutupModalBagian();
    }
});

function pilihTemplate(button) {
    document.querySelectorAll('.cms-template-option')
        .forEach(item => item.classList.remove('selected'));

    button.classList.add('selected');

    document.getElementById('selectedSectionType').value =
        button.dataset.type;
}

</script>

{{-- MODAL TAMBAH BAGIAN --}}
<div class="cms-modal-overlay" id="modalTambahBagian">
    <div class="cms-modal cms-template-modal">

        <div class="cms-modal-header">
            <div>
                <h3>Tambah Bagian Baru</h3>
                <p>Pilih jenis section yang ingin ditambahkan.</p>
            </div>
            <button type="button" onclick="tutupModalBagian()">
                &times;
            </button>
        </div>

        <form method="POST"
              action="{{ route('admin.beranda.section.store', $activePage) }}">
            @csrf

            <input type="hidden"
                   name="section_type"
                   id="selectedSectionType"
                   required>

            <div class="cms-template-grid">

                @php
                    $templates = [
                        'hero' => [
                            'icon' => 'fa-panorama',
                            'name' => 'Hero Section',
                            'description' => 'Banner, judul, deskripsi, dan tombol.',
                        ],
                        'about' => [
                            'icon' => 'fa-circle-info',
                            'name' => 'Tentang Kami',
                            'description' => 'Informasi dan profil Alas Pitu.',
                        ],
                        'gallery' => [
                            'icon' => 'fa-images',
                            'name' => 'Galeri',
                            'description' => 'Kumpulan foto dan dokumentasi.',
                        ],
                        'wahana' => [
                            'icon' => 'fa-mountain-sun',
                            'name' => 'Wahana',
                            'description' => 'Informasi wahana dan fasilitas.',
                        ],
                        'faq' => [
                            'icon' => 'fa-circle-question',
                            'name' => 'FAQ',
                            'description' => 'Pertanyaan dan jawaban.',
                        ],
                        'cta' => [
                            'icon' => 'fa-bullhorn',
                            'name' => 'CTA',
                            'description' => 'Ajakan dan tombol tindakan.',
                        ],
                        'content' => [
                            'icon' => 'fa-file-lines',
                            'name' => 'Konten Umum',
                            'description' => 'Konten bebas dengan teks dan gambar.',
                        ],
                    ];
                @endphp

                @foreach ($templates as $type => $template)
                    <button
                        type="button"
                        class="cms-template-option"
                        data-type="{{ $type }}"
                        onclick="pilihTemplate(this)"
                    >
                        <i class="fa-solid {{ $template['icon'] }}"></i>
                        <strong>{{ $template['name'] }}</strong>
                        <small>{{ $template['description'] }}</small>
                    </button>
                @endforeach

            </div>

            <div class="cms-field cms-template-name">
                <label>Nama Bagian</label>
                <input
                    type="text"
                    name="section_label"
                    placeholder="Contoh: Galeri Suasana Alas Pitu"
                    maxlength="100"
                    required
                >
            </div>

            @error('section_type')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            @error('section_label')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <div class="cms-modal-actions">
                <button type="button" onclick="tutupModalBagian()">
                    Batal
                </button>

                <button type="submit">
                    Buat Bagian
                </button>
            </div>

        </form>
    </div>
</div>


@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/kelola-beranda.css') }}">
@endpush
