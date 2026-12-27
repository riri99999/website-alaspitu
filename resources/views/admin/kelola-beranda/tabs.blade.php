{{-- Tab halaman di Kelola Website. Butuh $activePage: beranda, tentang-kami, wahana, atau jadwal-show --}}
@php
    $lihat = [
        'beranda'      => url('/'),
        'tentang-kami' => route('tentang'),
        'wahana'       => url('/') . '#event',
        // Halaman Event belum dibuat, sementara ke bagian Event di Beranda
        'jadwal-show'  => Route::has('event') ? route('event') : url('/') . '#event',
    ];
@endphp

<div class="cms-navigation">
    <div class="cms-tabs">
        @foreach (\App\Http\Controllers\Admin\KelolaBerandaController::PAGES as $slug => $label)
            {{-- Jadwal Show punya halaman kelola sendiri (tambah/edit show) --}}
            <a href="{{ $slug === 'jadwal-show' ? route('admin.show.index') : route('admin.beranda.page', $slug) }}"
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
