
@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('title', 'Dashboard Admin')
@section('page-heading', 'Halo, Admin 👋')

@section('content')

<div class="dashboard-container">

    {{-- STATISTIK --}}
    <section class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div class="stat-info">
                <p>Total Tiket Terjual</p>
                <h2>{{ number_format($totalTiketTerjual, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="stat-info">
                <p>Total Pendapatan</p>
                <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="stat-info">
                <p>Menunggu Konfirmasi</p>
                <h2>{{ number_format($pesananMenunggu, 0, ',', '.') }}</h2>
            </div>
        </div>

    </section>

    {{-- LAPORAN PENJUALAN --}}
    <section class="dashboard-panel sales-panel">

        <div class="panel-header">
            <div>
                <h3>Laporan Penjualan</h3>
                <p>Ringkasan penjualan tiket Alas Pitu</p>
            </div>
        </div>

        <div class="sales-chart-placeholder">
            <canvas 
            id="salesChart"
            data-labels='@json($labelGrafik)'
            data-values='@json($dataGrafik)'>
        </canvas>
        </div>

    </section>

    {{-- PESANAN DAN TIKET --}}
    <section class="dashboard-bottom">

        {{-- PESANAN TERBARU --}}
        <div class="dashboard-panel order-panel">

            <div class="panel-header">
                <div>
                    <h3>Pesanan Terbaru</h3>
                    <p>Daftar pesanan yang masuk</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No Pesanan</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pesananTerbaru as $pesanan)

                            @php
                                $statusTampilan = match ($pesanan->status) {
                                    'menunggu_pembayaran',
                                    'menunggu_konfirmasi' => 'Menunggu Konfirmasi',

                                    'terkonfirmasi' => 'Selesai',

                                    default => 'Dibatalkan',
                                };

                                $statusClass = match ($pesanan->status) {
                                    'menunggu_pembayaran',
                                    'menunggu_konfirmasi' => 'status-menunggu',

                                    'terkonfirmasi' => 'status-selesai',

                                    default => 'status-dibatalkan',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $pesanan->kode_booking }}</strong>
                                </td>

                                <td>
                                    {{ $pesanan->user->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->tanggal_kunjungan
                                        ? \Carbon\Carbon::parse($pesanan->tanggal_kunjungan)->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusTampilan }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- KELOLA TIKET --}}
        <div class="dashboard-panel ticket-panel">

            <div class="panel-header">
                <div>
                    <h3>Kelola Tiket</h3>
                    <p>Informasi tiket tersedia</p>
                </div>
            </div>

            <div class="ticket-list">

                @forelse ($daftarTiket as $tiket)

                    <div class="ticket-item">

                        <div class="ticket-image">
                            @if ($tiket->id == 1)
                                <img
                                    src="{{ asset('images/tiket-regular.jpg') }}"
                                    alt="Tiket Regular Alas Pitu"
                                >
                            @elseif ($tiket->id == 2)
                                <img
                                    src="{{ asset('images/tiket-all-access.jpg') }}"
                                    alt="Tiket All Access Alas Pitu"
                                >
                            @endif
                        </div>

                        <div class="ticket-info">
                            <h4>{{ $tiket->nama_tiket }}</h4>

                            <p>
                                Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                            </p>

                            <small>
                                Kuota: {{ number_format($tiket->kuota, 0, ',', '.') }}
                            </small>
                        </div>

                        <span class="ticket-status {{ $tiket->status }}">
                            {{ ucfirst($tiket->status) }}
                        </span>

                    </div>

                @empty
                    <div class="empty-data">
                        Belum ada data tiket.
                    </div>
                @endforelse

            </div>

        </div>

    </section>

</div>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/admin/dashboard.js') }}"></script>
@endpush

@endsection
