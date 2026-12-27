@extends('layouts.pengunjung')
@section('judul', 'Wahana - Alas Pitu Baturraden')
@section('kelas', 'berfoto')

@section('konten')
<section class="sampul" style="background-image:url('{{ asset('images/hero-alas-pitu.webp') }}')">
  <div class="container">
    <span class="sampul-label">Wahana</span>
    <h1>Pilih Keseruanmu di Alas Pitu</h1>
    <p>Dari satwa, pertunjukan, sampai wisata air. Semuanya ada di satu kawasan.</p>
    <a href="#daftar" class="btn btn-hijau">Lihat Wahana →</a>
  </div>
</section>

<section class="daftar" id="daftar">
  <div class="container">
    <div class="daftar-judul">
      <h2>Daftar Wahana</h2>
      <p>Klik wahana untuk melihat informasi lengkapnya</p>
    </div>
    @if ($daftar->isEmpty())
      <p class="kosong">Belum ada wahana yang ditampilkan. Cek lagi nanti, ya!</p>
    @endif
    <div class="kartu-grid">
      @foreach ($daftar as $wahana)
        <article class="kartu">
          <img src="{{ $wahana->gambarUrl() }}" alt="{{ $wahana->nama }}">
          <div class="kartu-isi">
            @if ($wahana->kategori)<span class="lencana-kecil">{{ $wahana->kategori }}</span>@endif
            <h3>{{ $wahana->nama }}</h3>
            <p>{{ $wahana->deskripsi_singkat }}</p>
            <div class="kartu-bawah">
              <div class="jadwal-kartu">
                <strong>{{ $wahana->buka ? 'Buka' : 'Sedang tutup' }}</strong>
                @if ($wahana->buka && $wahana->jam_operasional){{ $wahana->jam_operasional }} WIB @endif
              </div>
              <a href="{{ route('wahana.detail', $wahana->id) }}" class="btn">Selengkapnya →</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endsection
