<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Alas Pitu</title>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- CSS Admin --}}
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">

    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">

    {{-- Sidebar --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class ="sidebar-brand">
            <div class="brand-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Alas Pitu">
            </div>
        </div>

        <nav class="sidebar-navigation">
            <a href="{{ route('admin.dashboard') }}"
                class="sidebar-menu {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-grip"></i>
                <span>Dashboard</span>
            </a>

            <a href="#" class="sidebar-menu">
                    <i class="fa-solid fa-ticket"></i>
                    <span>Kelola Tiket</span>
            </a>

            <a href="#" class="sidebar-menu">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Konfirmasi Pesanan</span>
            </a>

            <a href="#" class="sidebar-menu">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Laporan Penjualan</span>
            </a>

            <a href="{{ route('admin.beranda.index') }}"
                class="sidebar-menu {{ request()->routeIs('admin.beranda.*') ? 'active' : '' }}">
                <i class="fa-regular fa-pen-to-square"></i>
                <span>Kelola Website</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="sidebar-logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="admin-main">
        {{--TOPBAR--}}
        <header class="admin-header">
            <div class="header-greeting">
                <h1>@yield('page-heading', 'Halo, Admin 👋')</h1>
                <p>@yield('page-subheading', 'Selamat Datang di Dashboard admin Alas Pitu')</p>
            </div>

            <div class="header-profile">
                <div class="profile-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

                <span>
                    {{ Auth::guard('admin')->user()->nama ?? 'Admin' }}
                </span>
            </div>
        </header>

        {{--PAGE CONTENT--}}
        <main class="admin-content">
            @yield('content')
        </main>
    </div>
    </div>

    {{--ADMIN JAVASCRIPTS--}}
    <script src="{{ asset('js/admin/layout.js') }}"></script>
    @stack('scripts')

</body>
</html>
