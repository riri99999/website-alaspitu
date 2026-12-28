{{-- Kerangka halaman error (404, 500, dan lainnya).
     Sengaja tidak mengambil data dari database, supaya tetap tampil saat database bermasalah. --}}
@php
    $diAdmin = request()->is('admin', 'admin/*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>@yield('judul') - Alas Pitu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/error.css') }}">
</head>
<body>

<header>
  <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="Alas Pitu"></a>
</header>

<main>
  <div class="teks">
    <p class="kode">@yield('kode')</p>
    <h1>@yield('judul')</h1>
    <p class="pesan">@yield('pesan')</p>
    <div class="tombol">
      @hasSection('tombol')
        @yield('tombol')
      @elseif ($diAdmin)
        <a class="btn" href="{{ url('/admin/dashboard') }}">Kembali ke Dashboard</a>
      @else
        <a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a>
        <a class="btn btn-garis" href="{{ url('/tiket') }}">Lihat Tiket</a>
      @endif
    </div>
  </div>
  <img class="foto" src="{{ asset('images/' . trim($__env->yieldContent('foto', 'tiket-regular.jpg'))) }}" alt="@yield('alt', 'Gerbang wisata Alas Pitu')">
</main>

</body>
</html>
