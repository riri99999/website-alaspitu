<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Website - Jadwal Show</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--g:#215b3b;--muda:#dce9da;--krem:#fffbee;--abu:#777;--garis:#ccc}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;background:#fff;color:#222;display:flex;min-height:100vh}
a{text-decoration:none;color:inherit}
button,input,textarea{font:inherit}
aside{width:298px;flex-shrink:0;background:var(--g);color:#fff;padding:50px 0}
.logo{display:block;width:120px;margin:0 auto 55px}
nav a{display:block;margin:0 28px 17px 0;padding:11px 0 11px 60px;font-size:17px}
nav a.aktif{background:#48795d;border-left:19px solid #fff;padding-left:40px;border-radius:0 14px 14px 0}
nav a.keluar{margin-top:200px}
main{flex:1;padding:48px 49px;min-width:0}
header{display:flex;justify-content:space-between;align-items:center}
header p{color:var(--abu)}
.admin{display:flex;gap:14px;align-items:center;font-weight:600}
.admin img{width:42px;height:42px;border-radius:50%}
.tabs{display:flex;flex-wrap:wrap;gap:10px;margin:18px 0 45px}
.btn{display:inline-block;border:1px solid var(--g);border-radius:30px;background:#fff;color:var(--g);padding:13px 24px;min-width:156px;text-align:center;font-size:14px;cursor:pointer}
.isi{background:var(--g);color:#fff}
.lihat{margin-left:auto;border-radius:10px}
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
.hari span{display:block;width:80px;padding:13px 0;text-align:center;border:1px solid var(--g);border-radius:30px;color:var(--g);font-size:14px;cursor:pointer}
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
.pesan{padding:12px 18px;border-radius:8px;background:var(--muda);margin-bottom:18px}
@media(max-width:1100px){.grid{grid-template-columns:1fr}}
@media(max-width:700px){body{display:block}aside{width:100%}nav a.keluar{margin-top:20px}main{padding:20px}.dua{grid-template-columns:1fr;gap:0}}
</style>
</head>
<body>
<aside>
  <img class="logo" src="{{ asset('images/logo-alaspitu.png') }}" alt="Alas Pitu">
  <nav>
    <a href="#">▦ &nbsp;Dashboard</a>
    <a href="#">🎟 &nbsp;Kelola Tiket</a>
    <a href="#">📋 &nbsp;Konfirmasi Pesanan</a>
    <a href="#">🗒 &nbsp;Laporan Penjualan</a>
    <a href="{{ route('show.index') }}" class="aktif">✎ &nbsp;Kelola Website</a>
    <a href="#" class="keluar">⇥ &nbsp;Keluar</a>
  </nav>
</aside>

<main>
  <header>
    <div><h2>Kelola Website</h2><p>Ubah isi halaman company profile Alas Pitu</p></div>
    <div class="admin"><img src="{{ asset('images/avatar-admin.png') }}" alt="">Admin</div>
  </header>

  <div class="tabs">
    <a href="#" class="btn">Beranda</a>
    <a href="#" class="btn">Tentang Kami</a>
    <a href="#" class="btn">Wahana</a>
    <a href="{{ route('show.index') }}" class="btn isi">Jadwal Show</a>
    <a href="#" class="btn isi lihat">↗ &nbsp;Lihat Tampilan</a>
  </div>

  @if (session('sukses')) <div class="pesan">{{ session('sukses') }}</div> @endif
  @if ($errors->any()) <div class="pesan">{{ $errors->first() }}</div> @endif

  <form class="grid" method="POST" action="{{ route('show.update', $id) }}" enctype="multipart/form-data">
    @csrf
    <section class="kartu">
      <div class="judul"><h3>Daftar Show</h3></div>
      <div class="badan">
        <p class="hint">Seret untuk mengubah urutan. Saklar untuk tampil atau sembunyi.</p>
        <div id="daftar">
          @foreach ($shows as $key => $item)
            <div class="item {{ $key == $id ? 'dipilih' : '' }}" draggable="true">
              ⠿ <a href="{{ route('show.index', ['id' => $key]) }}" draggable="false">{{ $item['nama'] }}</a>
              <input type="hidden" name="urutan[]" value="{{ $key }}">
              <input type="checkbox" class="switch" name="aktif[]" value="{{ $key }}" @checked($item['aktif']) @if($key == $id) id="saklarList" @endif>
            </div>
          @endforeach
        </div>
        <button class="tambah penuh" name="aksi" value="tambah">＋ &nbsp;Tambah Bagian</button>
      </div>
    </section>

    <section class="kartu">
      <div class="judul">
        <h3>Edit Show: {{ $show['nama'] }}</h3>
        <small>Tampil di halaman Event dan halaman detail show</small>
      </div>
      <div class="badan">
        <div class="dua">
          <div><label class="l">Nama Show</label><input type="text" name="nama" value="{{ old('nama', $show['nama']) }}" required></div>
          <div><label class="l">Label</label><input type="text" name="label" value="{{ old('label', $show['label']) }}"></div>
        </div>
        <label class="l">Deskripsi Singkat (Kartu)</label>
        <input type="text" name="singkat" value="{{ old('singkat', $show['singkat']) }}">
        <label class="l">Deskripsi Lengkap</label>
        <textarea name="lengkap" rows="3">{{ old('lengkap', $show['lengkap']) }}</textarea>

        <label class="l">Hari Tayang</label>
        <div class="baris">
          @foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $hari)
            <label class="hari"><input type="checkbox" name="hari[]" value="{{ $hari }}" @checked(in_array($hari, $show['hari']))><span>{{ $hari }}</span></label>
          @endforeach
        </div>

        <label class="l">Jam Tayang (WIB)</label>
        <div class="baris" id="jamList">
          @foreach ($show['jam'] as $jam)
            <div class="jam"><input type="time" name="jam[]" value="{{ $jam }}"><button type="button" data-hapus aria-label="Hapus jam">✕</button></div>
          @endforeach
          <button type="button" class="tambah" id="tambahJam">＋ &nbsp;Tambah Bagian</button>
        </div>

        <div class="dua">
          <div><label class="l">Durasi</label><input type="text" name="durasi" value="{{ old('durasi', $show['durasi']) }}"></div>
          <div><label class="l">Lokasi</label><input type="text" name="lokasi" value="{{ old('lokasi', $show['lokasi']) }}"></div>
        </div>
        <label class="l">Catatan Penting</label>
        <input type="text" name="catatan" value="{{ old('catatan', $show['catatan']) }}">

        <label class="l">Foto Sampul</label>
        <div class="sampul">
          <img id="sampulImg" src="{{ $show['sampul'] ? asset('images/'.$show['sampul']) : '' }}" alt="">
          <div>
            <strong id="sampulNama">{{ $show['sampul'] ?: 'Belum ada foto' }}</strong>
            <input type="file" name="sampul" id="sampulFile" accept="image/*">
          </div>
          <button type="button" class="hapus" id="hapusSampul" aria-label="Hapus sampul">🗑</button>
          <input type="hidden" name="hapus_sampul" id="flagSampul" value="0">
        </div>

        <label class="l">Galeri Pertunjukan</label>
        <div class="baris">
          @foreach ($show['galeri'] as $foto)
            <div class="foto">
              <img src="{{ asset('images/'.$foto) }}" alt="{{ $foto }}">
              <input type="hidden" name="galeri_lama[]" value="{{ $foto }}">
              <button type="button" class="hapus" data-hapus aria-label="Hapus foto">🗑</button>
            </div>
          @endforeach
          <label class="tambah upload"><span id="jumlahFoto">＋ Foto</span><input type="file" name="galeri[]" id="galeriFile" accept="image/*" multiple hidden></label>
        </div>

        <div class="tampil">
          <div><strong>Tampil di website</strong><small>Matikan jika show ditutup sementara.</small></div>
          <input type="checkbox" class="switch" id="saklarForm" @checked($show['aktif'])>
        </div>

        <div class="aksi">
          <button class="btn" name="aksi" value="draf">Simpan Draf</button>
          <button class="btn isi" name="aksi" value="terbit">Terbitkan</button>
        </div>
      </div>
    </section>
  </form>
</main>

<script>
const $ = id => document.getElementById(id);

// Saklar di daftar dan di form selalu sama
$('saklarForm').onchange = e => $('saklarList').checked = e.target.checked;
$('saklarList').onchange = e => $('saklarForm').checked = e.target.checked;

// Hapus jam atau foto galeri
document.addEventListener('click', e => {
  if (e.target.matches('[data-hapus]')) e.target.parentElement.remove();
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
</body>
</html>