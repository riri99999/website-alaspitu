@php
    use BaconQrCode\Renderer\ImageRenderer;
    use BaconQrCode\Renderer\Image\SvgImageBackEnd;
    use BaconQrCode\Renderer\RendererStyle\RendererStyle;
    use BaconQrCode\Writer;

    $namaTiket = $pesanan->judulTiket();

    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');

    $namaPemesan = $pesanan->user?->nama ?? '-';

    $kodeBooking = $pesanan->kode_booking;

    $tanggalKunjungan = $pesanan->tanggal_kunjungan
        ->locale('id')
        ->translatedFormat('d F Y');

    $jamOperasional = !empty($jam)
        ? $jam . ' WIB'
        : '08.00 - 17.00 WIB';

    $sudahLewat = $pesanan->tanggal_kunjungan->format('Y-m-d')
        < now('Asia/Jakarta')->toDateString();

    // Membuat QR Code berdasarkan kode booking
    $renderer = new ImageRenderer(
        new RendererStyle(320, 4),
        new SvgImageBackEnd()
    );

    $writer = new Writer($renderer);

    $qrCode = base64_encode(
        $writer->writeString($kodeBooking)
    );
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>E Ticket | Alas Pitu</title>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap"
          rel="stylesheet">

    <style>
        :root {
            --green: #205b3e;
            --yellow: #ffbf00;
            --cream: #fffdf2;
            --soft-green: #dfe9db;
            --text: #505050;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--green);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        /* HEADER */

        .hero {
            min-height: 440px;

            background:
                linear-gradient(
                    90deg,
                    #ffedb5 0%,
                    rgba(255, 237, 181, 0.96) 18%,
                    rgba(255, 237, 181, 0.65) 55%,
                    rgba(255, 237, 181, 0.20) 100%
                ),
                url("{{ asset('images/hero-alas-pitu.webp') }}");

            background-size: cover;
            background-position: center;
        }

        .hero-content {
            width: 83%;
            max-width: 1190px;
            margin: auto;
            padding-top: 75px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 28px;
            font-size: 32px;
            font-weight: 500;
            color: var(--green);
        }

        .back svg {
            width: 42px;
            height: 42px;
        }

        .back:hover {
            color: #138048;
        }

        .judul {
            margin-top: 95px;
        }

        .breadcrumb {
            display: inline-block;
            background: var(--yellow);
            padding: 7px 17px;
            border-radius: 30px;
            font-size: 19px;
            font-weight: 500;
        }

        .judul h1 {
            margin-top: 12px;
            font-size: 40px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .judul p {
            margin-top: 10px;
            font-size: 19px;
            font-weight: 500;
        }

        /* KONTEN UTAMA */

        .container {
            width: 83%;
            max-width: 1190px;
            margin: -31px auto 56px;
            position: relative;
        }

        .ticket {
            background: white;
            border-radius: 15px;
            overflow: hidden;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, 0.15);
        }

        /* HEADER TIKET */

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            background: var(--green);
            color: white;

            min-height: 81px;
            padding: 15px 70px;
        }

        .ticket-header img {
            width: 68px;
            height: auto;
        }

        .ticket-header h2 {
            font-size: 34px;
            font-weight: 700;
        }

        /* ISI TIKET */

        .ticket-body {
            display: grid;
            grid-template-columns: 60% 40%;
            padding: 48px 0 55px;
        }

        .ticket-info {
            padding: 23px 70px;
            min-width: 0;
        }

        .ticket-type {
            margin-bottom: 40px;
        }

        .ticket-type p {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .ticket-type h3 {
            font-size: 34px;
            font-weight: 700;
            letter-spacing: -0.8px;
        }

        /* DATA PEMESAN */

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px 35px;
        }

        .detail-item {
            min-width: 0;
        }

        .detail-item p {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .detail-item h4 {
            color: var(--text);
            font-size: 24px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* INFORMASI TIKET */

        .ticket-note {
            margin-top: 40px;
            background: var(--soft-green);
            padding: 15px 12px;
            border-radius: 8px;

            color: #414941;
            font-size: 12px;
            text-align: center;
            line-height: 1.6;
        }

        /* QR CODE */

        .ticket-qr {
            border-left: 1px dashed var(--green);

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            text-align: center;
            padding: 0 20px;
            min-width: 0;
        }

        .qr-image {
            width: 320px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: -30px auto -15px;
        }

        .booking-label {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .booking-code {
            font-size: 34px;
            font-weight: 700;
            letter-spacing: -0.5px;
            overflow-wrap: anywhere;
            user-select: all;
        }

        .ticket-status {
            display: inline-block;
            margin-top: 14px;

            background: var(--soft-green);
            color: var(--green);

            padding: 5px 14px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 500;
        }

        .ticket-status.expired {
            background: #fce5e2;
            color: #a62d24;
        }

        /* TOMBOL */

        .actions {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 15px;
            margin-top: 37px;
        }

        .button {
            min-width: 194px;
            min-height: 51px;

            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;

            padding: 12px 22px;
            border: 1px solid var(--green);
            border-radius: 5px;

            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .button svg {
            width: 21px;
            height: 21px;
        }

        .button-primary {
            background: var(--green);
            color: white;
        }

        .button-primary:hover {
            background: #17452f;
        }

        .button-outline {
            background: transparent;
            color: var(--green);
        }

        .button-outline:hover {
            background: var(--soft-green);
        }

        .button-disabled {
            background: #e5e5e5;
            color: #777;
            border-color: #e5e5e5;
            cursor: not-allowed;
        }

        /* BAGIKAN TIKET */

        .share {
            text-align: center;
        }

        .share summary {
            list-style: none;
        }

        .share summary::-webkit-details-marker {
            display: none;
        }

        .share-info {
            width: 194px;
            margin-top: 10px;
            padding: 14px;

            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);

            font-size: 13px;
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            background: var(--green);
            color: white;
            padding: 70px 0 50px;
        }

        .footer-content {
            width: 81%;
            max-width: 1160px;
            margin: auto;

            display: grid;
            grid-template-columns: 2fr 0.6fr 0.7fr 0.5fr;
            gap: 45px;
        }

        .footer-brand {
            display: flex;
            align-items: flex-start;
            gap: 40px;
        }

        .footer-brand img {
            width: 100px;
            height: auto;
        }

        .footer-brand p {
            max-width: 245px;
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-menu h3 {
            color: var(--yellow);
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .footer-menu a {
            display: block;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .footer-menu a:hover {
            color: var(--yellow);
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
            margin-top: 100px;
            text-align: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.65);
        }

        /* TABLET */

        @media (max-width: 1100px) {
            .ticket-info {
                padding: 25px 35px;
            }

            .detail-item h4 {
                font-size: 20px;
            }

            .booking-code {
                font-size: 26px;
            }

            .ticket-header {
                padding: 15px 35px;
            }

            .footer-content {
                gap: 25px;
            }

            .footer-brand {
                gap: 20px;
            }
        }

        /* MOBILE */

        @media (max-width: 768px) {
            .hero {
                min-height: 330px;
            }

            .hero-content {
                width: 90%;
                padding-top: 35px;
            }

            .back {
                font-size: 21px;
                gap: 10px;
            }

            .back svg {
                width: 28px;
                height: 28px;
            }

            .judul {
                margin-top: 65px;
            }

            .breadcrumb {
                font-size: 13px;
                padding: 7px 12px;
            }

            .judul h1 {
                font-size: 30px;
            }

            .judul p {
                font-size: 14px;
                line-height: 1.6;
            }

            .container {
                width: 90%;
                margin-top: -25px;
                margin-bottom: 40px;
            }

            .ticket-header {
                min-height: 65px;
                padding: 15px 23px;
            }

            .ticket-header img {
                width: 55px;
            }

            .ticket-header h2 {
                font-size: 23px;
            }

            .ticket-body {
                display: block;
                padding: 0;
            }

            .ticket-info {
                padding: 28px 23px;
            }

            .ticket-type {
                margin-bottom: 27px;
            }

            .ticket-type p {
                font-size: 14px;
            }

            .ticket-type h3 {
                font-size: 25px;
            }

            .detail-grid {
                gap: 22px 15px;
            }

            .detail-item p {
                font-size: 12px;
            }

            .detail-item h4 {
                font-size: 16px;
            }

            .ticket-note {
                margin-top: 27px;
                font-size: 11px;
            }

            .ticket-qr {
                border-left: none;
                border-top: 1px dashed var(--green);
                padding: 35px 15px;
            }

            .qr-image {
                width: 270px;
                margin: -20px auto -10px;
            }

            .booking-label {
                font-size: 14px;
            }

            .booking-code {
                font-size: 26px;
            }

            .ticket-status {
                font-size: 13px;
            }

            .actions {
                gap: 10px;
                margin-top: 25px;
            }

            .button {
                min-width: 0;
                min-height: 45px;
                padding: 11px 14px;
                font-size: 13px;
            }

            .button svg {
                width: 17px;
                height: 17px;
            }

            .share-info {
                width: 145px;
                font-size: 12px;
            }

            footer {
                padding: 45px 0 30px;
            }

            .footer-content {
                width: 90%;
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }

            .footer-brand {
                grid-column: 1 / -1;
            }

            .footer-brand img {
                width: 75px;
            }

            .footer-brand p {
                font-size: 13px;
            }

            .footer-menu h3 {
                font-size: 14px;
            }

            .footer-menu a {
                font-size: 13px;
            }

            .copyright {
                margin-top: 45px;
                font-size: 12px;
            }
        }

        /* CETAK TIKET */

        @media print {
            .hero,
            .actions,
            footer {
                display: none;
            }

            body {
                background: white;
            }

            .container {
                width: 100%;
                margin: 0;
            }

            .ticket {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }

            .ticket-header {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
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
                     stroke-width="2.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M15 18L9 12L15 6"/>

                </svg>

                Kembali

            </a>

            <div class="judul">

                <span class="breadcrumb">
                    Riwayat Pemesanan / E Ticket
                </span>

                <h1>E Ticket</h1>

                <p>
                    Tunjukkan QR Code ini di pintu masuk Alas Pitu.
                </p>

            </div>

        </div>

    </header>

    <!-- KONTEN UTAMA -->

    <main class="container">

        <article class="ticket">

            <!-- HEADER TIKET -->

            <div class="ticket-header">

                <img src="{{ asset('images/logo-alas-pitu.webp') }}"
                     alt="Alas Pitu">

                <h2>E Ticket</h2>

            </div>

            <!-- ISI TIKET -->

            <div class="ticket-body">

                <!-- INFORMASI TIKET -->

                <div class="ticket-info">

                    <div class="ticket-type">

                        <p>Jenis Tiket</p>

                        <h3>{{ $namaTiket }}</h3>

                    </div>

                    <div class="detail-grid">

                        <div class="detail-item">

                            <p>Nama Pemesan</p>

                            <h4>{{ $namaPemesan }}</h4>

                        </div>

                        <div class="detail-item">

                            <p>Jumlah</p>

                            <h4>{{ $jumlahTiket }} Orang</h4>

                        </div>

                        <div class="detail-item">

                            <p>Tanggal Kunjungan</p>

                            <h4>{{ $tanggalKunjungan }}</h4>

                        </div>

                        <div class="detail-item">

                            <p>
                                {{ !empty($jam) ? 'Jam Sesi' : 'Jam Operasional' }}
                            </p>

                            <h4>{{ $jamOperasional }}</h4>

                        </div>

                    </div>

                    <div class="ticket-note">

                        Berlaku hanya pada tanggal kunjungan.
                        Satu QR untuk semua pengunjung dalam pesanan ini.

                    </div>

                </div>

                <!-- QR CODE -->

                <div class="ticket-qr">

                    <img
                        src="data:image/svg+xml;base64,{{ $qrCode }}"
                        alt="QR Code {{ $kodeBooking }}"
                        class="qr-image"
                    >

                    <p class="booking-label">
                        Kode Booking
                    </p>

                    <h3 class="booking-code">
                        {{ $kodeBooking }}
                    </h3>

                    @if ($sudahLewat)

                        <span class="ticket-status expired">
                            Kedaluwarsa
                        </span>

                    @else

                        <span class="ticket-status">
                            Terverifikasi
                        </span>

                    @endif

                </div>

            </div>

        </article>

        <!-- TOMBOL AKSI -->

        <div class="actions">

            @if (view()->exists('pemesanan.unduh'))

                <a href="{{ route('pemesanan.e-ticket', [
                        'kodeBooking' => $kodeBooking,
                        'unduh' => 1
                    ]) }}"
                   class="button button-primary">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 3V15"/>

                        <path d="M7 10L12 15L17 10"/>

                        <path d="M4 16V19
                                 A2 2 0 0 0 6 21
                                 H18
                                 A2 2 0 0 0 20 19V16"/>

                    </svg>

                    Unduh E Ticket

                </a>

            @else

                <button type="button"
                        class="button button-disabled"
                        disabled>

                    Unduh E Ticket

                </button>

            @endif

@php
    $pesanWhatsapp = "🎟️ *E-TICKET ALAS PITU*\n\n"
        . "Jenis Tiket: " . $namaTiket . "\n"
        . "Tanggal Kunjungan: " . $tanggalKunjungan . "\n"
        . "Jumlah: " . $jumlahTiket . " Orang\n"
        . "Jam Kunjungan: " . $jamOperasional . "\n\n"
        . "📍 Alas Pitu Baturraden\n"
        . "Sampai jumpa di Alas Pitu!";
@endphp

<a href="https://wa.me/?text={{ rawurlencode($pesanWhatsapp) }}"
   target="_blank"
   rel="noopener noreferrer"
   class="button button-outline">

    <svg width="21"
         height="21"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.6"
         stroke-linecap="round"
         stroke-linejoin="round">

        <circle cx="18" cy="5" r="3"/>
        <circle cx="6" cy="12" r="3"/>
        <circle cx="18" cy="19" r="3"/>

        <path d="M8.6 10.5L15.4 6.5"/>
        <path d="M8.6 13.5L15.4 17.5"/>

    </svg>

    Bagikan

</a>

        </div>

    </main>

    <!-- FOOTER -->

    <footer>

        <div class="footer-content">

            <div class="footer-brand">

                <img src="{{ asset('images/logo-alas-pitu.webp') }}"
                     alt="Alas Pitu">

                <p>
                    Ajak keluarga dan teman-temanmu berkunjung
                    ke Alas Pitu Baturraden hari ini!
                </p>

            </div>

            <div class="footer-menu">

                <h3>Beranda</h3>

                <a href="{{ url('/') }}">
                    Beranda
                </a>

                <a href="{{ route('event') }}">
                    Event
                </a>

                <a href="{{ url('/') }}#kontak">
                    Kontak
                </a>

            </div>

            <div class="footer-menu">

                <h3>Tentang Kami</h3>

                <a href="{{ route('tentang') }}">
                    Tentang Alas Pitu
                </a>

            </div>

            <div class="footer-menu">

                <h3>Follow Us</h3>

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