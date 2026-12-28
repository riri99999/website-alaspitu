@extends('layouts.pengunjung')
@section('judul', 'Tiket - Alas Pitu Baturraden')
@section('menu', 'tiket')
@section('kelas', 'berfoto')

@section('konten')
<section class="sampul" style="background-image:url('{{ asset('images/hero-alas-pitu.webp') }}')">
  <div class="container">
    <span class="sampul-label">Tiket</span>
    <h1>Saatnya Liburan Seru di Alas Pitu!</h1>
    <p>Rencanakan pengalaman liburanmu dengan mudah. Dapatkan tiket masuk Alas Pitu Baturraden dan nikmati berbagai wahana dan keindahan alam.</p>
    <a href="#pilihan" class="btn btn-hijau">Lihat Pilihan Tiket →</a>
  </div>
</section>

<section class="daftar" id="pilihan">
  <div class="container">
    <div class="daftar-judul">
      <h2>Pilihan Tiket</h2>
      <p>Pilih tiket untuk kesenanganmu. Datang rombongan lebih hemat:
        {{ collect(\App\Models\Pesanan::DISKON_ROMBONGAN)->reverse()->map(fn ($persen, $minimal) => "mulai {$minimal} orang diskon {$persen}%")->implode(', ') }}.</p>
    </div>
    @if ($tikets->isEmpty())
      <p class="kosong">Tiket belum tersedia. Cek lagi nanti, ya!</p>
    @endif
    <div class="kartu-grid">
      @foreach ($tikets as $tiket)
        {{-- Deskripsi yang dipisah koma ditampilkan sebagai daftar fasilitas --}}
        @php($fasilitas = array_filter(array_map('trim', explode(',', $tiket->deskripsi))))
        <article class="kartu">
          <img src="{{ asset($tiket->isPremium() ? 'images/tiket-regular.jpg' : 'images/event-waterpark.jpg') }}" alt="{{ $tiket->nama_tiket }}">
          <div class="kartu-isi">
            <h3>{{ $tiket->nama_tiket }}</h3>
            <div class="harga">{{ $tiket->harga_rupiah }}</div>
            @if (count($fasilitas) > 2)
              <ul class="fasilitas">
                @foreach ($fasilitas as $f)<li>{{ $f }}</li>@endforeach
              </ul>
            @else
              <p>{{ $tiket->deskripsi }}</p><br>
            @endif
            <a href="{{ route('pemesanan.create', ['tiket' => $tiket->id]) }}" class="btn btn-penuh">Beli Sekarang →</a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endsection
