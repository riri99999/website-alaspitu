{{-- Kartunya dari Kelola Website → Wahana yang saklar "Wahana Unggulan"-nya menyala --}}
@php($unggulan = \App\Models\Wahana::tampil()->where('unggulan', true)->get())
@if ($unggulan->isNotEmpty())
<section class="event" id="wahana">
  <div class="container">
    <div class="event-head">
      <h2>{{ \App\Support\Teks::judul($isi['title']) }}</h2>
      <h3>{{ $isi['description'] }}</h3>
    </div>
    <div class="event-grid">
      @foreach ($unggulan as $wahana)
        <article class="event-card">
          <img src="{{ $wahana->gambarUrl() }}" alt="{{ $wahana->nama }}">
          <div class="event-info">
            <div><h4>{{ $wahana->nama }}</h4><p>{{ $wahana->deskripsi_singkat }}</p></div>
            <a href="{{ route('wahana.detail', $wahana->id) }}" class="btn btn-sm">Selengkapnya →</a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif
