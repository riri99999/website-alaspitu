<section class="visi">
  <div class="container">
    <div class="visi-head">
      <h2 class="title-underline">Visi &amp; Misi</h2>
      <p>{{ $isi['vision'] }}</p>
    </div>
    <div class="visi-cards">
      @foreach ((array) $isi['missions'] as $misi)
        {{-- Misi lama tersimpan sebagai teks saja, tanpa judul --}}
        @php($misi = is_array($misi) ? $misi : ['text' => $misi])
        @continue(empty($misi['title']) && empty($misi['text']))
        <div class="visi-card">
          <img class="icon" src="{{ asset('images/icon-award.png') }}" alt="">
          @if (! empty($misi['title']))<h3>{{ $misi['title'] }}</h3>@endif
          <p>{{ $misi['text'] ?? '' }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
