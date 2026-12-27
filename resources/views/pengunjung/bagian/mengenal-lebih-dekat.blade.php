{{-- Di Beranda berlatar hijau, di Tentang Kami polos --}}
<section class="{{ isset($halamanTentang) ? 'intro' : 'about' }}" id="tentang">
  <div class="container">
    <div>
      @if (isset($halamanTentang))
        <h1>{{ \App\Support\Teks::judul($isi['title']) }}</h1>
      @else
        <h2>{{ \App\Support\Teks::judul($isi['title']) }}</h2>
      @endif
      <p>{{ $isi['description'] }}</p>
    </div>
    <img src="{{ \App\Support\Foto::url($isi['image'], 'images/tentang (2).jpg') }}" alt="{{ $isi['image_description'] }}">
  </div>
</section>
