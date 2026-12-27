@extends('layouts.pengunjung')
@section('judul', $wahana->nama . ' - Alas Pitu Baturraden')
@section('kelas', 'berfoto')

@php($galeri = collect($wahana->galeri)->filter(fn ($f) => \App\Support\Foto::ada($f)))

@section('konten')
<section class="sampul sampul-kecil" style="background-image:url('{{ $wahana->gambarUrl() }}')">
  <div class="container">
    <a href="{{ route('wahana') }}" class="kembali">← Semua Wahana</a><br>
    <span class="lencana">{{ $wahana->kategori ?: 'Wahana' }}</span>
    <h1>{{ $wahana->nama }}</h1>
    <p>{{ $wahana->deskripsi_singkat }}</p>
  </div>
</section>

<section class="detail">
  <div class="container">
    <div class="detail-kotak">
      <div>
        <h2>Tentang {{ $wahana->nama }}</h2>
        <p class="detail-teks">{{ $wahana->deskripsi ?: $wahana->deskripsi_singkat }}</p><br>
        <a href="{{ route('tiket') }}" class="btn">Pesan Tiket →</a>
      </div>

      <aside class="info-penting">
        <h2>Informasi Penting</h2>
        <dl>
          <dt>Status</dt><dd>{{ $wahana->buka ? 'Buka' : 'Sedang tutup' }}</dd>
          @if ($wahana->jam_operasional)<dt>Jam Operasional</dt><dd>{{ $wahana->jam_operasional }} WIB</dd>@endif
        </dl>
      </aside>

      @if ($galeri->isNotEmpty())
        <div>
          <h2>Galeri</h2>
          <div class="galeri-foto">
            @foreach ($galeri as $foto)<img src="{{ \App\Support\Foto::url($foto) }}" alt="{{ $wahana->nama }}" loading="lazy">@endforeach
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
