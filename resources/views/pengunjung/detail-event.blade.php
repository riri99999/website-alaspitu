@extends('layouts.pengunjung')
@section('judul', $show->nama_event . ' - Alas Pitu Baturraden')
@section('menu', 'event')
@section('kelas', 'berfoto')

@php
    $terdekat = $show->tanggalTerdekat();
    $galeri = $show->galeri->pluck('foto')->filter(fn ($f) => \App\Support\Foto::ada($f));
@endphp

@section('konten')
<section class="sampul sampul-kecil" style="background-image:url('{{ $show->gambarUrl() }}')">
  <div class="container">
    <a href="{{ route('event') }}" class="kembali">← Kembali</a><br>
    <span class="lencana">{{ $show->label ?: 'Show' }}</span>
    <h1>{{ $show->nama_event }}</h1>
    <p>{{ $show->deskripsi_singkat }}</p>
    <div class="info-baris">
      @foreach ($show->jadwalRingkas() as $hari => $jam)
        <span>{{ $hari }} · {{ implode(', ', $jam) }} WIB</span>
      @endforeach
    </div>
  </div>
</section>

<section class="detail">
  <div class="container">
    <div class="detail-kotak">
      <div>
        <h2>Tentang {{ $show->nama_event }}</h2>
        <p class="detail-teks">{{ $show->deskripsi }}</p>
      </div>

      @if ($show->durasi || $show->lokasi || $show->catatan)
        <aside class="info-penting">
          <h2>Informasi Penting</h2>
          <dl>
            @foreach (['Durasi Pertunjukan' => $show->durasi, 'Lokasi' => $show->lokasi, 'Catatan' => $show->catatan] as $nama => $nilai)
              @if ($nilai)<dt>{{ $nama }}</dt><dd>{{ $nilai }}</dd>@endif
            @endforeach
          </dl>
        </aside>
      @endif

      <div>
        <h2>Jadwal Show</h2>
        @if ($terdekat)
          <p>Jangan lewatkan pertunjukan ini!</p>
          <div class="tanggal">
            @foreach (array_keys($terdekat) as $tanggal)
              <button type="button" data-tanggal="{{ $tanggal }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('D, d M') }}</button>
            @endforeach
          </div>
          @foreach ($terdekat as $tanggal => $jam)
            <div class="jam" data-jam="{{ $tanggal }}" @if (! $loop->first) hidden @endif>
              @foreach ($jam as $j)<span>{{ $j }} WIB</span>@endforeach
            </div>
          @endforeach
        @else
          <p>Jadwal menyusul.</p><br>
        @endif
        <a href="{{ route('tiket') }}" class="btn">Pesan Tiket →</a>
      </div>

      @if ($galeri->isNotEmpty())
        <div>
          <h2>Galeri Pertunjukan</h2>
          <div class="galeri-foto">
            @foreach ($galeri as $foto)<img src="{{ \App\Support\Foto::url($foto) }}" alt="{{ $show->nama_event }}" loading="lazy">@endforeach
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
// Klik tanggal → tampilkan jam tayang tanggal itu
const tombol = document.querySelectorAll('[data-tanggal]');
tombol.forEach(t => t.onclick = () => {
  tombol.forEach(x => x.setAttribute('aria-pressed', x === t));
  document.querySelectorAll('[data-jam]').forEach(j => j.hidden = j.dataset.jam !== t.dataset.tanggal);
});
</script>
@endpush
