
@extends('layouts.admin')

@section('judul', 'Kelola Website')
@section('subjudul', 'Ubah isi halaman company profile Alas Pitu')

@section('konten')

@php
    $selectedSection = $selectedSection ?? array_key_first($sections ?? []);
    $selectedKonten = $selectedSection ? $kontens->get($selectedSection) : null;
    $selectedLabel = $selectedSection ? ($sections[$selectedSection] ?? 'Bagian Halaman') : null;

    $editorContent = $selectedKonten?->isiDraf() ?? [];
@endphp

<div class="cms-container">

    @include('admin.kelola-beranda.tabs')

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


        <div class="cms-section-list" data-url-urutan="{{ route('admin.beranda.section.reorder', $activePage) }}">
            @forelse ($sections as $key => $label)
                @php $item = $kontens->get($key); @endphp

                <div class="cms-section-item {{ $selectedSection === $key ? 'active' : '' }}"
                     draggable="true" data-bagian="{{ $key }}">

                    <a href="{{ route('admin.beranda.edit', [$activePage, $key]) }}"
                    class="cms-section-link" draggable="false">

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

                {{-- Pesan berhasil/gagal muncul sebagai pop-up dari layouts.admin --}}
                @if ($errors->any() && ! $errors->hasAny(['section_label', 'section_type']))
                    <div class="cms-alert error">{{ $errors->first() }}</div>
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
                                    <small>Beri tanda *bintang* di kata yang ingin berwarna kuning.</small>
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]"
                                              rows="3"
                                              placeholder="Masukkan deskripsi">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>

                                <div class="cms-field cms-single-upload">
                                    <label>Gambar Utama</label>

                                    <input
                                        type="file"
                                        name="hero_image"
                                        id="heroImage"
                                        class="cms-image-input"
                                        accept="image/png,image/jpeg"
                                    >

                                    <label for="heroImage" class="cms-single-dropzone">
                                        <span class="cms-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </span>

                                        <strong>Upload Gambar Utama</strong>

                                        <p>
                                            Seret dan lepaskan gambar ke sini atau
                                            <span>Pilih Gambar</span>
                                        </p>

                                        <small>Format JPG, JPEG, atau PNG</small>
                                    </label>

                                    <div class="cms-single-preview"
                                        id="heroImagePreview"
                                        @if(empty($editorContent['hero_image'])) hidden @endif>

                                        <div class="cms-single-preview-image">
                                            <img
                                                src="{{ !empty($editorContent['hero_image']) ? \App\Support\Foto::url($editorContent['hero_image']) : '' }}"
                                                alt="Preview gambar utama"
                                            >

                                            <button type="button"
                                                    class="cms-single-remove"
                                                    title="Hapus gambar">
                                                &times;
                                            </button>
                                        </div>

                                        <span class="cms-image-filename">
                                            {{ !empty($editorContent['hero_image']) ? basename($editorContent['hero_image']) : '' }}
                                        </span>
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
                                    <small>Beri tanda *bintang* di kata yang ingin berwarna kuning.</small>
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]" rows="5">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>

                                <div class="cms-field cms-single-upload">
                                    <label>Gambar Utama</label>

                                    <input
                                        type="file"
                                        name="section_image"
                                        id="mengenalImage"
                                        class="cms-image-input"
                                        accept="image/png,image/jpeg"
                                    >

                                    <label for="mengenalImage" class="cms-single-dropzone">
                                        <span class="cms-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </span>

                                        <strong>Upload Gambar Utama</strong>

                                        <p>
                                            Seret dan lepaskan gambar ke sini atau
                                            <span>Pilih Gambar</span>
                                        </p>

                                        <small>Format JPG, JPEG, atau PNG</small>
                                    </label>

                                    <div class="cms-single-preview"
                                        id="mengenalImagePreview"
                                        @if(empty($editorContent['image'])) hidden @endif>

                                        <div class="cms-single-preview-image">
                                            <img
                                                src="{{ !empty($editorContent['image']) ? \App\Support\Foto::url($editorContent['image']) : '' }}"
                                                alt="Preview gambar utama"
                                            >

                                            <button type="button"
                                                    class="cms-single-remove"
                                                    title="Hapus gambar">
                                                &times;
                                            </button>
                                        </div>

                                        <span class="cms-image-filename">
                                            {{ !empty($editorContent['image']) ? basename($editorContent['image']) : '' }}
                                        </span>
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

                                        @php $misi = is_array($mission) ? $mission : ['text' => $mission]; @endphp
                                        <input type="text"
                                               name="content[missions][{{ $index }}][title]"
                                               value="{{ old("content.missions.$index.title", $misi['title'] ?? '') }}"
                                               placeholder="Judul misi">
                                        <textarea
                                            name="content[missions][{{ $index }}][text]"
                                            rows="3"
                                            placeholder="Masukkan isi misi">{{ old("content.missions.$index.text", $misi['text'] ?? '') }}</textarea>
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
                                    <small>Beri tanda *bintang* di kata yang ingin berwarna kuning.</small>
                                </div>

                                <div class="cms-field">
                                    <label>Deskripsi</label>
                                    <textarea name="content[description]" rows="4">{{ old('content.description', $editorContent['description'] ?? '') }}</textarea>
                                </div>
                                <p>Kartu wahananya diatur di tab <a href="{{ route('admin.wahana.index') }}"><strong>Wahana</strong></a>.</p>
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

                                    {{-- Supaya daftar tetap terkirim walau semua testimoni dihapus --}}
                                    <input type="hidden" name="content[testimonis]" value="">
                                    <div id="testimoni-list">
                                        @php
                                            $testimonis = old('content.testimonis', $editorContent['testimonis'] ?? [
                                                ['name' => '', 'role' => '', 'message' => '', 'rating' => 5, 'photo' => '']
                                            ]) ?: [];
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
                                                <input type="text" name="content[testimonis][{{ $index }}][photo]"
                                                       value="{{ $testimoni['photo'] ?? '' }}"
                                                       placeholder="https://...">

                                                <button type="button" class="cms-hapus-testimoni" onclick="this.parentElement.remove()">
                                                    Hapus Testimoni
                                                </button>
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
                                    <label>Judul</label>
                                    <input type="text" name="content[title]"
                                           value="{{ old('content.title', $editorContent['title'] ?? '') }}">
                                    <small>Beri tanda *bintang* di kata yang ingin berwarna kuning.</small>
                                </div>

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
                                    <label>TikTok</label>
                                    <input type="text" name="content[tiktok]"
                                           value="{{ old('content.tiktok', $editorContent['tiktok'] ?? '') }}">
                                </div>

                                <div class="cms-field">
                                    <label>WhatsApp Admin</label>
                                    <input type="text" name="content[whatsapp]" placeholder="08xxxxxxxxxx"
                                           value="{{ old('content.whatsapp', $editorContent['whatsapp'] ?? '') }}">
                                    @if ($activePage === 'beranda')
                                        <small>Nomor ini juga dipakai tombol WhatsApp yang melayang dan di footer.</small>
                                    @endif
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

                                    <div class="cms-field cms-single-upload">
                                        <label>Gambar Banner</label>

                                        <input
                                            type="file"
                                            name="section_image"
                                            id="bannerImage"
                                            class="cms-image-input"
                                            accept="image/png,image/jpeg"
                                        >

                                        <label for="bannerImage" class="cms-single-dropzone">
                                            <span class="cms-upload-icon">
                                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                            </span>

                                            <strong>Upload Gambar Banner</strong>

                                            <p>
                                                Seret dan lepaskan gambar ke sini atau
                                                <span>Pilih Gambar</span>
                                            </p>

                                            <small>Format JPG, JPEG, atau PNG</small>
                                        </label>

                                        <div class="cms-single-preview"
                                            id="bannerImagePreview"
                                            @if(empty($editorContent['image'])) hidden @endif>

                                            <div class="cms-single-preview-image">
                                                <img
                                                    src="{{ !empty($editorContent['image']) ? \App\Support\Foto::url($editorContent['image']) : '' }}"
                                                    alt="Preview gambar banner"
                                                >

                                                <button type="button"
                                                        class="cms-single-remove"
                                                        title="Hapus gambar">
                                                    &times;
                                                </button>
                                            </div>

                                            <span class="cms-image-filename">
                                                {{ !empty($editorContent['image']) ? basename($editorContent['image']) : '' }}
                                            </span>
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

                                    <div class="cms-field cms-single-upload">
                                    <label>Gambar</label>

                                    <input
                                        type="file"
                                        name="section_image"
                                        id="sectionImage"
                                        class="cms-image-input"
                                        accept="image/png,image/jpeg"
                                    >

                                    <label for="sectionImage" class="cms-single-dropzone">
                                        <span class="cms-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </span>

                                        <strong>Upload Gambar</strong>

                                        <p>
                                            Seret dan lepaskan gambar ke sini atau
                                            <span>Pilih Gambar</span>
                                        </p>

                                        <small>Format JPG, JPEG, atau PNG</small>
                                    </label>

                                    <div class="cms-single-preview"
                                        id="sectionImagePreview"
                                        @if(empty($editorContent['image'])) hidden @endif>

                                        <div class="cms-single-preview-image">
                                            <img
                                                src="{{ !empty($editorContent['image']) ? \App\Support\Foto::url($editorContent['image']) : '' }}"
                                                alt="Preview gambar"
                                            >

                                            <button type="button"
                                                    class="cms-single-remove"
                                                    title="Hapus gambar">
                                                &times;
                                            </button>
                                        </div>

                                        <span class="cms-image-filename">
                                            {{ !empty($editorContent['image']) ? basename($editorContent['image']) : '' }}
                                        </span>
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

                                    <div class="cms-field gallery-upload-field">
                                        <label class="gallery-upload-label">Foto Galeri</label>

                                    <div class="gallery-upload-area">
                                        @if (!empty($editorContent['gallery_images']) && is_array($editorContent['gallery_images']))
                                            <div class="gallery-saved-wrapper">
                                                <div class="gallery-preview-heading">
                                                    <strong>Foto yang Tersimpan</strong>
                                                    <span>{{ count($editorContent['gallery_images']) }} foto</span>
                                                </div>

                                                <div class="gallery-preview-list">
                                                    @foreach ($editorContent['gallery_images'] as $galleryImage)
                                                                                                            <div class="gallery-preview-item">
                                                            <img
                                                                src="{{ \App\Support\Foto::url($galleryImage) }}"
                                                                alt="Foto galeri tersimpan"
                                                            >

                                                            <div class="gallery-preview-name">
                                                                {{ basename($galleryImage) }}
                                                            </div>

                                                            <button
                                                                type="button"
                                                                class="gallery-remove-button"
                                                                title="Hapus foto"
                                                                onclick="hapusFotoGaleri(this)"
                                                                data-url="{{ route('admin.beranda.gallery.delete', [
                                                                    'page' => $activePage,
                                                                    'section' => $selectedSection,
                                                                    'image' => basename($galleryImage)
                                                                ]) }}"
                                                            >
                                                                &times;
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                        <input
                                            type="file"
                                            name="gallery_images[]"
                                            id="galleryImages"
                                            class="gallery-file-input"
                                            multiple
                                            accept="image/jpeg,image/png,image/webp"
                                        >

                                        <label for="galleryImages" class="gallery-dropzone">
                                            <div class="gallery-upload-icon">
                                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                            </div>

                                            <h4>Upload Foto Galeri</h4>

                                            <p>
                                                Seret dan lepaskan foto ke sini atau
                                                <span>Pilih Foto</span>
                                            </p>

                                            <small>Format JPG, PNG, atau WEBP</small>
                                        </label>

                                        <div class="gallery-preview-wrapper" id="galleryPreviewWrapper" hidden>
                                            <div class="gallery-preview-heading">
                                                <strong>Foto yang Dipilih</strong>
                                                <span id="galleryFileCount">0 foto</span>
                                            </div>

                                            <div class="gallery-preview-list" id="galleryPreviewList"></div>
                                        </div>
                                    </div>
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

                                    <div class="cms-field cms-single-upload">
                                    <label>Foto Wahana</label>

                                    <input
                                        type="file"
                                        name="section_image"
                                        id="wahanaImage"
                                        class="cms-image-input"
                                        accept="image/png,image/jpeg"
                                    >

                                    <label for="wahanaImage" class="cms-single-dropzone">
                                        <span class="cms-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </span>

                                        <strong>Upload Foto Wahana</strong>

                                        <p>
                                            Seret dan lepaskan gambar ke sini atau
                                            <span>Pilih Gambar</span>
                                        </p>

                                        <small>Format JPG, JPEG, atau PNG</small>
                                    </label>

                                    <div class="cms-single-preview"
                                        id="wahanaImagePreview"
                                        @if(empty($editorContent['image'])) hidden @endif>

                                        <div class="cms-single-preview-image">
                                            <img
                                                src="{{ !empty($editorContent['image']) ? \App\Support\Foto::url($editorContent['image']) : '' }}"
                                                alt="Preview foto wahana"
                                            >

                                            <button type="button"
                                                    class="cms-single-remove"
                                                    title="Hapus gambar">
                                                &times;
                                            </button>
                                        </div>

                                        <span class="cms-image-filename">
                                            {{ !empty($editorContent['image']) ? basename($editorContent['image']) : '' }}
                                        </span>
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

                                    <div class="cms-field cms-single-upload">
                                    <label>Gambar (Opsional)</label>

                                    <input
                                        type="file"
                                        name="section_image"
                                        id="generalImage"
                                        class="cms-image-input"
                                        accept="image/png,image/jpeg"
                                    >

                                    <label for="generalImage" class="cms-single-dropzone">
                                        <span class="cms-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </span>

                                        <strong>Upload Gambar</strong>

                                        <p>
                                            Seret dan lepaskan gambar ke sini atau
                                            <span>Pilih Gambar</span>
                                        </p>

                                        <small>Format JPG, JPEG, atau PNG</small>
                                    </label>

                                    <div class="cms-single-preview"
                                        id="generalImagePreview"
                                        @if(empty($editorContent['image'])) hidden @endif>

                                        <div class="cms-single-preview-image">
                                            <img
                                                src="{{ !empty($editorContent['image']) ? \App\Support\Foto::url($editorContent['image']) : '' }}"
                                                alt="Preview gambar"
                                            >

                                            <button type="button"
                                                    class="cms-single-remove"
                                                    title="Hapus gambar">
                                                &times;
                                            </button>
                                        </div>

                                        <span class="cms-image-filename">
                                            {{ !empty($editorContent['image']) ? basename($editorContent['image']) : '' }}
                                        </span>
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

                    <button type="submit" form="cmsDraftForm" name="aksi" value="terbit"
                            class="cms-publish-button"
                            onclick="return confirm('Simpan dan terbitkan konten ini?')">
                        <i class="fa-solid fa-globe"></i>
                        Terbitkan
                    </button>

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
// HAPUS FOTO GALERI YANG SUDAH TERSIMPAN
function hapusFotoGaleri(button) {
    const url = button.dataset.url;

    if (!url) {
        alert('Link penghapusan foto tidak ditemukan.');
        return;
    }

    const yakin = confirm('Yakin ingin menghapus foto ini dari draft?');

    if (!yakin) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    form.style.display = 'none';

    const csrfToken = document.querySelector(
        '#cmsDraftForm input[name="_token"]'
    )?.value;

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken || '';
    form.appendChild(csrfInput);

    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'DELETE';
    form.appendChild(methodInput);

    document.body.appendChild(form);
    form.submit();
}

// PREVIEW GAMBAR
document.querySelectorAll('.cms-image-input').forEach(input => {
    if (input.closest('.cms-single-upload')) return;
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

// PREVIEW FOTO GALERI + DRAG & DROP + HAPUS FOTO
const galleryInput = document.getElementById('galleryImages');
const galleryDropzone = document.querySelector('.gallery-dropzone');
const galleryPreviewWrapper = document.getElementById('galleryPreviewWrapper');
const galleryPreviewList = document.getElementById('galleryPreviewList');
const galleryFileCount = document.getElementById('galleryFileCount');

if (galleryInput && galleryDropzone) {
    let selectedGalleryFiles = [];

    function updateGalleryInput() {
        const dataTransfer = new DataTransfer();

        selectedGalleryFiles.forEach(file => {
            dataTransfer.items.add(file);
        });

        galleryInput.files = dataTransfer.files;
    }

    function renderGalleryPreview() {
        galleryPreviewList.innerHTML = '';

        galleryFileCount.textContent = `${selectedGalleryFiles.length} foto`;
        galleryPreviewWrapper.hidden = selectedGalleryFiles.length === 0;

        selectedGalleryFiles.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'gallery-preview-item';

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = file.name;

            const filename = document.createElement('div');
            filename.className = 'gallery-preview-name';
            filename.textContent = file.name;

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'gallery-remove-button';
            removeButton.innerHTML = '&times;';
            removeButton.title = 'Hapus foto';
            removeButton.setAttribute('aria-label', `Hapus ${file.name}`);

            removeButton.addEventListener('click', function () {
                selectedGalleryFiles.splice(index, 1);
                updateGalleryInput();
                renderGalleryPreview();
            });

            item.appendChild(image);
            item.appendChild(filename);
            item.appendChild(removeButton);

            galleryPreviewList.appendChild(item);
        });
    }

    function addGalleryFiles(files) {
        const validFiles = Array.from(files).filter(file =>
            file.type.startsWith('image/')
        );

        selectedGalleryFiles = [
            ...selectedGalleryFiles,
            ...validFiles
        ];

        updateGalleryInput();
        renderGalleryPreview();
    }

    galleryInput.addEventListener('change', function () {
        addGalleryFiles(this.files);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        galleryDropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            galleryDropzone.classList.add('drag-active');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        galleryDropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            galleryDropzone.classList.remove('drag-active');
        });
    });

    galleryDropzone.addEventListener('drop', function (event) {
        addGalleryFiles(event.dataTransfer.files);
    });
}

// SINGLE IMAGE UPLOAD - HERO
function setupSingleImageUpload(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (!input || !preview) return;

    const dropzone = document.querySelector(`label[for="${inputId}"]`);
    const image = preview.querySelector('img');
    const filename = preview.querySelector('.cms-image-filename');
    const removeButton = preview.querySelector('.cms-single-remove');

    const hapusFoto = document.createElement('input');
    hapusFoto.type = 'hidden';
    hapusFoto.name = input.name === 'hero_image' ? 'content[hero_image]' : 'content[image]';

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;

        image.src = URL.createObjectURL(file);
        filename.textContent = file.name;
        preview.hidden = false;
        hapusFoto.remove();
    }

    input.addEventListener('change', function () {
        showPreview(this.files[0]);
    });

    if (dropzone) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                dropzone.classList.add('drag-active');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                dropzone.classList.remove('drag-active');
            });
        });

        dropzone.addEventListener('drop', function (event) {
            const file = event.dataTransfer.files[0];

            if (!file || !file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                return;
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            input.files = dataTransfer.files;

            showPreview(file);
        });
    }

    if (removeButton) {
    removeButton.addEventListener('click', function () {
        input.value = '';
        image.removeAttribute('src');
        filename.textContent = '';
        preview.hidden = true;

        // Kosongkan juga foto yang sudah tersimpan
        if (!hapusFoto.isConnected) preview.after(hapusFoto);
    });
}
}

setupSingleImageUpload('heroImage', 'heroImagePreview');

setupSingleImageUpload('mengenalImage', 'mengenalImagePreview');

setupSingleImageUpload('bannerImage', 'bannerImagePreview');

setupSingleImageUpload('sectionImage', 'sectionImagePreview');

setupSingleImageUpload('wahanaImage', 'wahanaImagePreview');

setupSingleImageUpload('generalImage', 'generalImagePreview');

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

            <input type="text" name="content[missions][${index}][title]" placeholder="Judul misi">
            <textarea
                name="content[missions][${index}][text]"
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

    const nomor = list.querySelectorAll(':scope > .cms-field').length + 1;
    const index = Date.now(); // tidak bentrok dengan testimoni yang sudah ada

    const item = document.createElement('div');
    item.className = 'cms-field';
    item.style.cssText =
        'border:1px solid #ddd;padding:16px;border-radius:10px;margin-bottom:16px;';

    item.innerHTML = `
        <h4>Testimoni ${nomor}</h4>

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
        <input type="text" name="content[testimonis][${index}][photo]"
               placeholder="https://...">

        <button type="button" class="cms-hapus-testimoni"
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

// SERET UNTUK MENGUBAH URUTAN BAGIAN
const daftarBagian = document.querySelector('.cms-section-list');
let bagianDiseret = null;

daftarBagian?.addEventListener('dragstart', event => {
    bagianDiseret = event.target.closest('.cms-section-item');
    bagianDiseret?.classList.add('is-diseret');
});

daftarBagian?.addEventListener('dragover', event => {
    event.preventDefault();

    const tujuan = event.target.closest('.cms-section-item');
    if (!bagianDiseret || !tujuan || tujuan === bagianDiseret) return;

    const kotak = tujuan.getBoundingClientRect();
    const dibawah = event.clientY > kotak.top + kotak.height / 2;
    tujuan[dibawah ? 'after' : 'before'](bagianDiseret);
});

daftarBagian?.addEventListener('dragend', async () => {
    if (!bagianDiseret) return;

    bagianDiseret.classList.remove('is-diseret');
    bagianDiseret = null;

    const urutan = [...daftarBagian.querySelectorAll('[data-bagian]')]
        .map(item => item.dataset.bagian);

    try {
        const respons = await fetch(daftarBagian.dataset.urlUrutan, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ urutan }),
        });

        if (!respons.ok) throw new Error();
    } catch {
        alert('Urutan gagal disimpan. Muat ulang halaman, lalu coba lagi.');
    }
});

</script>

{{-- MODAL TAMBAH BAGIAN --}}
<div class="cms-modal-overlay {{ $errors->hasAny(['section_label', 'section_type']) ? 'active' : '' }}" id="modalTambahBagian">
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
                    value="{{ old('section_label') }}"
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin/kelola-beranda.css') }}">
@endpush
