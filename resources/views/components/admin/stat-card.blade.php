{{--
    Kartu statistik admin (dipakai di Kelola Tiket, Konfirmasi Pesanan, Laporan Penjualan).
    Pakai: <x-admin.stat-card label="Total Tiket" :angka="$jumlah" />
--}}
@props(['label', 'angka', 'ikon' => 'tiket'])

<div {{ $attributes->merge(['class' => 'stat-card']) }}>
    <div class="stat-card__isi">
        <span class="stat-card__ikon">
            <x-admin.icon :name="$ikon" :size="24" />
        </span>
        <div>
            <p class="stat-card__label">{{ $label }}</p>
            <p class="stat-card__angka">{{ is_numeric($angka) ? number_format($angka, 0, ',', '.') : $angka }}</p>
        </div>
    </div>
</div>
