 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pemesanan | Alas Pitu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FFFDF2;
            color: #205B3E;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* HEADER */

        .hero {
            height: 440px;
            background:
                linear-gradient(
                    90deg,
                    #FFEDB8 12%,
                    rgba(255, 237, 184, 0.75) 50%,
                    rgba(255, 237, 184, 0.25) 100%
                ),
                url("{{ asset('images/hero-alas-pitu.webp') }}");

            background-size: cover;
            background-position: center;
        }

        .hero-content {
            width: 86%;
            max-width: 1242px;
            margin: auto;
            padding-top: 75px;
        }

        .back {
            display: flex;
            align-items: center;
            gap: 25px;
            width: fit-content;
            font-size: 32px;
        }

        .back svg {
            width: 45px;
            height: 45px;
        }

        .judul {
            margin-top: 70px;
            margin-left: 25px;
        }

        .breadcrumb {
            display: inline-block;
            background: #FFBF00;
            border-radius: 25px;
            padding: 6px 17px;
            font-size: 20px;
        }

        .judul h1 {
            font-size: 40px;
            margin: 10px 0;
            letter-spacing: -1px;
        }

        .judul p {
            font-size: 20px;
        }

        /* RIWAYAT PEMESANAN */

        .container {
            width: 86%;
            max-width: 1242px;
            margin: -37px auto 75px;
            background: white;
            border-radius: 25px;
            padding: 45px 62px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.10);
        }

        .header-riwayat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 38px;
        }

        .semua {
            background: #205B3E;
            color: white;
            padding: 15px 26px;
            border-radius: 30px;
            font-size: 14px;
            white-space: nowrap;
        }

        /* PENCARIAN */

        .search {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 305px;
            height: 49px;
            border: 1px solid #205B3E;
            border-radius: 10px;
            padding: 0 22px;
        }

        .search button {
            border: none;
            background: transparent;
            color: #205B3E;
            cursor: pointer;
            display: flex;
        }

        .search input {
            width: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            color: #205B3E;
        }

        .search input::placeholder {
            color: #205B3E;
        }

        .search:focus-within {
            box-shadow: 0 0 0 3px #DDE8D9;
        }

        /* CARD PESANAN */

        .card {
            border: 1px solid #86A598;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .card:last-child {
            margin-bottom: 0;
        }

        .card-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .card-left {
            display: flex;
            align-items: center;
            gap: 22px;
            min-width: 0;
        }

        .gambar-tiket {
            width: 153px;
            height: 103px;
            object-fit: cover;
            border-radius: 11px;
            flex-shrink: 0;
        }

        .informasi h3 {
            font-size: 20px;
            margin: 8px 0;
            font-weight: 700;
        }

        .kode-booking {
            color: #888888;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .kode-booking strong {
            color: #444444;
            font-weight: 600;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .berhasil {
            color: #205B3E;
            background: #DDE8D9;
        }

        .menunggu {
            color: #896400;
            background: #FFF0BC;
        }

        .ditolak {
            color: #A52A20;
            background: #FDE3E0;
        }

        .belum-bayar {
            color: #555555;
            background: #EAEAEA;
        }

        /* DETAIL TIKET */

        .detail-tiket {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 13px;
        }

        .detail-tiket span {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #555555;
            font-size: 12px;
        }

        .detail-tiket svg {
            width: 16px;
            height: 16px;
            color: #205B3E;
        }

        /* TOTAL HARGA */

        .card-right {
            text-align: right;
        }

        .card-right p {
            color: #666666;
            font-size: 14px;
        }

        .card-right h2 {
            font-size: 25px;
            margin-top: 3px;
        }

        /* TOMBOL */

        .tombol {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 26px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 21px;
            border: 1px solid #205B3E;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-hijau {
            background: #205B3E;
            color: white;
        }

        .btn-hijau:hover {
            background: #153F2B;
        }

        .btn-putih {
            background: white;
            color: #205B3E;
        }

        .btn-putih:hover {
            background: #E8F0E6;
        }

        /* KETERANGAN STATUS */

        .keterangan {
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 640px;
            margin-top: 17px;
            border-radius: 7px;
            padding: 8px 13px;
            font-size: 12px;
            line-height: 1.5;
        }

        .kuning {
            background: #FFF2CC;
            color: #896400;
        }

        .merah {
            background: #FDE6E1;
            color: #A52A20;
        }

        .icon-info {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 12px;
            flex-shrink: 0;
        }

        .kuning .icon-info {
            background: #B48D18;
        }

        .merah .icon-info {
            background: #A52A20;
        }

        /* PESANAN KOSONG */

        .kosong {
            text-align: center;
            padding: 65px 20px;
        }

        .kosong h3 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .kosong p {
            color: #777777;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* PAGINATION */

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-top: 30px;
            font-size: 14px;
        }

        /* FOOTER */

        footer {
            background: #205B3E;
            padding: 72px 0 48px;
            color: white;
        }

        .footer-content {
            width: 81%;
            max-width: 1160px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 35px;
        }

        .footer-logo {
            display: flex;
            align-items: flex-start;
            gap: 43px;
        }

        .footer-logo img {
            width: 98px;
        }

        .footer-logo p {
            max-width: 245px;
            font-size: 14px;
            line-height: 1.5;
        }

        .footer-menu h4 {
            color: #FFBF00;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .footer-menu a {
            display: block;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .sosmed {
            display: flex;
            gap: 15px;
        }

        .sosmed img {
            width: 15px;
            height: 15px;
            object-fit: contain;
        }

        .copyright {
            text-align: center;
            margin-top: 95px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.65);
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .container {
                padding: 35px;
            }

            .card-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .card-right {
                text-align: left;
            }

            .tombol {
                justify-content: flex-start;
                margin-top: 15px;
            }

            .footer-content {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 600px) {
            .hero {
                height: 330px;
            }

            .hero-content {
                width: 90%;
                padding-top: 40px;
            }

            .back {
                font-size: 22px;
                gap: 12px;
            }

            .back svg {
                width: 30px;
                height: 30px;
            }

            .judul {
                margin: 45px 0 0;
            }

            .judul h1 {
                font-size: 27px;
            }

            .judul p {
                font-size: 14px;
                line-height: 1.6;
            }

            .breadcrumb {
                font-size: 14px;
            }

            .container {
                width: 92%;
                padding: 22px 15px;
                border-radius: 16px;
            }

            .header-riwayat {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 25px;
            }

            .search {
                width: 100%;
            }

            .card {
                padding: 16px;
                margin-bottom: 20px;
            }

            .card-left {
                gap: 13px;
                align-items: flex-start;
            }

            .gambar-tiket {
                width: 85px;
                height: 85px;
            }

            .informasi h3 {
                font-size: 16px;
            }

            .detail-tiket {
                flex-direction: column;
                align-items: flex-start;
                gap: 7px;
            }

            .btn {
                font-size: 12px;
                padding: 10px 14px;
            }

            .footer-content {
                flex-direction: column;
            }

            .footer-logo {
                gap: 20px;
            }

            .copyright {
                margin-top: 50px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->

    <header class="hero">

        <div class="hero-content">

            <a href="{{ url('/') }}" class="back">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M15 18L9 12L15 6"/>

                </svg>

                Kembali

            </a>

            <div class="judul">

                <span class="breadcrumb">
                    Akun / Riwayat Pemesanan
                </span>

                <h1>Riwayat Pemesanan</h1>

                <p>
                    Pantau status pembayaran dan unduh e-ticket
                    dari semua pesananmu.
                </p>

            </div>

        </div>

    </header>

    <!-- RIWAYAT PEMESANAN -->

    <main class="container">

        <div class="header-riwayat">

            <a href="{{ route('pemesanan.riwayat') }}"
               class="semua">

                Semua ({{ $semua }})

            </a>

            <form action="{{ route('pemesanan.riwayat') }}"
                  method="GET"
                  class="search">

                <button type="submit" aria-label="Cari">

                    <svg width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="M16 16L21 21"/>

                    </svg>

                </button>

                <input
                    type="search"
                    name="kode"
                    placeholder="Cari Kode Booking"
                    value="{{ $kode }}"
                    maxlength="64"
                    aria-label="Cari kode booking"
                >

            </form>

        </div>

        @error('kode')

            <p style="color: red; margin-bottom: 20px;">
                Masukkan kode booking berupa huruf dan angka.
            </p>

        @enderror

        <!-- DATA PESANAN -->

        @forelse ($pesanans as $pesanan)

            @php
                $pembayaran = $pesanan->pembayaran;

                $tiket = $pesanan->detailPesanan->first()?->tiket;

                $jumlah = $pesanan->detailPesanan->sum('jumlah');

                $premium = $tiket?->isPremium();

                $namaTiket = $pesanan->judulTiket();

                $gambar = $premium
                    ? 'images/tiket-premium.webp'
                    : 'images/kolam.png';

                $metode = $pembayaran?->metode_label ?? 'Belum dipilih';

                $status = match (true) {
                    $pesanan->status === 'dibatalkan'
                        => 'Dibatalkan',

                    $pesanan->status === 'terkonfirmasi'
                        && $pembayaran?->status === 'diterima'
                        => 'Terverifikasi',

                    $pembayaran?->status === 'ditolak'
                        => 'Ditolak',

                    $pembayaran?->metode === 'bayar_di_tempat'
                        => 'Bayar di Loket',

                    $pesanan->status === 'menunggu_konfirmasi'
                        => 'Menunggu Verifikasi',

                    default => 'Menunggu Pembayaran',
                };

                $warna = match ($status) {
                    'Terverifikasi' => 'berhasil',
                    'Ditolak', 'Dibatalkan' => 'ditolak',
                    'Menunggu Verifikasi', 'Bayar di Loket'
                        => 'menunggu',
                    default => 'belum-bayar',
                };
            @endphp

            <div class="card">

                <div class="card-content">

                    <div class="card-left">

                        <img
                            src="{{ asset($gambar) }}"
                            alt="{{ $namaTiket }}"
                            class="gambar-tiket"
                        >

                        <div class="informasi">

                            <span class="status {{ $warna }}">
                                {{ $status }}
                            </span>

                            <h3>{{ $namaTiket }}</h3>

                            <p class="kode-booking">

                                Kode Booking:

                                <strong>
                                    {{ $pesanan->kode_booking }}
                                </strong>

                            </p>

                            <div class="detail-tiket">

                                <!-- TANGGAL -->

                                <span>

                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <rect x="3" y="5"
                                              width="18" height="16"
                                              rx="3"/>

                                        <path d="M7 3V7M17 3V7M3 10H21"/>

                                    </svg>

                                    {{ $pesanan->tanggal_kunjungan
                                        ->locale('id')
                                        ->translatedFormat('d F Y') }}

                                </span>

                                <!-- JUMLAH -->

                                <span>

                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <circle cx="9" cy="7" r="3"/>

                                        <path d="M3 21V18C3 15 5 14 9 14C13 14 15 15 15 18V21"/>

                                        <path d="M16 4C20 4 20 10 16 10M17 14C20 14 21 16 21 19"/>

                                    </svg>

                                    {{ $jumlah }} Orang

                                </span>

                                <!-- METODE PEMBAYARAN -->

                                <span>

                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <rect x="3" y="6"
                                              width="18" height="15"
                                              rx="3"/>

                                        <path d="M3 9L15 3M21 12H15V16H21"/>

                                    </svg>

                                    {{ $metode }}

                                </span>

                            </div>

                        </div>

                    </div>

                    <!-- TOTAL PEMBAYARAN -->

                    <div class="card-right">

                        <p>Total</p>

                        <h2>
                            Rp{{ number_format(
                                $pesanan->total_harga,
                                0,
                                ',',
                                '.'
                            ) }}
                        </h2>

                        <div class="tombol">

                            @if ($status === 'Terverifikasi')

                                <a href="{{ route(
                                    'pemesanan.detail',
                                    $pesanan->kode_booking
                                ) }}"
                                   class="btn btn-putih">

                                    Detail

                                </a>

                                <a href="{{ route(
                                    'pemesanan.e-ticket',
                                    $pesanan->kode_booking
                                ) }}"
                                   class="btn btn-hijau">

                                    <svg width="17"
                                         height="17"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <path d="M12 3V15M7 10L12 15L17 10M3 15V19C3 20 4 21 5 21H19C20 21 21 20 21 19V15"/>

                                    </svg>

                                    Lihat E Ticket

                                </a>

                            @elseif ($status === 'Ditolak')

                                <a href="{{ route(
                                    'pemesanan.unggah-ulang',
                                    $pesanan->kode_booking
                                ) }}"
                                   class="btn btn-hijau">

                                    Unggah Ulang Bukti

                                </a>

                            @elseif ($status === 'Menunggu Pembayaran')

                                <a href="{{ route(
                                    'pemesanan.pembayaran',
                                    $pesanan->kode_booking
                                ) }}"
                                   class="btn btn-hijau">

                                    Lanjutkan Pembayaran

                                </a>

                            @else

                                <a href="{{ route(
                                    'pemesanan.detail',
                                    $pesanan->kode_booking
                                ) }}"
                                   class="btn btn-putih">

                                    Lihat Status

                                </a>

                            @endif

                        </div>

                    </div>

                </div>

                <!-- KETERANGAN PEMBAYARAN -->

                @if ($status === 'Menunggu Verifikasi')

                    <div class="keterangan kuning">

                        <span class="icon-info">!</span>

                        <p>
                            Admin sedang memeriksa bukti pembayaranmu.
                        </p>

                    </div>

                @elseif ($status === 'Ditolak')

                    <div class="keterangan merah">

                        <span class="icon-info">!</span>

                        <p>
                            Alasan penolakan:
                            {{ $pembayaran->alasan_penolakan
                                ?: 'Bukti pembayaran belum sesuai.' }}
                        </p>

                    </div>

                @elseif ($status === 'Bayar di Loket')

                    <div class="keterangan kuning">

                        <span class="icon-info">!</span>

                        <p>
                            Silakan selesaikan pembayaran
                            di loket Alas Pitu.
                        </p>

                    </div>

                @endif

            </div>

        @empty

            <div class="kosong">

                @if ($kode !== '')

                    <h3>Pesanan Tidak Ditemukan</h3>

                    <p>
                        Periksa kembali kode booking kamu.
                    </p>

                    <a href="{{ route('pemesanan.riwayat') }}"
                       class="btn btn-hijau">

                        Lihat Semua Pesanan

                    </a>

                @else

                    <h3>Belum Ada Pesanan</h3>

                    <p>
                        Kamu belum memiliki riwayat pemesanan
                        dalam sesi ini.
                    </p>

                    <a href="{{ route('pemesanan.create') }}"
                       class="btn btn-hijau">

                        Pesan Tiket Sekarang

                    </a>

                @endif

            </div>

        @endforelse

        <!-- PAGINATION -->

        @if ($pesanans->hasPages())

            <div class="pagination">

                @if ($pesanans->previousPageUrl())

                    <a href="{{ $pesanans->previousPageUrl() }}"
                       class="btn btn-putih">

                        Sebelumnya

                    </a>

                @endif

                <span>
                    {{ $pesanans->currentPage() }}
                    /
                    {{ $pesanans->lastPage() }}
                </span>

                @if ($pesanans->nextPageUrl())

                    <a href="{{ $pesanans->nextPageUrl() }}"
                       class="btn btn-putih">

                        Berikutnya

                    </a>

                @endif

            </div>

        @endif

    </main>

    <!-- FOOTER -->

    <footer>

        <div class="footer-content">

            <div class="footer-logo">

                <img src="{{ asset('images/logo-alas-pitu.webp') }}"
                     alt="Alas Pitu">

                <p>
                    Ajak keluarga dan teman-temanmu
                    berkunjung ke Alas Pitu Baturraden hari ini!
                </p>

            </div>

            <div class="footer-menu">

                <h4>Beranda</h4>

                <a href="{{ route('event') }}">
                    Event
                </a>

                <a href="{{ url('/') }}#kontak">
                    Kontak
                </a>

            </div>

            <div class="footer-menu">

                <h4>
                    <a href="{{ route('tentang') }}">
                        Tentang Kami
                    </a>
                </h4>

            </div>

            <div class="footer-menu">

                <h4>Follow Us</h4>

                <div class="sosmed">

                    <a href="https://www.instagram.com/alaspitu_baturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-instagram.png') }}"
                         alt="Instagram"></a>

                    <a href="https://www.tiktok.com/@alaspitubaturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-tiktok.png') }}"
                         alt="TikTok"></a>

                    <a href="https://www.google.com/maps/search/?api=1&query=Alas+Pitu+Baturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-location.png') }}"
                         alt="Lokasi"></a>
                    @include('pengunjung.ikon-wa')

                </div>

            </div>

        </div>

        <p class="copyright">
            Copyright © {{ date('Y') }}
        </p>

    </footer>

@include('pengunjung.tombol-wa')
</body>
</html>