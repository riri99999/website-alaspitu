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
  @include('admin.kelola-beranda.tabs', ['activePage' => 'jadwal-show'])

  @if ($errors->any())
    <p class="field__error">{{ $errors->first() }}</p>
  @endif

  <form class="grid" method="POST" action="{{ $show ? route('admin.show.update', $show) : '#' }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <section class="kartu">
      <div class="judul"><h3>Daftar Show</h3></div>
      <div class="badan">
        <p class="hint">Seret untuk mengubah urutan. Saklar untuk tampil atau sembunyi.</p>
        <div id="daftar">
          @foreach ($shows as $item)
            <div class="item {{ $item->is($show) ? 'dipilih' : '' }}" draggable="true">
              ⠿ <a href="{{ route('admin.show.index', ['id' => $item->id]) }}" draggable="false">{{ $item->nama_event }}</a>
              <input type="hidden" name="urutan[]" value="{{ $item->id }}">
              <input type="checkbox" class="switch" name="aktif[]" value="{{ $item->id }}" @checked($item->aktif) @if ($item->is($show)) id="saklarList" @endif>
              <button type="button" class="hapus" aria-label="Hapus {{ $item->nama_event }}" data-buka="#modal-hapus"
                      data-hapus-url="{{ route('admin.show.destroy', $item) }}" data-hapus-nama="{{ $item->nama_event }}"><i class="fa-solid fa-trash-can"></i></button>
            </div>
          @endforeach
        </div>
        <button class="tambah penuh" form="form-tambah">＋ &nbsp;Tambah Bagian</button>
      </div>
    </section>

    @if ($show)
    <section class="kartu">
      <div class="judul">
        <h3>Edit Show: {{ $show->nama_event }}</h3>
        <small>Tampil di halaman Event dan halaman detail show</small>
      </div>
      <div class="badan">
        <div class="dua">
          <div><label class="l">Nama Show</label><input type="text" name="nama_event" value="{{ old('nama_event', $show->nama_event) }}" required></div>
          <div><label class="l">Label</label><input type="text" name="label" value="{{ old('label', $show->label) }}"></div>
        </div>
        <label class="l">Deskripsi Singkat (Kartu)</label>
        <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $show->deskripsi_singkat) }}">
        <label class="l">Deskripsi Lengkap</label>
        <textarea name="deskripsi" rows="3">{{ old('deskripsi', $show->deskripsi) }}</textarea>

        <label class="l">Hari Tayang</label>
        <div class="baris">
          @foreach (\App\Models\Event::HARI as $hari)
            <label class="hari"><input type="checkbox" name="hari[]" value="{{ $hari }}" @checked(in_array($hari, old('hari', $show->hariTayang())))><span>{{ $hari }}</span></label>
          @endforeach
        </div>

        <label class="l">Jam Tayang (WIB)</label>
        <div class="baris" id="jamList">
          @foreach (old('jam', $show->jadwalSesi->map(fn ($s) => substr($s->jam, 0, 5))->all()) as $jam)
            <div class="jam"><input type="time" name="jam[]" value="{{ $jam }}"><button type="button" data-hapus aria-label="Hapus jam">✕</button></div>
          @endforeach
          <button type="button" class="tambah" id="tambahJam">＋ &nbsp;Tambah Bagian</button>
        </div>

        <div class="dua">
          <div><label class="l">Durasi</label><input type="text" name="durasi" value="{{ old('durasi', $show->durasi) }}"></div>
          <div><label class="l">Lokasi</label><input type="text" name="lokasi" value="{{ old('lokasi', $show->lokasi) }}"></div>
        </div>
        <label class="l">Catatan Penting</label>
        <input type="text" name="catatan" value="{{ old('catatan', $show->catatan) }}">

        <label class="l">Foto Sampul</label>
        <div class="sampul">
          <img id="sampulImg" src="{{ $show->gambar ? asset($show->gambar) : '' }}" alt="">
          <div>
            <strong id="sampulNama">{{ $show->gambar ? basename($show->gambar) : 'Belum ada foto' }}</strong>
            <input type="file" name="sampul" id="sampulFile" accept="image/*">
          </div>
          <button type="button" class="hapus" id="hapusSampul" aria-label="Hapus sampul"><i class="fa-solid fa-trash-can"></i></button>
          <input type="hidden" name="hapus_sampul" id="flagSampul" value="0">
        </div>

        <label class="l">Galeri Pertunjukan</label>
        <div class="baris">
          @foreach ($show->galeri->filter(fn ($f) => \App\Support\Foto::ada($f->foto)) as $foto)
            <div class="foto">
              <img src="{{ asset($foto->foto) }}" alt="" onerror="this.remove()">
              <input type="hidden" name="galeri_lama[]" value="{{ $foto->id }}">
              <button type="button" class="hapus" data-hapus aria-label="Hapus foto"><i class="fa-solid fa-trash-can"></i></button>
            </div>
          @endforeach
          <label class="tambah upload"><span id="jumlahFoto">＋ Foto</span><input type="file" name="galeri[]" id="galeriFile" accept="image/*" multiple hidden></label>
        </div>

        <div class="tampil">
          <div><strong>Tampil di website</strong><small>Matikan jika show ditutup sementara.</small></div>
          <input type="checkbox" class="switch" id="saklarForm" @checked($show->aktif)>
        </div>

        <div class="aksi">
          <button class="btn" name="aksi" value="draf">Simpan Draf</button>
          <button class="btn isi" name="aksi" value="terbit">Terbitkan</button>
        </div>
      </div>
    </section>
    @endif
  </form>

  <form id="form-tambah" method="POST" action="{{ route('admin.show.store') }}">@csrf</form>
</div>
@endsection

@push('modal')
<div class="lapisan" id="modal-hapus" role="dialog" aria-modal="true">
  <div class="modal">
    <h2 class="modal__judul">Hapus <span data-nama-hapus>show ini</span>?</h2>
    <p class="modal__teks">Jadwal dan galeri show ini ikut terhapus dan tidak bisa dikembalikan.</p>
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

@if ($show)
@push('scripts')
<script src="{{ asset('js/admin/kelola-daftar.js') }}"></script>
@endpush
@endif
