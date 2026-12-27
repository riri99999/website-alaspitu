@extends('layouts.admin')

@section('judul', 'Kelola Website')
@section('subjudul', 'Ubah isi halaman company profile Alas Pitu')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin/kelola-beranda.css') }}">
<style>
.halaman-show{--g:#215b3b;--muda:#dce9da;--krem:#fffbee;--abu:#777;--garis:#ccc}
.halaman-show .cms-navigation{margin:33px 0 28px}
.halaman-show>.field__error{margin:0 0 16px;font-size:14px}
.btn{display:inline-block;border:1px solid var(--g);border-radius:30px;background:#fff;color:var(--g);padding:13px 24px;min-width:156px;text-align:center;font-size:14px;cursor:pointer}
.isi{background:var(--g);color:#fff}
.grid{display:grid;grid-template-columns:338px minmax(0,675px);gap:24px;align-items:start}
.kartu{border-radius:8px;box-shadow:0 2px 18px #0000001a;overflow:hidden}
.judul{background:var(--g);color:#fff;padding:16px 28px}
.judul small{display:block}
.badan{padding:24px 30px 40px}
.hint{color:var(--abu);font-size:14px;margin-bottom:20px}
.item{display:flex;align-items:center;gap:12px;border:1px solid var(--g);border-radius:6px;padding:20px 14px;margin-bottom:15px;color:var(--g);font-weight:600;font-size:14px;cursor:grab}
.item.dipilih{background:var(--muda)}
.item a{flex:1}
.tambah{border:1px dashed var(--g);background:none;color:var(--g);font-weight:600;cursor:pointer;border-radius:8px}
.penuh{width:100%;padding:20px}
.switch{appearance:none;width:44px;height:20px;border-radius:20px;background:#bbb;position:relative;cursor:pointer;flex-shrink:0}
.switch::after{content:'';position:absolute;width:14px;height:14px;border-radius:50%;background:#fff;top:3px;left:4px;transition:.2s}
.switch:checked{background:var(--g)}
.switch:checked::after{left:26px}
label.l{display:block;font-size:12px;margin:20px 0 6px}
input[type=text],input[type=time],textarea{width:100%;border:1px solid var(--garis);border-radius:8px;padding:12px 22px;font-size:12px;color:#555}
.dua{display:grid;grid-template-columns:1fr 1fr;gap:30px}
.baris{display:flex;flex-wrap:wrap;gap:10px}
.hari input{position:absolute;opacity:0}
.hari{flex:1;min-width:58px;max-width:80px}
.hari span{display:block;padding:13px 0;text-align:center;border:1px solid var(--g);border-radius:30px;color:var(--g);font-size:14px;cursor:pointer}
.hari input:checked+span{background:var(--g);color:#fff}
.hari input:focus-visible+span{outline:3px solid #e6a817}
.jam{display:flex;align-items:center;background:var(--g);border-radius:30px;padding:4px 10px;color:#fff}
.jam input[type=time]{border:0;background:none;color:#fff;width:110px;padding:6px;color-scheme:dark}
.jam button{background:none;border:0;color:#fff;cursor:pointer}
.baris .tambah{border-radius:30px;padding:9px 24px;font-size:12px}
.sampul{display:flex;align-items:center;gap:20px;border:1px solid #999;border-radius:8px;padding:11px 28px}
.sampul img{width:48px;height:48px;object-fit:cover;border-radius:8px;background:var(--muda)}
.sampul div{flex:1;font-size:12px;color:var(--abu)}
.sampul strong{display:block;font-size:14px;color:var(--g)}
.hapus{background:#fff;border:0;color:#d33;cursor:pointer;border-radius:50%;padding:4px 7px}
.foto{position:relative;width:122px;height:87px;background:var(--muda);border-radius:4px}
.foto img{width:100%;height:100%;object-fit:cover;border-radius:4px}
.foto .hapus{position:absolute;top:8px;right:8px}
.baris .upload{display:grid;place-items:center;width:122px;height:87px;background:var(--krem);border-radius:4px}
.tampil{display:flex;justify-content:space-between;align-items:center;background:var(--krem);border:1px solid #8aa893;border-radius:8px;padding:13px 40px;margin-top:33px;color:var(--g)}
.tampil small{display:block;color:#555;font-size:10px}
.aksi{display:flex;justify-content:flex-end;gap:10px;margin-top:33px}
.aksi .btn{min-width:0;border-radius:6px;padding:9px 14px;font-size:12px}
@media(max-width:1100px){.grid{grid-template-columns:1fr}}
.halaman-show a{text-decoration:none}
.halaman-show .item a{color:inherit}
.halaman-show h3,.halaman-show p{margin:0}
.halaman-show .badan>.hint{margin-bottom:20px}
.halaman-show .aksi .btn{width:auto}
@media(max-width:700px){.dua{grid-template-columns:1fr;gap:0}}
</style>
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
          @foreach ($show->galeri as $foto)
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
<script>
const $ = id => document.getElementById(id);

// Saklar di daftar dan di form selalu sama
$('saklarForm').onchange = e => $('saklarList').checked = e.target.checked;
$('saklarList').onchange = e => $('saklarForm').checked = e.target.checked;

// Hapus jam atau foto galeri
document.addEventListener('click', e => {
  e.target.closest('[data-hapus]')?.parentElement.remove();
});

$('tambahJam').onclick = e => e.currentTarget.insertAdjacentHTML('beforebegin',
  '<div class="jam"><input type="time" name="jam[]" value="09:00"><button type="button" data-hapus aria-label="Hapus jam">✕</button></div>');

$('sampulFile').onchange = e => {
  const f = e.target.files[0];
  if (!f) return;
  $('sampulImg').src = URL.createObjectURL(f);
  $('sampulNama').textContent = f.name;
  $('flagSampul').value = 0;
};
$('hapusSampul').onclick = () => {
  $('sampulImg').removeAttribute('src');
  $('sampulFile').value = '';
  $('sampulNama').textContent = 'Belum ada foto';
  $('flagSampul').value = 1;
};
$('galeriFile').onchange = e => $('jumlahFoto').textContent = e.target.files.length + ' foto dipilih';

// Seret untuk mengubah urutan
let diseret;
$('daftar').addEventListener('dragstart', e => diseret = e.target.closest('.item'));
$('daftar').addEventListener('dragover', e => {
  e.preventDefault();
  const tujuan = e.target.closest('.item');
  if (!diseret || !tujuan || tujuan === diseret) return;
  const r = tujuan.getBoundingClientRect();
  tujuan[e.clientY > r.top + r.height / 2 ? 'after' : 'before'](diseret);
});
</script>
@endpush
@endif
