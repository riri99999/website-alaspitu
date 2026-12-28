@extends('layouts.pengunjung')
@section('judul', 'Jadwal Show & Event - Alas Pitu Baturraden')
@section('menu', 'event')
@section('kelas', 'berfoto')

@section('konten')
<section class="sampul" style="background-image:url('{{ asset('images/hero-alas-pitu.webp') }}')">
  <div class="container">
    <span class="sampul-label">Event &amp; Activities</span>
    <h1>Temukan Keseruan di Alas Pitu</h1>
    <p>Alas Pitu Baturraden hadir sebagai destinasi wisata alam bagi siapa saja yang ingin menikmati suasana hijau, udara sejuk, dan momen kebersamaan.</p>
    <a href="#jadwal" class="btn btn-hijau">Lihat Jadwal →</a>
  </div>
</section>

<section class="daftar" id="jadwal">
  <div class="container">
    <div class="daftar-judul">
      <h2>Jadwal Show &amp; Event</h2>
      <p>Jangan lewatkan pertunjukan menarik di Alas Pitu!</p>
    </div>
    @if ($shows->isEmpty())
      <p class="kosong">Belum ada jadwal show. Cek lagi nanti, ya!</p>
    @endif
    <div class="kartu-grid">
      @foreach ($shows as $show)
        <article class="kartu">
          <img src="{{ $show->gambarUrl() }}" alt="{{ $show->nama_event }}">
          <div class="kartu-isi">
            <h3>{{ $show->nama_event }}</h3>
            <p>{{ $show->deskripsi_singkat ?: Str::limit($show->deskripsi, 110) }}</p>
            <div class="kartu-bawah">
              <div class="jadwal-kartu">
                @forelse ($show->jadwalRingkas() as $hari => $jam)
                  <strong>{{ $hari }}</strong>
                  {{ implode(' | ', array_map(fn ($j) => "{$j} WIB", $jam)) }}
                @empty
                  Jadwal menyusul
                @endforelse
              </div>
              <a href="{{ route('event.detail', $show->id) }}" class="btn">Selengkapnya →</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endsection
