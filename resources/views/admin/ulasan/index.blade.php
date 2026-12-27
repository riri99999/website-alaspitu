@extends('layouts.admin')

@section('judul', 'Kelola Website')
@section('subjudul', 'Ubah isi halaman company profile Alas Pitu')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin/kelola-beranda.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/kelola-daftar.css') }}">
<style>
.halaman-show .ulasan-baris{display:flex;justify-content:space-between;align-items:center;gap:24px;padding:18px 0;border-bottom:1px solid var(--garis)}
.halaman-show .ulasan-baris:last-of-type{border-bottom:0}
.halaman-show .ulasan-baris.sembunyi>div{opacity:.5}
.halaman-show .ulasan-baris p{font-size:13px;margin-top:6px;white-space:pre-line;overflow-wrap:anywhere}
.halaman-show .ulasan-baris small{color:#777;font-size:11px}
.halaman-show .bintang{color:#f5b900;letter-spacing:2px}
</style>
@endpush

@section('konten')
<div class="halaman-show">
  @include('admin.kelola-beranda.tabs', ['activePage' => 'ulasan'])

  <section class="kartu">
    <div class="judul">
      <h3>Ulasan Pengunjung</h3>
      <small>{{ $jumlah ? 'Rata-rata ' . number_format($rataRata, 1, ',', '.') . " dari {$jumlah} ulasan yang tampil" : 'Belum ada ulasan yang tampil' }}</small>
    </div>
    <div class="badan">
      <p class="hint">Matikan saklar untuk menyembunyikan ulasan yang tidak pantas.</p>
      @forelse ($daftar as $ulasan)
        <div class="ulasan-baris {{ $ulasan->tampil ? '' : 'sembunyi' }}">
          <div>
            <strong>{{ $ulasan->user->nama }}</strong> <span class="bintang" role="img" aria-label="{{ $ulasan->rating }} dari 5 bintang">{{ str_repeat('★', $ulasan->rating) }}</span><br>
            <small>{{ $ulasan->user->email }} · {{ $ulasan->updated_at->format('d/m/Y') }}</small>
            @if ($ulasan->komentar)<p>{{ $ulasan->komentar }}</p>@endif
          </div>
          <form method="POST" action="{{ route('admin.ulasan.update', $ulasan) }}">
            @csrf
            @method('PATCH')
            <input type="checkbox" class="switch" aria-label="Tampilkan ulasan {{ $ulasan->user->nama }}" @checked($ulasan->tampil) onchange="this.form.submit()">
          </form>
        </div>
      @empty
        <p>Belum ada ulasan dari pengunjung.</p>
      @endforelse
      {{ $daftar->links('admin.partials.paginasi') }}
    </div>
  </section>
</div>
@endsection
