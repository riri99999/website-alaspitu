@extends('layouts.admin')

@section('judul_tab', 'Dashboard')
@section('judul', 'Halo, Admin 👋')
@section('subjudul', 'Selamat Datang di Dashboard admin Alas Pitu')

@use('App\Http\Controllers\Admin\PesananController', 'P')

@php
    $rupiah = fn ($angka) => 'Rp ' . number_format((int) $angka, 0, ',', '.');

    // Label & warna status, sama dengan halaman Konfirmasi Pesanan
    $statusPesanan = [
        P::MENUNGGU_PEMBAYARAN => ['Belum Bayar', 'status--abu'],
        P::MENUNGGU_KONFIRMASI => ['Menunggu', 'status--kuning'],
        P::TERKONFIRMASI       => ['Dikonfirmasi', 'status--hijau'],
        P::DIBATALKAN          => ['Dibatalkan', 'status--merah'],
    ];

    // Foto dipilih dari nama tiket, bukan dari nomor id
    $fotoTiket = fn ($nama) => match (true) {
        Str::contains($nama, ['Premium', 'All Access'], true) => 'images/tiket-all-access.jpg',
        Str::contains($nama, ['Reguler', 'Regular'], true)    => 'images/tiket-regular.jpg',
        default                                               => null,
    };
@endphp

@section('konten')
<div class="dashboard-container">

    {{-- STATISTIK --}}
    <section class="statistik" aria-label="Ringkasan penjualan">
        <x-admin.stat-card label="Total Tiket Terjual" :angka="$totalTiketTerjual" />
        <x-admin.stat-card class="stat-card--rupiah" label="Total Pendapatan" ikon="uang" :angka="$rupiah($totalPendapatan)" />
        <x-admin.stat-card label="Menunggu Konfirmasi" ikon="stopwatch" :angka="$pesananMenunggu" />
    </section>

    {{-- LAPORAN PENJUALAN --}}
    <section class="dashboard-panel sales-panel">
        <div class="panel-header">
            <h2>Laporan Penjualan</h2>
            <p>Pendapatan 7 hari terakhir</p>
        </div>

        <div class="sales-chart">
            <canvas id="salesChart"
                    role="img"
                    aria-label="Grafik pendapatan 7 hari terakhir"
                    data-labels='@json($labelGrafik)'
                    data-values='@json($dataGrafik)'></canvas>
        </div>
    </section>

    {{-- PESANAN DAN TIKET --}}
    <section class="dashboard-bottom">

        {{-- PESANAN TERBARU --}}
        <div class="dashboard-panel order-panel">
            <div class="panel-header">
                <h2>Pesanan Terbaru</h2>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No Pesanan</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pesananTerbaru as $pesanan)
                            @php [$label, $warna] = $statusPesanan[$pesanan->status] ?? [$pesanan->status, 'status--abu']; @endphp

                            <tr>
                                <td>#{{ $pesanan->kode_booking }}</td>
                                <td>{{ $pesanan->user->nama ?? 'Pengunjung' }}</td>
                                <td>{{ $pesanan->created_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                                <td><span class="status {{ $warna }}">{{ $label }}</span></td>
                                <td>
                                    <a class="order-action" href="{{ route('admin.pesanan.show', $pesanan) }}">
                                        {{ $pesanan->status === P::MENUNGGU_KONFIRMASI ? 'Konfirmasi' : 'Lihat' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KELOLA TIKET --}}
        <div class="dashboard-panel ticket-panel">
            <div class="panel-header">
                <h2>Kelola Tiket</h2>
            </div>

            <div class="ticket-list">
                @forelse ($daftarTiket as $tiket)
                    <div class="ticket-item">
                        <div class="ticket-image">
                            @if ($foto = $fotoTiket($tiket->nama_tiket))
                                <img src="{{ asset($foto) }}" alt="">
                            @else
                                <x-admin.icon name="tiket" :size="28" />
                            @endif
                        </div>

                        <div class="ticket-info">
                            <h3>{{ $tiket->nama_tiket }}</h3>
                            <p>{{ $tiket->harga_rupiah }}</p>
                            <span class="lencana lencana--mati">Terjual: {{ number_format((int) $tiket->terjual, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="empty-data">Belum ada tiket yang aktif.</div>
                @endforelse
            </div>

            <a class="ticket-all" href="{{ route('admin.tiket.index') }}">
                Lihat Semua Tiket <span aria-hidden="true">→</span>
            </a>
        </div>

    </section>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/admin/dashboard.js') }}"></script>
@endpush
