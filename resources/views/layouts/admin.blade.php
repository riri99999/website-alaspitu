<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul_tab', View::yieldContent('judul', 'Admin')) · Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
@php
    $admin = auth('admin')->user();
    $namaAdmin = $admin->nama ?? $admin->name ?? 'Admin';

    $menu = [
        ['label' => 'Dashboard',          'ikon' => 'dashboard',  'route' => 'admin.dashboard',     'aktif' => 'admin.dashboard'],
        ['label' => 'Kelola Tiket',       'ikon' => 'tiket',      'route' => 'admin.tiket.index',   'aktif' => 'admin.tiket.*'],
        ['label' => 'Konfirmasi Pesanan', 'ikon' => 'konfirmasi', 'route' => 'admin.pesanan.index', 'aktif' => 'admin.pesanan.*'],
        ['label' => 'Riwayat Pesanan',    'ikon' => 'riwayat',    'route' => 'admin.riwayat.index', 'aktif' => 'admin.riwayat.*'],
        ['label' => 'Laporan Penjualan',  'ikon' => 'laporan',    'route' => 'admin.laporan.index', 'aktif' => 'admin.laporan.*'],
        ['label' => 'Kelola Website',     'ikon' => 'website',    'route' => 'admin.beranda.index', 'aktif' => ['admin.beranda.*', 'admin.show.*', 'admin.wahana.*', 'admin.ulasan.*']],
    ];
@endphp

<div class="admin">
    {{-- ================= Sidebar ================= --}}
    <aside class="sidebar">
        <a class="sidebar__logo" href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/tiket') }}">
            @if (file_exists(public_path('images/logo-alaspitu.png')))
                <img src="{{ asset('images/logo-alaspitu.png') }}" alt="Alas Pitu">
            @else
                <span class="sidebar__logo-teks">Alaspitu</span>
            @endif
        </a>

        <nav class="sidebar__nav" aria-label="Menu admin">
            @foreach ($menu as $item)
                <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                   class="nav-item {{ request()->routeIs($item['aktif']) ? 'is-aktif' : '' }}"
                   @if (request()->routeIs($item['aktif'])) aria-current="page" @endif>
                    <x-admin.icon :name="$item['ikon']" :size="24" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar__bawah">
            <button type="button" class="nav-item" data-buka="#modal-keluar">
                <x-admin.icon name="keluar" :size="24" />
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    {{-- ================= Konten ================= --}}
    <main class="konten">
        <div class="konten__dalam">
            <header class="topbar">
                <div>
                    <h1 class="topbar__judul">@yield('judul')</h1>
                    <p class="topbar__sub">@yield('subjudul')</p>
                </div>
                <div class="topbar__kanan">
                    <a class="profil" href="{{ Route::has('admin.profil.edit') ? route('admin.profil.edit') : '#' }}" title="Profil Admin">
                        @if ($admin?->foto && Route::has('admin.profil.foto'))
                            <img class="profil__foto" src="{{ route('admin.profil.foto') }}?v={{ $admin->updated_at?->timestamp }}" alt="">
                        @elseif (file_exists(public_path('images/avatar-admin.png')))
                            <img class="profil__foto" src="{{ asset('images/avatar-admin.png') }}" alt="">
                        @else
                            <span class="profil__inisial">{{ strtoupper(mb_substr($namaAdmin, 0, 1)) }}</span>
                        @endif
                        <span>{{ $namaAdmin }}</span>
                    </a>
                </div>
            </header>

            @yield('konten')
        </div>
    </main>
</div>

{{-- ================= Pop-up SUCCESS / GAGAL (dari session) ================= --}}
@if (session('success') || session('error'))
    <div class="lapisan is-buka" id="popup-notif" data-tutup-otomatis="2500" role="status">
        <div class="popup {{ session('error') ? 'popup--gagal' : '' }}">
            <span class="popup__ikon">
                <x-admin.icon :name="session('error') ? 'gagal' : 'sukses'" :size="60" />
            </span>
            <p class="popup__judul">{{ session('error') ? 'GAGAL' : session('judul_popup', 'SUCCESS') }}</p>
            <p class="popup__pesan">{{ session('error') ?? session('success') }}</p>
        </div>
    </div>
@endif

{{-- ================= Modal konfirmasi keluar ================= --}}
<div class="lapisan" id="modal-keluar" role="dialog" aria-modal="true" aria-labelledby="judul-keluar">
    <div class="modal">
        <h2 class="modal__judul" id="judul-keluar">Apakah anda yakin ingin keluar dari akun?</h2>
        <p class="modal__teks">
            Anda bisa masuk lagi kapan saja dengan menggunakan email dan password yang sama.
            Pastikan untuk menyimpan informasi login Anda agar dapat dengan mudah mengakses kembali akun Anda
        </p>
        <div class="modal__tombol">
            <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : '#' }}">
                @csrf
                <button type="submit" class="tombol tombol--ya">Ya</button>
            </form>
            <button type="button" class="tombol tombol--tidak" data-tutup>Batal</button>
        </div>
    </div>
</div>

@stack('modal')

<script src="{{ asset('js/admin.js') }}" defer></script>
@stack('scripts')
</body>
</html>
