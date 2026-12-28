{{-- Bagian yang ditambah admin lewat tombol "Tambah Bagian". $jenis: hero, about, gallery, wahana, faq, cta, content --}}
@php
    $gambar = \App\Support\Foto::url($isi['image'] ?? null);
    $tombol = $isi['button_text'] ?? null;
@endphp
<section class="tambahan">
  <div class="container">
    @if ($jenis === 'cta')
      <div class="ajakan">
        <h2>{{ \App\Support\Teks::judul($isi['title'] ?? '') }}</h2>
        <p class="teks">{{ $isi['description'] ?? '' }}</p>
        @if ($tombol)<a href="{{ \App\Support\Teks::link($isi['button_url'] ?? '') }}" class="btn">{{ $tombol }} →</a>@endif
      </div>
    @elseif ($jenis === 'faq')
      <h2>{{ \App\Support\Teks::judul($isi['title'] ?? '') }}</h2>
      <details class="tanya">
        <summary>{{ $isi['question'] ?? '' }}</summary>
        <p class="teks">{{ $isi['answer'] ?? '' }}</p>
      </details>
    @elseif ($jenis === 'gallery')
      <h2>{{ \App\Support\Teks::judul($isi['title'] ?? '') }}</h2>
      <p class="teks">{{ $isi['description'] ?? '' }}</p>
      <div class="galeri-foto">
        @foreach ((array) ($isi['gallery_images'] ?? []) as $foto)
          @if (\App\Support\Foto::ada($foto))<img src="{{ \App\Support\Foto::url($foto) }}" alt="" loading="lazy">@endif
        @endforeach
      </div>
    @else
      <div @class(['tambahan-dua' => $gambar])>
        <div>
          <h2>{{ \App\Support\Teks::judul($isi['title'] ?? '') }}</h2>
          <p class="teks">{{ $isi['description'] ?? '' }}</p>
          @if (! empty($isi['item_name']))<h3>{{ $isi['item_name'] }}</h3>@endif
          @if (! empty($isi['item_description']))<p class="teks">{{ $isi['item_description'] }}</p>@endif
          @if ($tombol)<a href="{{ \App\Support\Teks::link($isi['button_url'] ?? '') }}" class="btn">{{ $tombol }} →</a>@endif
        </div>
        @if ($gambar)<img src="{{ $gambar }}" alt="{{ $isi['title'] ?? '' }}">@endif
      </div>
    @endif
  </div>
</section>
