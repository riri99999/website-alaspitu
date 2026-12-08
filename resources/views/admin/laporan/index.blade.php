@extends('layouts.admin')

@section('judul', 'Laporan Penjualan')
@section('subjudul', 'Pantau hasil penjualan tiket berdasarkan periode')

@php
    $rupiah = fn ($angka) => 'Rp ' . number_format((int) $angka, 0, ',', '.');

    // 2150000 → "2,2jt", 500000 → "500rb" (untuk sumbu grafik & kartu statistik)
    $ringkas = function (int $angka): string {
        foreach ([[1_000_000_000, 'M'], [1_000_000, 'jt'], [1_000, 'rb']] as [$batas, $akhiran]) {
            if ($angka >= $batas) {
                $teks = number_format($angka / $batas, 1, ',', '.');
                return (str_ends_with($teks, ',0') ? substr($teks, 0, -2) : $teks) . $akhiran;
            }
        }
        return (string) $angka;
    };

    // ---------- Grafik: skala sumbu Y dibulatkan ke angka "cantik" ----------
    $maks = max(array_column($grafik, 'total'));
    $skala = 0;
    if ($maks > 0) {
        $pangkat = 10 ** floor(log10($maks));
        foreach ([1, 2, 2.5, 5, 10] as $kali) {
            if ($kali * $pangkat >= $maks) { $skala = (int) ($kali * $pangkat); break; }
        }
    }
    $tinggi = fn (int $total) => $skala > 0 ? round($total / $skala * 100, 2) : 0;

    // Garis halus (Catmull-Rom → kurva Bezier) melewati puncak tiap batang.
    // viewBox 700 x 200: tiap hari selebar 100, titik di tengah kolom.
    // Titik kendali dijepit di antara dua titik data agar kurva tidak "melengkung"
    // di bawah 0 atau di atas nilai sebenarnya.
    $titik = [];
    foreach ($grafik as $i => $hari) {
        $titik[] = [$i * 100 + 50, 200 - $tinggi($hari['total']) * 2];
    }
    $garis = 'M' . implode(',', $titik[0]);
    for ($i = 0, $n = count($titik); $i < $n - 1; $i++) {
        [$p0, $p1, $p2, $p3] = [$titik[max($i - 1, 0)], $titik[$i], $titik[$i + 1], $titik[min($i + 2, $n - 1)]];
        $jepit = fn ($y) => min(max($y, min($p1[1], $p2[1])), max($p1[1], $p2[1]));
        $garis .= sprintf(' C%.1f,%.1f %.1f,%.1f %.1f,%.1f',
            $p1[0] + ($p2[0] - $p0[0]) / 6, $jepit($p1[1] + ($p2[1] - $p0[1]) / 6),
            $p2[0] - ($p3[0] - $p1[0]) / 6, $jepit($p2[1] - ($p3[1] - $p1[1]) / 6),
            $p2[0], $p2[1]);
    }

    // Parameter filter yang dibawa ke tombol unduh.
    $paramFilter = array_filter([
        'dari'   => $filter['dari']->toDateString(),
        'sampai' => $filter['sampai']->toDateString(),
        'tiket'  => $filter['tiket'],
    ]);
@endphp

@section('konten')
    {{-- ================= Kartu statistik ================= --}}
    <section class="statistik" aria-label="Ringkasan penjualan">
        <x-admin.stat-card label="Total Penjualan" class="stat-card--rupiah"
                           :angka="'Rp ' . $ringkas($statistik['pendapatan'])"
                           :title="$rupiah($statistik['pendapatan'])" />
        <x-admin.stat-card label="Total Pengunjung" :angka="$statistik['pengunjung']" />
        <x-admin.stat-card label="Total Tiket Terjual" :angka="$statistik['tiket_terjual']" />
    </section>

    {{-- ================= Filter ================= --}}
    <form class="filter-laporan" method="GET" action="{{ route('admin.laporan.index') }}" data-filter-laporan>
        <div class="filter-laporan__grup">
            <span class="filter-laporan__label" id="label-periode">Periode Laporan:</span>
            <div class="periode" role="group" aria-labelledby="label-periode">
                <input class="periode__input" type="date" name="dari" value="{{ $filter['dari']->toDateString() }}"
                       max="{{ $filter['sampai']->toDateString() }}" aria-label="Dari tanggal">
                <span aria-hidden="true">-</span>
                <input class="periode__input" type="date" name="sampai" value="{{ $filter['sampai']->toDateString() }}"
                       min="{{ $filter['dari']->toDateString() }}" aria-label="Sampai tanggal">
                <button type="button" class="periode__ikon" data-buka-kalender aria-label="Pilih tanggal">
                    <img src="{{ asset('images/admin/ikon-kalender.svg') }}" width="22" height="22" alt="">
                </button>
            </div>
        </div>

        <div class="filter-laporan__grup">
            <label class="filter-laporan__label" for="jenis-laporan">Jenis Laporan:</label>
            <span class="pilihan">
                <select class="pilihan__select" id="jenis-laporan" name="tiket">
                    <option value="">Semua Tiket</option>
                    @foreach ($tiketList as $tiket)
                        <option value="{{ $tiket->id }}" @selected($filter['tiket'] === $tiket->id)>{{ $tiket->nama_tiket }}</option>
                    @endforeach
                </select>
                <img class="pilihan__ikon" src="{{ asset('images/admin/ikon-chevron.svg') }}" width="16" height="16" alt="">
            </span>

            <noscript><button type="submit" class="tombol tombol--unduh">Terapkan</button></noscript>

            <a class="tombol tombol--unduh" href="{{ route('admin.laporan.unduh', $paramFilter) }}">
                Unduh Laporan
                <img src="{{ asset('images/admin/ikon-unduh-putih.svg') }}" width="24" height="24" alt="">
            </a>
        </div>
    </form>

    <div class="laporan-grid">
        {{-- ================= Grafik penjualan per hari ================= --}}
        <section class="panel panel--laporan grafik" aria-labelledby="judul-grafik">
            <h2 class="panel__judul" id="judul-grafik">Grafik Penjualan</h2>

            <div class="grafik__isi">
                <div class="grafik__sumbu" aria-hidden="true">
                    @if ($skala > 0)
                        <span>{{ $ringkas($skala) }}</span>
                        <span>{{ $ringkas(intdiv($skala, 2)) }}</span>
                        <span>0</span>
                    @endif
                </div>

                <div class="grafik__area">
                    <div class="grafik__plot">
                        @foreach ($grafik as $hari)
                            <div class="grafik__kolom" tabindex="0"
                                 aria-label="{{ $hari['nama'] }}: {{ $rupiah($hari['total']) }}">
                                <span class="grafik__batang" style="height: {{ $tinggi($hari['total']) }}%"></span>
                                @if ($skala > 0)
                                    <span class="grafik__titik" style="bottom: {{ $tinggi($hari['total']) }}%"></span>
                                @endif
                                <span class="grafik__tip" role="tooltip">
                                    {{ $hari['nama'] }}
                                    <strong>{{ $rupiah($hari['total']) }}</strong>
                                </span>
                            </div>
                        @endforeach

                        @if ($skala > 0)
                            <svg class="grafik__garis" viewBox="0 0 700 200" preserveAspectRatio="none" aria-hidden="true">
                                <path d="{{ $garis }}" />
                            </svg>
                        @else
                            <p class="grafik__kosong">Belum ada penjualan di periode ini</p>
                        @endif
                    </div>

                    <div class="grafik__hari" aria-hidden="true">
                        @foreach ($grafik as $hari)
                            <span>{{ $hari['singkat'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= Penjualan tiket vs kapasitas ================= --}}
        <section class="panel panel--laporan kapasitas" aria-labelledby="judul-kapasitas">
            <h2 class="panel__judul" id="judul-kapasitas">Penjualan Tiket</h2>

            <div class="kapasitas__isi">
                <div class="donat" role="img"
                     aria-label="{{ $kapasitas['persen'] }}% terjual: {{ number_format($kapasitas['terjual'], 0, ',', '.') }} dari {{ number_format($kapasitas['total'], 0, ',', '.') }} tiket">
                    <svg viewBox="0 0 200 200" width="190" height="190" aria-hidden="true">
                        <circle class="donat__jalur" cx="100" cy="100" r="78" />
                        @if ($kapasitas['persen'] > 0)
                            <circle class="donat__isi" cx="100" cy="100" r="78" pathLength="100"
                                    stroke-dasharray="{{ $kapasitas['persen'] }} 100" />
                        @endif
                    </svg>
                    <span class="donat__teks">
                        {{-- Terjual sedikit sekali (dibulatkan 0%) tetap terlihat "ada" --}}
                        <strong>{{ $kapasitas['persen'] === 0 && $kapasitas['terjual'] > 0 ? '<1' : $kapasitas['persen'] }}%</strong>
                        <span>Terjual</span>
                    </span>
                </div>

                <ul class="legenda">
                    <li>
                        <span class="legenda__titik legenda__titik--terjual" aria-hidden="true"></span>
                        <span>Terjual <strong>{{ number_format($kapasitas['terjual'], 0, ',', '.') }}</strong></span>
                    </li>
                    <li>
                        <span class="legenda__titik legenda__titik--sisa" aria-hidden="true"></span>
                        <span>Tersisa <strong>{{ number_format($kapasitas['tersisa'], 0, ',', '.') }}</strong></span>
                    </li>
                </ul>
            </div>

            <div class="kapasitas__total">
                <x-admin.icon name="tiket" :size="24" />
                <span>
                    <span class="kapasitas__label">Total Kapasitas</span>
                    <strong>{{ number_format($kapasitas['total'], 0, ',', '.') }}</strong>
                </span>
            </div>
        </section>
    </div>

    {{-- ================= Tabel rincian ================= --}}
    <section class="panel panel--laporan rincian-laporan" aria-label="Rincian penjualan">
        <table class="tabel tabel--laporan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Tiket</th>
                    <th>Tiket Terjual</th>
                    <th>Harga Satuan</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rincian as $baris)
                    <tr>
                        <td>{{ $rincian->firstItem() + $loop->index }}.</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($baris->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                        <td>{{ $baris->nama_tiket }}</td>
                        <td>{{ number_format($baris->terjual, 0, ',', '.') }}</td>
                        <td>{{ $rupiah($baris->harga_satuan) }}</td>
                        <td>{{ $rupiah($baris->total) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="tabel-kosong">Belum ada penjualan terkonfirmasi di periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($rincian->total() > 0)
            <div class="tabel-kaki">
                <span>
                    Menampilkan {{ $rincian->firstItem() }}–{{ $rincian->lastItem() }} dari {{ $rincian->total() }} data
                </span>
                {{ $rincian->links('admin.partials.paginasi') }}
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        // Filter langsung diterapkan saat tanggal / jenis tiket diganti.
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('[data-filter-laporan]');
            if (!form) return;

            form.querySelectorAll('input, select').forEach((el) => {
                el.addEventListener('change', () => form.submit());
            });

            // Klik kotak tanggal / ikon kalender → buka pemilih tanggal bawaan browser.
            const bukaPemilih = (input) => { try { input.showPicker(); } catch (e) { input.focus(); } };
            form.querySelectorAll('.periode__input').forEach((input) => {
                input.addEventListener('click', () => bukaPemilih(input));
            });
            form.querySelector('[data-buka-kalender]')?.addEventListener('click', () => {
                bukaPemilih(form.querySelector('.periode__input'));
            });
        });
    </script>
@endpush
