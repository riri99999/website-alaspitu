@php
    $pembayaran = $pesanan->pembayaran;

    $tiket = $pesanan->detailPesanan->first()?->tiket;

    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');

    $subtotal = $pesanan->detailPesanan->sum('subtotal');

    $biayaLayanan = $pesanan->biaya_layanan ?? 0;

    $total = $pesanan->total_harga;

    $premium = $tiket?->isPremium();

    $namaTiket = $pesanan->judulTiket();

    $gambarTiket = $premium
        ? 'images/tiket-premium.webp'
        : 'images/kolam.png';

    $tanggalKunjungan = $pesanan->tanggal_kunjungan
        ->locale('id')
        ->translatedFormat('d F Y');

    $metode = $pembayaran?->metode_label ?? 'Belum dipilih';

    $terverifikasi =
        $pesanan->status === 'terkonfirmasi'
        && $pembayaran?->status === 'diterima';

    $dibatalkan = $pesanan->status === 'dibatalkan';

    $ditolak = !$dibatalkan
        && $pembayaran?->status === 'ditolak';

    $bayarLoket = $pembayaran?->metode === 'bayar_di_tempat';

    $buktiDiunggah = !empty($pembayaran?->bukti_bayar);

    $status = match (true) {
        $dibatalkan => 'Dibatalkan',
        $terverifikasi => 'Terverifikasi',
        $ditolak => 'Ditolak',
        $bayarLoket => 'Bayar di Loket',
        $pesanan->status === 'menunggu_konfirmasi'
            => 'Menunggu Verifikasi',
        default => 'Menunggu Pembayaran',
    };

    $warnaStatus = match ($status) {
        'Terverifikasi' => 'berhasil',
        'Ditolak', 'Dibatalkan' => 'ditolak',
        default => 'menunggu',
    };

    $rupiah = function ($nominal) {
        return 'Rp' . number_format($nominal, 0, ',', '.');
    };

    $formatWaktu = function ($tanggal) {
        return $tanggal
            ? $tanggal->copy()
                ->timezone('Asia/Jakarta')
                ->locale('id')
                ->translatedFormat('d M Y, H:i')
            : null;
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Detail Pemesanan | Alas Pitu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #FFFDF2;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #205B3E;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* HEADER */

        .hero {
            min-height: 440px;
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
            padding-bottom: 75px;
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
            margin-top: 95px;
            margin-left: 25px;
        }

        .breadcrumb {
            display: inline-block;
            padding: 6px 17px;
            background: #FFBF00;
            border-radius: 25px;
            font-size: 20px;
        }

        .judul h1 {
            font-size: 40px;
            font-weight: 700;
            letter-spacing: -1px;
            margin: 10px 0;
        }

        .judul p {
            font-size: 20px;
        }

        /* LAYOUT UTAMA */

        .container {
            width: 83%;
            max-width: 1196px;
            margin: -37px auto 75px;
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
            align-items: start;
            gap: 36px;
        }

        .left-column {
            display: flex;
            flex-direction: column;
            gap: 25px;
            min-width: 0;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 32px 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.09);
            overflow-wrap: anywhere;
        }

        .card-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* KODE BOOKING */

        .booking-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 25px 48px;
        }

        .booking-info {
            min-width: 0;
        }

        .booking-info p {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .booking-code {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .booking-code h2 {
            font-size: 34px;
            font-weight: 700;
            color: #205B3E;
            user-select: all;
            cursor: text;
        }

        /* STATUS BADGE */

        .status {
            font-size: 14px;
            padding: 6px 18px;
            border-radius: 25px;
            font-weight: 500;
            white-space: nowrap;
        }

        .berhasil {
            background: #DDE8D9;
            color: #205B3E;
        }

        .menunggu {
            background: #FFF0BC;
            color: #896400;
        }

        .ditolak {
            background: #FDE3E0;
            color: #A52A20;
        }

        /* DATA PEMESAN */

        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 13px 0;
            color: #444444;
            font-size: 13px;
            border-bottom: 1px solid #E8E8E8;
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .data-row span:last-child {
            text-align: right;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        /* RINCIAN TIKET */

        .ticket-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 10px;
        }

        .ticket-image {
            width: 153px;
            height: 103px;
            object-fit: cover;
            border-radius: 11px;
            flex-shrink: 0;
        }

        .ticket-info {
            flex: 1;
            min-width: 0;
        }

        .ticket-info h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        .ticket-detail {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
        }

        .ticket-detail span {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: #555555;
        }

        .ticket-detail svg {
            width: 15px;
            height: 15px;
            color: #205B3E;
            flex-shrink: 0;
        }

        .ticket-price {
            font-size: 24px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* TOTAL PEMBAYARAN */

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: #DDE8D9;
            color: #205B3E;
            border-radius: 7px;
            padding: 11px 12px;
            margin-top: 20px;
            font-weight: 700;
            font-size: 16px;
        }

        /* BUKTI PEMBAYARAN */

        .payment-file {
            display: flex;
            align-items: center;
            gap: 23px;
            margin-top: 20px;
            padding: 11px 25px;
            border: 1px solid #91A99F;
            border-radius: 7px;
            background: #FDFDFD;
        }

        .file-icon {
            width: 48px;
            height: 48px;
            background: #DDE8D9;
            border-radius: 7px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .file-icon svg {
            width: 25px;
            height: 25px;
        }

        .file-info {
            min-width: 0;
        }

        .file-info h4 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .file-info p {
            font-size: 12px;
            color: #888888;
        }

        /* STATUS PESANAN */

        .status-card {
            padding: 42px 44px;
        }

        .status-card h2 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 48px;
        }

        .timeline {
            list-style: none;
        }

        .timeline-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 28px;
            padding-bottom: 53px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item:not(:last-child)::before {
            content: '';
            position: absolute;
            top: 38px;
            left: 17px;
            width: 6px;
            height: calc(100% - 35px);
            background: #E3E3E3;
        }

        .timeline-item.connected::before {
            background: #205B3E;
        }

        .timeline-circle {
            position: relative;
            z-index: 1;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #E5E5E5;
            color: #888888;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 600;
        }

        .timeline-circle svg {
            width: 26px;
            height: 26px;
        }

        .timeline-circle.active {
            background: #205B3E;
            color: white;
        }

        .timeline-circle.pending {
            background: #FFBF00;
            color: white;
        }

        .timeline-circle.rejected {
            background: #E54B40;
            color: white;
        }

        .timeline-info h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .timeline-info p {
            font-size: 14px;
            color: #555555;
            line-height: 1.5;
        }

        .timeline-info.inactive h3 {
            color: #888888;
        }

        /* TOMBOL */

        .button {
            width: 100%;
            min-height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-radius: 6px;
            background: #205B3E;
            color: white;
            margin-top: 58px;
            padding: 14px;
            font-size: 17px;
            font-weight: 500;
            transition: 0.2s;
            text-align: center;
        }

        .button:hover {
            background: #153F2B;
        }

        .button svg {
            width: 21px;
            height: 21px;
        }

        .button-disabled {
            background: #E4E4E4;
            color: #777777;
            cursor: not-allowed;
        }

        .button-disabled:hover {
            background: #E4E4E4;
        }

        /* ALASAN PENOLAKAN */

        .alert {
            background: #FDE6E1;
            color: #A52A20;
            border-radius: 8px;
            padding: 15px;
            margin-top: 25px;
            font-size: 13px;
            line-height: 1.6;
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
            align-items: center;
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

        @media (max-width: 1200px) {

            .container {
                width: 90%;
                gap: 25px;
            }

            .card {
                padding: 28px;
            }

            .booking-code h2 {
                font-size: 27px;
            }

            .ticket-content {
                flex-wrap: wrap;
            }

            .ticket-price {
                font-size: 21px;
            }
        }

        @media (max-width: 950px) {

            .container {
                grid-template-columns: 1fr;
            }

            .footer-content {
                flex-wrap: wrap;
            }

            .status-card {
                padding: 35px;
            }
        }

        @media (max-width: 600px) {

            .hero {
                min-height: 330px;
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
                margin: 50px 0 0;
            }

            .judul h1 {
                font-size: 27px;
            }

            .judul p {
                font-size: 14px;
                line-height: 1.6;
            }

            .breadcrumb {
                font-size: 13px;
            }

            .container {
                width: 92%;
                margin-top: -25px;
                gap: 20px;
            }

            .left-column {
                gap: 20px;
            }

            .card {
                padding: 22px 18px;
            }

            .booking-card {
                flex-wrap: wrap;
                gap: 12px;
            }

            .booking-info p {
                font-size: 14px;
            }

            .booking-code h2 {
                font-size: 23px;
            }

            .card-title {
                font-size: 18px;
            }

            .data-row {
                font-size: 12px;
            }

            .ticket-content {
                gap: 15px;
            }

            .ticket-image {
                width: 95px;
                height: 85px;
            }

            .ticket-info h3 {
                font-size: 17px;
            }

            .ticket-detail {
                gap: 8px;
                flex-direction: column;
                align-items: flex-start;
            }

            .ticket-price {
                font-size: 20px;
            }

            .payment-file {
                padding: 12px;
                gap: 13px;
            }

            .timeline-item {
                gap: 18px;
                padding-bottom: 40px;
            }

            .timeline-info h3 {
                font-size: 16px;
            }

            .timeline-info p {
                font-size: 13px;
            }

            .status-card h2 {
                font-size: 20px;
                margin-bottom: 35px;
            }

            .button {
                margin-top: 38px;
                font-size: 15px;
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

            <a href="{{ route('pemesanan.riwayat') }}"
               class="back">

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
                    Riwayat Pemesanan / Detail Pemesanan
                </span>

                <h1>Detail Pemesanan</h1>

                <p>
                    Rincian lengkap dan status pesananmu.
                </p>

            </div>

        </div>

    </header>

    <!-- KONTEN UTAMA -->

    <main class="container">

        <div class="left-column">

            <!-- KODE BOOKING -->

            <section class="card booking-card">

                <div class="booking-info">

                    <p>Kode Booking</p>

                    <div class="booking-code">

                        <h2 title="Pilih kode untuk disalin">
                            {{ $pesanan->kode_booking }}
                        </h2>

                    </div>

                </div>

                <span class="status {{ $warnaStatus }}">
                    {{ $status }}
                </span>

            </section>

            <!-- DATA PEMESANAN -->

            <section class="card">

                <h2 class="card-title">
                    Data Pemesanan
                </h2>

                <div class="data-row">

                    <span>Nama</span>

                    <span>
                        {{ $pesanan->user?->nama ?? '-' }}
                    </span>

                </div>

                <div class="data-row">

                    <span>Email</span>

                    <span>
                        {{ $pesanan->user?->email ?? '-' }}
                    </span>

                </div>

                <div class="data-row">

                    <span>Nomor Handphone</span>

                    <span>
                        {{ $pesanan->user?->no_hp ?? '-' }}
                    </span>

                </div>

            </section>

            <!-- RINCIAN TIKET -->

            <section class="card">

                <h2 class="card-title">
                    Rincian Tiket
                </h2>

                <div class="ticket-content">

                    <img
                        src="{{ asset($gambarTiket) }}"
                        alt="{{ $namaTiket }}"
                        class="ticket-image"
                    >

                    <div class="ticket-info">

                        <h3>{{ $namaTiket }}</h3>

                        <div class="ticket-detail">

                            <!-- TANGGAL -->

                            <span>

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <rect x="3"
                                          y="5"
                                          width="18"
                                          height="16"
                                          rx="3"/>

                                    <path d="M7 3V7M17 3V7M3 10H21"/>

                                </svg>

                                {{ $tanggalKunjungan }}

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

                                {{ $jumlahTiket }} Orang

                            </span>

                            <!-- METODE PEMBAYARAN -->

                            <span>

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <rect x="3"
                                          y="6"
                                          width="18"
                                          height="15"
                                          rx="3"/>

                                    <path d="M3 9L15 3M21 12H15V16H21"/>

                                </svg>

                                {{ $metode }}

                            </span>

                        </div>

                    </div>

                    <div class="ticket-price">

                        {{ $rupiah($subtotal) }}

                    </div>

                </div>

                <div class="data-row">

                    <span>Sub Total</span>

                    <span>{{ $rupiah($subtotal) }}</span>

                </div>

                @if ($pesanan->diskon_persen)
                <div class="data-row">

                    <span>Diskon Rombongan ({{ $pesanan->diskon_persen }}%)</span>

                    <span>-{{ $rupiah($pesanan->nominalDiskon()) }}</span>

                </div>
                @endif

                <div class="data-row">

                    <span>Biaya Lainnya</span>

                    <span>{{ $rupiah($biayaLayanan) }}</span>

                </div>

                <div class="total-box">

                    <span>Total</span>

                    <span>{{ $rupiah($total) }}</span>

                </div>

            </section>

            <!-- PEMBAYARAN -->

            <section class="card">

                <h2 class="card-title">
                    Pembayaran
                </h2>

                <div class="data-row">

                    <span>Metode Pembayaran</span>

                    <span>{{ $metode }}</span>

                </div>

                <div class="data-row">

                    <span>Waktu Pembayaran</span>

                    <span>
                        {{ $formatWaktu($pembayaran?->tanggal_bayar)
                            ?? 'Belum tercatat' }}
                    </span>

                </div>

                @if ($buktiDiunggah)

                    <div class="payment-file">

                        <div class="file-icon">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="3"
                                      y="3"
                                      width="18"
                                      height="18"
                                      rx="4"/>

                                <circle cx="8.5"
                                        cy="8.5"
                                        r="1.5"/>

                                <path d="M21 15L16 10L5 21"/>

                            </svg>

                        </div>

                        <div class="file-info">

                            <h4>
                                Bukti Pembayaran
                                {{ $pesanan->kode_booking }}
                            </h4>

                            <p>
                                {{ $metode }} · Berhasil diunggah
                            </p>

                        </div>

                    </div>

                @endif

                @if ($ditolak)

                    <div class="alert">

                        <strong>Alasan Penolakan</strong>

                        <p>
                            {{ $pembayaran->alasan_penolakan
                                ?: 'Bukti pembayaran belum sesuai.' }}
                        </p>

                    </div>

                @endif

            </section>

        </div>

        <!-- STATUS PESANAN -->

        <aside class="card status-card">

            <h2>Status Pesanan</h2>

            @php
                $tahapKedua = $bayarLoket
                    ? $terverifikasi
                    : $buktiDiunggah;

                $timeline = [

                    [
                        'judul' => 'Pesanan dibuat',
                        'waktu' => $pesanan->created_at,
                        'status' => 'active',
                    ],

                    [
                        'judul' => $bayarLoket
                            ? 'Pembayaran di loket'
                            : 'Bukti pembayaran diunggah',

                        'waktu' => $pembayaran?->tanggal_bayar,

                        'status' => $tahapKedua
                            ? 'active'
                            : '',
                    ],

                    [
                        'judul' => $ditolak
                            ? 'Bukti pembayaran ditolak'
                            : 'Verifikasi admin',

                        'waktu' => $pembayaran?->tanggal_verifikasi,

                        'status' => match (true) {
                            $terverifikasi => 'active',
                            $ditolak => 'rejected',
                            $buktiDiunggah && !$dibatalkan => 'pending',
                            default => '',
                        },
                    ],

                    [
                        'judul' => 'E-ticket terbit',

                        'waktu' => $terverifikasi
                            ? $pembayaran?->tanggal_verifikasi
                            : null,

                        'status' => $terverifikasi
                            ? 'active'
                            : '',
                    ],

                ];
            @endphp

            <ul class="timeline">

                @foreach ($timeline as $index => $item)

                    @php
                        $berikutnya = $timeline[$index + 1]['status'] ?? '';

                        $terhubung = $item['status'] === 'active'
                            && $berikutnya === 'active';
                    @endphp

                    <li class="timeline-item {{ $terhubung ? 'connected' : '' }}">

                        <div class="timeline-circle {{ $item['status'] }}">

                            @if ($item['status'] === 'active')

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M4 12L10 18L20 6"/>

                                </svg>

                            @elseif ($item['status'] === 'rejected')

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5"
                                     stroke-linecap="round">

                                    <path d="M6 6L18 18M18 6L6 18"/>

                                </svg>

                            @elseif ($item['status'] === 'pending')

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2">

                                    <circle cx="12"
                                            cy="12"
                                            r="9"/>

                                    <path d="M12 6V12L16 15"/>

                                </svg>

                            @else

                                {{ $loop->iteration }}

                            @endif

                        </div>

                        <div class="timeline-info {{ $item['status'] === '' ? 'inactive' : '' }}">

                            <h3>{{ $item['judul'] }}</h3>

                            @if ($item['waktu'])

                                <p>
                                    {{ $formatWaktu($item['waktu']) }}
                                </p>

                            @elseif ($item['status'] === 'pending')

                                <p>Menunggu verifikasi</p>

                            @elseif ($item['status'] === '')

                                <p>Belum selesai</p>

                            @endif

                        </div>

                    </li>

                @endforeach

            </ul>

            <!-- TOMBOL BERDASARKAN STATUS -->

            @if ($terverifikasi)

                @if (view()->exists('pemesanan.e-ticket'))

                    <a href="{{ route(
                        'pemesanan.e-ticket',
                        $pesanan->kode_booking
                    ) }}" class="button">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M12 3V15M7 10L12 15L17 10"/>

                            <path d="M3 15V19C3 20 4 21 5 21H19C20 21 21 20 21 19V15"/>

                        </svg>

                        Lihat E Ticket

                    </a>

                @else

                    <span class="button button-disabled">
                        Lihat E Ticket
                    </span>

                @endif

            @elseif ($ditolak)

                <a href="{{ route(
                    'pemesanan.unggah-ulang',
                    $pesanan->kode_booking
                ) }}" class="button">

                    Unggah Ulang Bukti

                </a>

            @elseif ($dibatalkan)

                <span class="button button-disabled">
                    Pesanan Dibatalkan
                </span>

            @elseif (!$pembayaran)

                <a href="{{ route(
                    'pemesanan.pembayaran',
                    $pesanan->kode_booking
                ) }}" class="button">

                    Lanjutkan Pembayaran

                </a>

            @else

                <a href="{{ route(
                    'pemesanan.sukses',
                    $pesanan->kode_booking
                ) }}" class="button">

                    Lihat Konfirmasi

                </a>

            @endif

        </aside>

    </main>

    <!-- FOOTER -->

    <footer>

        <div class="footer-content">

            <div class="footer-logo">

                <img
                    src="{{ asset('images/logo-alas-pitu.webp') }}"
                    alt="Alas Pitu"
                >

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