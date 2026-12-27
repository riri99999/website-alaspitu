{{-- Tab halaman di Kelola Website. Butuh $activePage: beranda, tentang-kami, wahana, jadwal-show, atau ulasan --}}
@php
    $lihat = [
        'beranda'      => url('/'),
        'tentang-kami' => route('tentang'),
        'wahana'       => route('wahana'),
        'jadwal-show'  => route('event'),
        'ulasan'       => route('ulasan'),
    ];
    $kelola = [
        'wahana'      => route('admin.wahana.index'),
        'jadwal-show' => route('admin.show.index'),
        'ulasan'      => route('admin.ulasan.index'),
    ];
@endphp

<div class="cms-navigation">
    <div class="cms-tabs">
        @foreach (\App\Http\Controllers\Admin\KelolaBerandaController::PAGES as $slug => $label)
            {{-- Wahana, Jadwal Show, dan Ulasan punya halaman kelola sendiri --}}
            <a href="{{ $kelola[$slug] ?? route('admin.beranda.page', $slug) }}"
               class="cms-tab {{ $activePage === $slug ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <a href="{{ $lihat[$activePage] ?? url('/') }}" target="_blank" class="cms-preview">
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
        Lihat Tampilan
    </a>
</div>
