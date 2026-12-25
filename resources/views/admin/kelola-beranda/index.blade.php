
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

        <a href="{{ url('/') }}" target="_blank" class="cms-preview">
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

                        {{-- Tampilan toggle. Fungsinya akan disambungkan ke controller. --}}
                        <form action="{{ route('admin.beranda.visibility', [$activePage, $key]) }}"
                            method="POST">
                            @csrf

                            <button type="submit"
                                    class="cms-toggle {{ $item?->is_visible ? 'on' : '' }}"
                                    title="{{ $item?->is_visible ? 'Sembunyikan bagian' : 'Tampilkan bagian' }}">
                                <span></span>
                            </button>
                        </form>

                    </div>
                @empty
                    <p class="cms-empty-sections">
                        Belum ada bagian halaman yang dikonfigurasi.
                    </p>
                @endforelse
            </div>

            <button type="button" class="cms-add-section" disabled>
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
</script>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/kelola-beranda.css') }}">
@endpush
