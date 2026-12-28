@extends('layouts.admin')

@section('judul', 'Konfirmasi Pesanan')
@section('subjudul', 'Kelola dan konfirmasi pesanan tiket dari pengunjung')

@use('App\Http\Controllers\Admin\PesananController', 'P')

@php
    // Label & warna lencana status: [di daftar, di detail, kelas warna]
    $statusPesanan = [
        P::MENUNGGU_PEMBAYARAN => ['Belum Bayar', 'Menunggu Pembayaran', 'status--abu'],
        P::MENUNGGU_KONFIRMASI => ['Menunggu', 'Menunggu Konfirmasi', 'status--kuning'],
        P::TERKONFIRMASI       => ['Dikonfirmasi', 'Dikonfirmasi', 'status--hijau'],
        P::DIBATALKAN          => ['Dibatalkan', 'Dibatalkan', 'status--merah'],
    ];
    $status = fn ($pesanan, int $i) => $statusPesanan[$pesanan->status][$i] ?? $pesanan->status;

    $rupiah = fn ($angka) => 'Rp ' . number_format((int) $angka, 0, ',', '.');
    $waktu = fn ($tanggal) => $tanggal ? $tanggal->locale('id')->translatedFormat('d M Y, H:i') : '-';
    $inisial = fn ($nama) => strtoupper(mb_substr(trim((string) $nama) ?: '?', 0, 1));

    // Pertahankan pencarian & halaman daftar saat pindah pesanan.
    $filter = request()->only('cari', 'page');
@endphp

@section('konten')
    {{-- ================= Kartu statistik ================= --}}
    <section class="statistik" aria-label="Ringkasan pesanan">
        <x-admin.stat-card label="Total Tiket Terjual" :angka="$statistik['tiket_terjual']" />
        <x-admin.stat-card label="Menunggu Konfirmasi" ikon="stopwatch" :angka="$statistik['menunggu']" />
        <x-admin.stat-card label="Pesanan Dikonfirmasi" ikon="papan-centang" :angka="$statistik['dikonfirmasi']" />
    </section>

    <div class="pesanan-grid">
        {{-- ================= Panel kiri: daftar pesanan ================= --}}
        <section class="panel panel--pesanan daftar-pesanan" aria-labelledby="judul-daftar-pesanan">
            <h2 class="daftar-pesanan__kepala" id="judul-daftar-pesanan">Daftar Pesanan</h2>

            <div class="daftar-pesanan__isi">
                <form class="cari" method="GET" action="{{ route('admin.pesanan.index') }}" role="search">
                    <button type="submit" class="cari__tombol" aria-label="Cari pesanan">
                        <img src="{{ asset('images/admin/ikon-cari.svg') }}" width="16" height="16" alt="">
                    </button>
                    <input class="cari__input" type="search" name="cari" value="{{ $cari }}"
                           placeholder="Cari nama pemesan, kode...." aria-label="Cari nama pemesan atau kode booking">
                </form>

                <div class="kartu-pesanan-list">
                    @forelse ($pesanans as $pesanan)
                        @php $aktif = $dipilih && $dipilih->is($pesanan); @endphp
                        <a href="{{ route('admin.pesanan.show', ['pesanan' => $pesanan] + $filter) }}"
                           class="kartu-pesanan {{ $aktif ? 'is-aktif' : '' }}"
                           @if ($aktif) aria-current="true" @endif>
                            <span class="avatar avatar--kecil" aria-hidden="true">{{ $inisial($pesanan->user->nama ?? '') }}</span>
                            <span class="kartu-pesanan__teks">
                                <span class="kartu-pesanan__nama">{{ $pesanan->user->nama ?? 'Pengunjung' }}</span>
                                <span class="kartu-pesanan__meta">#{{ $pesanan->kode_booking }} . {{ $waktu($pesanan->created_at) }}</span>
                            </span>
                            <span class="status {{ $status($pesanan, 2) }}">{{ $status($pesanan, 0) }}</span>
                        </a>
                    @empty
                        <p class="kosong">
                            {{ $cari !== '' ? 'Tidak ada pesanan yang cocok dengan "' . $cari . '".' : 'Belum ada pesanan masuk.' }}
                        </p>
                    @endforelse
                </div>

                @if ($pesanans->hasPages())
                    <div class="daftar-pesanan__kaki">
                        {{ $pesanans->links('admin.partials.paginasi') }}
                    </div>
                @endif
            </div>
        </section>

        {{-- ================= Panel kanan: detail pesanan ================= --}}
        <section class="panel panel--pesanan detail-pesanan" aria-labelledby="judul-detail-pesanan">
            <div class="detail-pesanan__kepala">
                <h2 id="judul-detail-pesanan">Detail Pesanan</h2>
                @if ($dipilih)
                    <span class="status status--besar {{ $status($dipilih, 2) }}">{{ $status($dipilih, 1) }}</span>
                @endif
            </div>

            @if (! $dipilih)
                <p class="kosong kosong--detail">Pilih pesanan di sebelah kiri untuk melihat detailnya.</p>
            @else
                @php
                    $subtotal = $dipilih->detailPesanan->sum('subtotal');
                    $bisaDikonfirmasi = $dipilih->status === P::MENUNGGU_KONFIRMASI && $dipilih->pembayaran;
                @endphp

                <div class="detail-pesanan__isi">
                    {{-- Pemesan + kode --}}
                    <div class="pemesan">
                        <div class="pemesan__profil">
                            <span class="avatar avatar--besar" aria-hidden="true">{{ $inisial($dipilih->user->nama ?? '') }}</span>
                            <div class="pemesan__teks">
                                <p class="pemesan__nama">{{ $dipilih->user->nama ?? 'Pengunjung' }}</p>
                                <p title="{{ $dipilih->user->email ?? '' }}">{{ $dipilih->user->email ?? '-' }}</p>
                                <p>{{ $dipilih->user->no_hp ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="kode-pesanan">
                            <p>Kode Pesanan</p>
                            <p class="kode-pesanan__nilai">#{{ $dipilih->kode_booking }}</p>
                        </div>
                    </div>

                    {{-- Rincian pesanan --}}
                    <h3 class="judul-bagian">Rincian Pesanan</h3>
                    <table class="rincian">
                        <thead>
                            <tr>
                                <th class="rincian__no">No</th>
                                <th>Nama Tiket</th>
                                <th>Harga</th>
                                <th class="rincian__tengah">Jumlah</th>
                                <th class="rincian__kanan">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dipilih->detailPesanan as $detail)
                                <tr>
                                    <td class="rincian__no">{{ $loop->iteration }}.</td>
                                    <td>
                                        <div class="tiket-nama">
                                            <span class="tiket-nama__foto tiket-nama__kosong" aria-hidden="true">
                                                <x-admin.icon name="tiket" :size="20" />
                                            </span>
                                            <span class="rincian__tiket">
                                                {{ $detail->tiket->nama_tiket ?? 'Tiket dihapus' }}
                                                @if ($detail->jadwalSesi)
                                                    <small>{{ $detail->jadwalSesi->hari }}, {{ substr($detail->jadwalSesi->jam, 0, 5) }}</small>
                                                @endif
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $rupiah($detail->harga_satuan) }}</td>
                                    <td class="rincian__tengah">{{ $detail->jumlah }}</td>
                                    <td class="rincian__kanan">{{ $rupiah($detail->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <dl class="ringkasan">
                        <div class="ringkasan__baris">
                            <dt>Sub Total</dt>
                            <dd>{{ $rupiah($subtotal) }}</dd>
                        </div>
                        @if ($dipilih->diskon_persen)
                            <div class="ringkasan__baris">
                                <dt>Diskon Rombongan ({{ $dipilih->diskon_persen }}%)</dt>
                                <dd>-{{ $rupiah($dipilih->nominalDiskon()) }}</dd>
                            </div>
                        @endif
                        <div class="ringkasan__baris">
                            <dt>Biaya Lain</dt>
                            <dd>{{ $rupiah($dipilih->biaya_layanan) }}</dd>
                        </div>
                        <div class="ringkasan__baris ringkasan__total">
                            <dt>Total Pembayaran</dt>
                            <dd>{{ $rupiah($dipilih->total_harga) }}</dd>
                        </div>
                    </dl>

                    {{-- Bukti pembayaran --}}
                    <h3 class="judul-bagian judul-bagian--bukti">Bukti Pembayaran</h3>
                    @if (! $bukti)
                        <p class="bukti-kosong">Pengunjung belum mengunggah bukti pembayaran.</p>
                    @else
                        @php
                            $urlBukti = route('admin.pesanan.bukti', $dipilih);
                            $urlUnduh = route('admin.pesanan.bukti', ['pesanan' => $dipilih, 'unduh' => 1]);
                        @endphp
                        <div class="bukti">
                            <div class="bukti__gambar">
                                @if ($bukti['ada_file'])
                                    <img class="bukti__foto" src="{{ $urlBukti }}" alt="Bukti pembayaran {{ $dipilih->kode_booking }}">
                                    <button type="button" class="bukti__perbesar" data-buka="#modal-bukti" aria-label="Perbesar bukti pembayaran">
                                        <img src="{{ asset('images/admin/ikon-perbesar.svg') }}" width="12.5217" height="12.5217" alt="">
                                    </button>
                                @else
                                    <img class="bukti__galeri" src="{{ asset('images/admin/ikon-galeri.svg') }}" width="45" height="45" alt="">
                                @endif
                            </div>

                            <div class="bukti__info">
                                <p class="bukti__file">
                                    <strong>{{ $bukti['nama'] ?? 'Belum ada file' }}</strong>@if ($bukti['ukuran']) · <span>{{ $bukti['ukuran'] }}</span>@endif
                                </p>
                                <dl class="bukti__meta">
                                    <dt>Metode</dt>
                                    <dd>{{ $bukti['metode'] }} {{ $dipilih->rombongan() ? 'Rombongan' : 'Perorangan' }}</dd>
                                    <dt>Diunggah</dt>
                                    <dd>{{ $waktu($bukti['diunggah']) }}</dd>
                                </dl>
                                @if ($bukti['ditolak'])
                                    <p class="bukti__catatan bukti__catatan--ditolak">
                                        Bukti ini sudah <strong>ditolak</strong>.
                                        @if ($bukti['alasan']) Alasan: {{ $bukti['alasan'] }} @endif
                                        Menunggu pengunjung mengunggah bukti pembayaran baru.
                                    </p>
                                @else
                                <p class="bukti__catatan">
                                    Pastikan nominal pada bukti sama dengan
                                    <strong>{{ str_replace(' ', '', $rupiah($dipilih->total_harga)) }}</strong>
                                    dan sudah masuk di mutasi.
                                </p>
                                @endif
                                @if ($bukti['ada_file'])
                                    <a class="bukti__unduh" href="{{ $urlUnduh }}">
                                        <img src="{{ asset('images/admin/ikon-unduh.svg') }}" width="24" height="24" alt="">
                                        <span>Unduh Disini</span>
                                    </a>
                                @else
                                    <p class="bukti__hilang">File bukti tidak ditemukan di penyimpanan.</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Tombol tolak + konfirmasi --}}
                    @if ($bisaDikonfirmasi)
                        <div class="detail-pesanan__aksi">
                            <form method="POST" action="{{ route('admin.pesanan.konfirmasi', $dipilih) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="tombol tombol--konfirmasi">Konfirmasi Pembayaran</button>
                            </form>
                            <button type="button" class="tombol tombol--tolak" data-buka="#modal-tolak">Tolak Pembayaran</button>
                        </div>
                    @else
                        <div class="detail-pesanan__aksi">
                            <button type="button" class="tombol tombol--konfirmasi" disabled>
                                {{ match ($dipilih->status) {
                                    P::TERKONFIRMASI => 'Pesanan Sudah Dikonfirmasi',
                                    P::DIBATALKAN    => 'Pesanan Dibatalkan',
                                    default          => 'Menunggu Pembayaran Pengunjung',
                                } }}
                            </button>
                        </div>
                    @endif
                </div>
            @endif
        </section>
    </div>
@endsection

@push('modal')
    @if ($dipilih && $dipilih->status === P::MENUNGGU_KONFIRMASI && $dipilih->pembayaran)
        {{-- Konfirmasi tolak (gaya sama dengan modal Keluar / Hapus) --}}
        @php $errTolak = $errors->getBag('tolak'); @endphp
        <div class="lapisan {{ $errTolak->any() ? 'is-buka' : '' }}" id="modal-tolak" role="dialog" aria-modal="true" aria-labelledby="judul-tolak">
            <form class="modal modal--form" method="POST" action="{{ route('admin.pesanan.tolak', $dipilih) }}" novalidate>
                @csrf
                @method('PATCH')
                <h2 class="modal__judul" id="judul-tolak">Apakah anda yakin menolak pembayaran ini?</h2>
                <p class="modal__teks">Berikan alasan agar pengunjung mengetahui kendala pada pembayaran mereka.</p>

                <div class="field modal__field">
                    <label class="field__label" for="alasan_penolakan">Alasan Penolakan</label>
                    <input id="alasan_penolakan" name="alasan_penolakan" type="text" maxlength="255" required
                           class="field__input {{ $errTolak->any() ? 'is-error' : '' }}"
                           placeholder="Contoh: Nominal tidak sesuai" value="{{ old('alasan_penolakan') }}">
                    @if ($errTolak->any()) <p class="field__error">{{ $errTolak->first() }}</p> @endif
                </div>

                <div class="modal__tombol">
                    <button type="submit" class="tombol tombol--ya">Ya</button>
                    <button type="button" class="tombol tombol--tidak" data-tutup>Batal</button>
                </div>
            </form>
        </div>
    @endif

    @if ($dipilih && ($bukti['ada_file'] ?? false))
        {{-- Pratinjau bukti bayar ukuran besar --}}
        <div class="lapisan" id="modal-bukti" role="dialog" aria-modal="true" aria-label="Bukti pembayaran">
            <div class="modal-bukti">
                <img src="{{ route('admin.pesanan.bukti', $dipilih) }}" alt="Bukti pembayaran {{ $dipilih->kode_booking }}">
                <button type="button" class="tombol tombol--tidak" data-tutup>Tutup</button>
            </div>
        </div>
    @endif
@endpush
