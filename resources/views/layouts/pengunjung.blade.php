{{-- Kerangka halaman pengunjung: menu di atas dan footer. Butuh @section('judul') dan @section('konten').
     @section('menu', 'beranda|tentang|event|tiket') menandai menu yang aktif. @section('kelas', 'berfoto') untuk halaman berfoto besar. --}}
@php
    $kontak = \App\Models\BerandaKonten::kontak();
    $instagram = \App\Support\Teks::sosmed($kontak['instagram'] ?? '', 'https://www.instagram.com/');
    $tiktok = \App\Support\Teks::sosmed($kontak['tiktok'] ?? '', 'https://www.tiktok.com/@');
    $lokasi = \App\Support\Teks::link($kontak['maps_url'] ?? '');
    $menu = trim($__env->yieldContent('menu'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/pengunjung.css') }}">
</head>
<body class="@yield('kelas')">

<header class="navbar">
  <div class="container">
    <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="Alas Pitu"></a>
    <nav class="nav-menu">
      <a href="{{ url('/') }}" @class(['active' => $menu === 'beranda'])>Beranda</a>
      <a href="{{ route('tentang') }}" @class(['active' => $menu === 'tentang'])>Tentang Kami</a>
      <a href="{{ route('event') }}" @class(['active' => $menu === 'event'])>Jadwal Show</a>
      <a href="{{ route('tiket') }}" @class(['active' => $menu === 'tiket'])>Tiket</a>
    </nav>
    @auth
      <details class="akun">
        <summary class="btn-akun">
          <img class="avatar" src="{{ auth()->user()->foto_profil ? route('profile.photo') : asset('images/avatar-user.jpg') }}" alt="">
          {{ auth()->user()->nama ?? 'Akun' }}
        </summary>
        <div class="akun-menu">
          <a href="{{ route('profile.index') }}">Profil Saya</a>
          <a href="{{ route('pemesanan.riwayat') }}">Riwayat Pesanan</a>
          <a href="{{ route('ulasan.tulis') }}">Beri Rating</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
          </form>
        </div>
      </details>
    @else
      <a href="{{ route('login') }}" class="btn-akun"><img src="{{ asset('images/icon-user.png') }}" alt="" width="16" height="16"> Akun</a>
    @endauth
  </div>
</header>

@if (session('success'))
  <p class="pesan-sukses">{{ session('success') }}</p>
@endif

@yield('konten')

<footer>
  <div class="container">
    <div class="footer-top">
      <a href="{{ url('/') }}" class="footer-logo"><img src="{{ asset('images/logo.png') }}" alt="Alas Pitu"></a>
      <p>Ajak keluargamu dan teman-temanmu berkunjung ke Alas Pitu Baturraden hari ini!</p>
      <div class="footer-col">
        <h5><a href="{{ url('/') }}">Beranda</a></h5>
        <a href="{{ route('event') }}">Event</a>
        <a href="{{ route('wahana') }}">Wahana</a>
        <a href="{{ url('/') }}#kontak">Kontak</a>
      </div>
      <div class="footer-col">
        <h5>Tentang Kami</h5>
        <a href="{{ route('tentang') }}">Tentang Alas Pitu</a>
        <a href="{{ route('ulasan') }}">Ulasan Pengunjung</a>
      </div>
      <div class="footer-col">
        <h5>Follow Us</h5>
        <div class="footer-social">
          <a href="{{ $instagram }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram"></a>
          <a href="{{ $tiktok }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok"></a>
          <a href="{{ $lokasi }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-location.png') }}" alt="Lokasi"></a>
          @include('pengunjung.ikon-wa')
        </div>
      </div>
    </div>
    <p class="copyright">Copyright © {{ date('Y') }}</p>
  </div>
</footer>

@include('pengunjung.tombol-wa')
@stack('scripts')
</body>
</html>
