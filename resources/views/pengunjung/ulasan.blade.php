@extends('layouts.pengunjung')
@section('judul', 'Ulasan Pengunjung - Alas Pitu Baturraden')

@section('konten')
<section class="daftar halaman-ulasan">
  <div class="container">
    <div class="daftar-judul">
      <h2>Ulasan Pengunjung</h2>
      <p>Cerita dan rating dari mereka yang sudah mengenal Alas Pitu</p>
    </div>

    <div class="ulasan-atas">
      <div class="ulasan-kotak">
        <h2>Rating Alas Pitu</h2>
        <div class="ulasan-angka">
          <strong>{{ $jumlah ? number_format($rataRata, 1, ',', '.') : '-' }}</strong>
          <div>
            @php($penuh = (int) round($rataRata))
            <div class="stars" aria-hidden="true">{{ str_repeat('★', $penuh) }}<i>{{ str_repeat('★', 5 - $penuh) }}</i></div>
            {{ $jumlah ? "dari {$jumlah} ulasan" : 'Belum ada ulasan' }}
          </div>
        </div>
        @foreach (range(5, 1) as $bintang)
          @php($n = (int) ($perBintang[$bintang] ?? 0))
          <div class="ulasan-batang"><span>{{ $bintang }} ★</span><i><b style="width:{{ $jumlah ? round($n / $jumlah * 100) : 0 }}%"></b></i><span>{{ $n }}</span></div>
        @endforeach
      </div>

      <div class="ulasan-kotak" id="tulis">
        @auth('web')
          <h2>{{ $punyaSaya ? 'Ubah ulasanmu' : 'Beri rating' }}</h2>
          <form method="POST" action="{{ route('ulasan.store') }}">
            @csrf
            <fieldset class="pilih-bintang" aria-label="Rating">
              @foreach (range(5, 1) as $bintang)
                <input type="radio" name="rating" id="bintang{{ $bintang }}" value="{{ $bintang }}" required @checked((int) old('rating', $punyaSaya?->rating) === $bintang)>
                <label for="bintang{{ $bintang }}" title="{{ $bintang }} bintang" aria-label="{{ $bintang }} bintang">★</label>
              @endforeach
            </fieldset>
            <textarea name="komentar" rows="4" maxlength="500" placeholder="Ceritakan pengalamanmu (opsional)" aria-label="Ulasan">{{ old('komentar', $punyaSaya?->komentar) }}</textarea>
            @error('rating')<p class="ulasan-salah">{{ $message }}</p>@enderror
            @error('komentar')<p class="ulasan-salah">{{ $message }}</p>@enderror
            <small>Ditampilkan dengan nama akunmu: {{ auth('web')->user()->nama }}</small>
            @if ($punyaSaya && ! $punyaSaya->tampil)
              <small>Ulasanmu sedang disembunyikan admin.</small>
            @endif
            <button type="submit" class="btn">{{ $punyaSaya ? 'Simpan Perubahan' : 'Kirim Ulasan' }}</button>
          </form>
        @else
          <h2>Pernah ke Alas Pitu?</h2>
          <p>Masuk ke akunmu untuk memberi rating dan ulasan.</p>
          <a href="{{ route('ulasan.tulis') }}" class="btn">Beri Rating →</a>
        @endauth
      </div>
    </div>

    <div class="ulasan-daftar">
      @foreach ($daftar as $ulasan)
        <article class="ulasan-item">
          <header>
            <span class="ulasan-huruf" aria-hidden="true">{{ mb_strtoupper(mb_substr($ulasan->user->nama, 0, 1)) }}</span>
            <div>
              <h3>{{ $ulasan->user->nama }}</h3>
              <small>{{ $ulasan->updated_at->locale('id')->translatedFormat('d F Y') }}</small>
            </div>
          </header>
          <div class="stars" role="img" aria-label="{{ $ulasan->rating }} dari 5 bintang">{{ str_repeat('★', $ulasan->rating) }}<i>{{ str_repeat('★', 5 - $ulasan->rating) }}</i></div>
          @if ($ulasan->komentar)<p>{{ $ulasan->komentar }}</p>@endif
        </article>
      @endforeach
    </div>

    @if ($daftar->hasPages())
      <nav class="ulasan-halaman" aria-label="Halaman ulasan">
        @if ($daftar->previousPageUrl())<a href="{{ $daftar->previousPageUrl() }}">← Lebih baru</a>@endif
        @if ($daftar->nextPageUrl())<a href="{{ $daftar->nextPageUrl() }}">Lebih lama →</a>@endif
      </nav>
    @endif
  </div>
</section>
@endsection
