@php($sosmed = \App\Models\BerandaKonten::kontak())
<section class="hero">
  <div class="container">
    <div>
      <h1>{{ \App\Support\Teks::judul($isi['title']) }}</h1>
      <p>{{ $isi['description'] }}</p>
      <a href="{{ route('tentang') }}" class="btn">Kenali Alas Pitu <span>→</span></a>
      <div class="socials">
        <a href="{{ \App\Support\Teks::sosmed($sosmed['instagram'] ?? '', 'https://www.instagram.com/') }}" target="_blank" rel="noopener" class="social-icon"><img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram" width="18"></a>
        <a href="{{ \App\Support\Teks::sosmed($sosmed['tiktok'] ?? '', 'https://www.tiktok.com/@') }}" target="_blank" rel="noopener" class="social-icon"><img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok" width="18"></a>
        <a href="{{ \App\Support\Teks::link($sosmed['maps_url'] ?? '') }}" target="_blank" rel="noopener" class="social-icon"><img src="{{ asset('images/icon-location.png') }}" alt="Lokasi" width="18"></a>
      </div>
    </div>
    <div class="hero-img">
      <img src="{{ \App\Support\Foto::url($isi['hero_image'], 'images/hero.jpg') }}" alt="{{ $isi['image_description'] }}">
      <div class="review-card">
        <div class="top">15K reviews on <span>★★★★★</span></div>
        <div class="bottom">
          <img src="{{ asset('images/icon-forward.png') }}" alt="" width="18" height="18">
          <span>4.9</span>
          <div class="avatars">
            @foreach (range(1, 4) as $n)
              <img src="{{ asset("images/avatar-{$n}.jpg") }}" alt="">
            @endforeach
            <span class="more">15K</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
