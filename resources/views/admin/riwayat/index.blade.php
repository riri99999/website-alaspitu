@extends('layouts.admin')

@section('judul', 'Riwayat Pesanan')
@section('subjudul', 'Lihat pesanan yang sudah selesai diproses')

@php
    $rupiah = fn ($angka) => 'Rp ' . number_format((int) $angka, 0, ',', '.');
    $tanggal = fn ($nilai, $format = 'd M Y') => $nilai ? $nilai->locale('id')->translatedFormat($format) : '-';

    // Status di riwayat ditentukan dari status pesanan; sisanya berarti pembayarannya ditolak.
    $status = fn ($pesanan) => match ($pesanan->status) {
        'terkonfirmasi' => ['Dikonfirmasi', 'status--hijau'],
        'dibatalkan'    => ['Dibatalkan', 'status--abu'],
        default         => ['Ditolak', 'status--merah'],
    };

    $adaFilter = $filter['cari'] !== '' || $filter['status'] || $filter['dari'] || $filter['sampai'];
@endphp

@section('konten')
    {{-- ================= Kartu statistik ================= --}}
    <section class="statistik" aria-label="Ringkasan riwayat">
        <x-admin.stat-card label="Dikonfirmasi" ikon="papan-centang" :angka="$statistik['dikonfirmasi']" />
        <x-admin.stat-card label="Ditolak" :angka="$statistik['ditolak']" />
        <x-admin.stat-card label="Dibatalkan" :angka="$statistik['dibatalkan']" />
    </section>

    {{-- ================= Filter ================= --}}
    <form class="filter-riwayat" method="GET" action="{{ route('admin.riwayat.index') }}">
        <div class="cari">
            <button type="submit" class="cari__tombol" aria-label="Cari riwayat">
                <img src="{{ asset('images/admin/ikon-cari.svg') }}" width="16" height="16" alt="">
            </button>
            <input class="cari__input" type="search" name="cari" value="{{ $filter['cari'] }}"
                   placeholder="Cari nama pemesan, kode...." aria-label="Cari nama pemesan atau kode booking">
        </div>

        <span class="pilihan">
            <select class="pilihan__select" name="status" aria-label="Status pesanan" data-langsung>
                <option value="">Semua Status</option>
                @foreach ($statusList as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($filter['status'] === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
            <img class="pilihan__ikon" src="{{ asset('images/admin/ikon-chevron.svg') }}" width="16" height="16" alt="">
        </span>

        <div class="periode" role="group" aria-label="Tanggal diproses">
            <input class="periode__input" type="date" name="dari" value="{{ $filter['dari']?->toDateString() }}"
                   aria-label="Diproses dari tanggal" data-langsung>
            <span aria-hidden="true">-</span>
            <input class="periode__input" type="date" name="sampai" value="{{ $filter['sampai']?->toDateString() }}"
                   aria-label="Diproses sampai tanggal" data-langsung>
        </div>

        @if ($adaFilter)
            <a class="filter-riwayat__reset" href="{{ route('admin.riwayat.index') }}">Hapus filter</a>
        @endif
    </form>

    {{-- ================= Tabel riwayat ================= --}}
    <section class="panel panel--laporan rincian-laporan" aria-label="Daftar riwayat pesanan">
        <table class="tabel tabel--laporan tabel--riwayat">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pesanan</th>
                    <th>Tiket</th>
                    <th>Kunjungan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Diproses</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $pesanan)
                    @php [$label, $warna] = $status($pesanan); @endphp
                    <tr>
                        <td>{{ $riwayat->firstItem() + $loop->index }}.</td>
                        <td>
                            {{ $pesanan->user->nama ?? 'Pengunjung' }}
                            <small>#{{ $pesanan->kode_booking }}</small>
                        </td>
                        <td>
                            @foreach ($pesanan->detailPesanan as $detail)
                                <div>{{ $detail->tiket->nama_tiket ?? 'Tiket' }} × {{ $detail->jumlah }}</div>
                            @endforeach
                        </td>
                        <td>{{ $tanggal($pesanan->tanggal_kunjungan) }}</td>
                        <td>{{ $rupiah($pesanan->total_harga) }}</td>
                        <td>
                            <span class="status {{ $warna }}">{{ $label }}</span>
                            @if ($label === 'Ditolak' && $pesanan->pembayaran?->alasan_penolakan)
                                <small>{{ $pesanan->pembayaran->alasan_penolakan }}</small>
                            @endif
                        </td>
                        <td>
                            {{ $tanggal($pesanan->diproses_pada, 'd M Y, H:i') }}
                            @if ($pesanan->pembayaran?->admin)
                                <small>oleh {{ $pesanan->pembayaran->admin->nama }}</small>
                            @endif
                        </td>
                        <td>
                            <a class="tautan-detail" href="{{ route('admin.pesanan.show', $pesanan) }}"
                               aria-label="Lihat detail pesanan {{ $pesanan->kode_booking }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="tabel-kosong">
                            {{ $adaFilter ? 'Tidak ada riwayat yang cocok dengan filter ini.' : 'Belum ada pesanan yang selesai diproses.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($riwayat->total() > 0)
            <div class="tabel-kaki">
                <span>
                    Menampilkan {{ $riwayat->firstItem() ?? 0 }}–{{ $riwayat->lastItem() ?? 0 }} dari {{ $riwayat->total() }} data
                </span>
                {{ $riwayat->links('admin.partials.paginasi') }}
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        // Status dan tanggal langsung diterapkan saat diganti.
        document.querySelectorAll('.filter-riwayat [data-langsung]').forEach((el) => {
            el.addEventListener('change', () => el.form.submit());
        });
    </script>
@endpush
