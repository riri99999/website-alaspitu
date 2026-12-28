<section class="contact" id="kontak">
  <div class="container">
    <div>
      <h2>{{ \App\Support\Teks::judul($isi['title']) }}</h2>
      @if (! empty($isi['instagram']))
        <a class="contact-item" href="{{ \App\Support\Teks::sosmed($isi['instagram'], 'https://www.instagram.com/') }}" target="_blank" rel="noopener"><span class="social-icon"><img src="{{ asset('images/icon-instagram.png') }}" alt="" width="18"></span> {{ $isi['instagram'] }}</a>
      @endif
      @if (! empty($isi['tiktok']))
        <a class="contact-item" href="{{ \App\Support\Teks::sosmed($isi['tiktok'], 'https://www.tiktok.com/@') }}" target="_blank" rel="noopener"><span class="social-icon"><img src="{{ asset('images/icon-tiktok.png') }}" alt="" width="18"></span> {{ $isi['tiktok'] }}</a>
      @endif
      @if ($wa = \App\Support\Teks::wa($isi['whatsapp'] ?? ''))
        <a class="contact-item" href="{{ $wa }}" target="_blank" rel="noopener"><span class="social-icon"><img src="{{ asset('images/icon-whatsapp.svg') }}" alt="" width="18"></span> {{ $isi['whatsapp'] }}</a>
      @endif
      @if (! empty($isi['address']))
        <a class="contact-item" href="{{ \App\Support\Teks::link($isi['maps_url'] ?? '') }}" target="_blank" rel="noopener"><span class="social-icon"><img src="{{ asset('images/icon-location.png') }}" alt="" width="18"></span> {{ $isi['address'] }}</a>
      @endif
    </div>
    <div class="map">
      <iframe src="https://www.google.com/maps?q=Alas+Pitu+Baturraden&output=embed" title="Peta Alas Pitu" loading="lazy" allowfullscreen></iframe>
    </div>
  </div>
</section>
