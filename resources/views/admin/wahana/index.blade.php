@extends('layouts.admin')

@section('judul', 'Kelola Website')
@section('subjudul', 'Ubah isi halaman company profile Alas Pitu')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin/kelola-beranda.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/kelola-daftar.css') }}">
@endpush

@section('konten')
<div class="halaman-show">
  @include('admin.kelola-beranda.tabs', ['activePage' => 'wahana'])

  @if ($errors->any())
    <p class="field__error">{{ $errors->first() }}</p>
  @endif

  <form class="grid" method="POST" action="{{ $wahana ? route('admin.wahana.update', $wahana) : '#' }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <section class="kartu">
      <div class="judul"><h3>Daftar Wahana</h3></div>
      <div class="badan">
        <p class="hint">Seret untuk mengubah urutan. Saklar untuk tampil atau sembunyi.</p>
        <div id="daftar">
          @foreach ($daftar as $item)
            <div class="item {{ $item->is($wahana) ? 'dipilih' : '' }}" draggable="true">
              ⠿ <a href="{{ route('admin.wahana.index', ['id' => $item->id]) }}" draggable="false">{{ $item->nama }}</a>
              <input type="hidden" name="urutan[]" value="{{ $item->id }}">
              <input type="checkbox" class="switch" name="aktif[]" value="{{ $item->id }}" @checked($item->aktif) @if ($item->is($wahana)) id="saklarList" @endif>
              <button type="button" class="hapus" aria-label="Hapus {{ $item->nama }}" data-buka="#modal-hapus"
                      data-hapus-url="{{ route('admin.wahana.destroy', $item) }}" data-hapus-nama="{{ $item->nama }}"><i class="fa-solid fa-trash-can"></i></button>
            </div>
          @endforeach
        </div>
        <button class="tambah penuh" form="form-tambah">＋ &nbsp;Tambah Bagian</button>
      </div>
    </section>

    @if ($wahana)
    <section class="kartu">
      <div class="judul">
        <h3>Edit Wahana: {{ $wahana->nama }}</h3>
        <small>Tampil di Wahana Unggulan (Beranda) dan halaman wahana</small>
      </div>
      <div class="badan">
        <div class="dua">
          <div><label class="l" for="nama">Nama Wahana</label><input type="text" id="nama" name="nama" value="{{ old('nama', $wahana->nama) }}" required></div>
          <div>
            <label class="l" for="kategori">Kategori</label>
            <select class="pilih" id="kategori" name="kategori">
              <option value="">Pilih kategori</option>
              @foreach (\App\Models\Wahana::KATEGORI as $kategori)
                <option @selected(old('kategori', $wahana->kategori) === $kategori)>{{ $kategori }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <label class="l" for="singkat">Deskripsi Singkat (Kartu)</label>
        <input type="text" id="singkat" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $wahana->deskripsi_singkat) }}">
        <label class="l" for="lengkap">Deskripsi Lengkap</label>
        <textarea id="lengkap" name="deskripsi" rows="3">{{ old('deskripsi', $wahana->deskripsi) }}</textarea>
        <div class="dua">
          <div><label class="l" for="jamOperasional">Jam Operasional</label><input type="text" id="jamOperasional" name="jam_operasional" value="{{ old('jam_operasional', $wahana->jam_operasional) }}" placeholder="08.00 - 17.00"></div>
          <div>
            <label class="l" for="buka">Status</label>
            <select class="pilih" id="buka" name="buka">
              <option value="1">Buka</option>
              <option value="0" @selected(! old('buka', $wahana->buka))>Tutup</option>
            </select>
          </div>
        </div>

        <label class="l">Foto Sampul</label>
        <div class="sampul">
          <img id="sampulImg" src="{{ \App\Support\Foto::url($wahana->gambar) }}" alt="">
          <div>
            <strong id="sampulNama">{{ $wahana->gambar ? basename($wahana->gambar) : 'Belum ada foto' }}</strong>
            <input type="file" name="sampul" id="sampulFile" accept="image/*">
          </div>
          <button type="button" class="hapus" id="hapusSampul" aria-label="Hapus sampul"><i class="fa-solid fa-trash-can"></i></button>
          <input type="hidden" name="hapus_sampul" id="flagSampul" value="0">
        </div>

        <label class="l">Galeri Wahana</label>
        <div class="baris">
          @foreach ($wahana->galeri ?? [] as $foto)
            <div class="foto">
              <img src="{{ \App\Support\Foto::url($foto) }}" alt="">
              <input type="hidden" name="galeri_lama[]" value="{{ $foto }}">
              <button type="button" class="hapus" data-hapus aria-label="Hapus foto"><i class="fa-solid fa-trash-can"></i></button>
            </div>
          @endforeach
          <label class="tambah upload"><span id="jumlahFoto">＋ Foto</span><input type="file" name="galeri[]" id="galeriFile" accept="image/*" multiple hidden></label>
        </div>

        <div class="tampil">
          <div><strong>Tampilkan di Wahana Unggulan</strong><small>Muncul sebagai kartu di halaman Beranda.</small></div>
          <input type="checkbox" class="switch" name="unggulan" value="1" aria-label="Tampilkan di Wahana Unggulan" @checked($wahana->unggulan)>
        </div>

        <div class="tampil">
          <div><strong>Tampil di website</strong><small>Matikan jika wahana ditutup sementara.</small></div>
          <input type="checkbox" class="switch" id="saklarForm" @checked($wahana->aktif)>
        </div>

        <div class="aksi">
          <button class="btn" name="aksi" value="draf">Simpan Draf</button>
          <button class="btn isi" name="aksi" value="terbit">Terbitkan</button>
        </div>
      </div>
    </section>
    @endif
  </form>

  <form id="form-tambah" method="POST" action="{{ route('admin.wahana.store') }}">@csrf</form>
</div>
@endsection

@push('modal')
<div class="lapisan" id="modal-hapus" role="dialog" aria-modal="true">
  <div class="modal">
    <h2 class="modal__judul">Hapus <span data-nama-hapus>wahana ini</span>?</h2>
    <p class="modal__teks">Semua foto wahana ini ikut terhapus dan tidak bisa dikembalikan.</p>
    <div class="modal__tombol">
      <form method="POST" action="#">
        @csrf
        @method('DELETE')
        <button type="submit" class="tombol tombol--ya">Ya, Hapus</button>
      </form>
      <button type="button" class="tombol tombol--tidak" data-tutup>Batal</button>
    </div>
  </div>
</div>
@endpush

@if ($wahana)
@push('scripts')
<script src="{{ asset('js/admin/kelola-daftar.js') }}"></script>
@endpush
@endif
