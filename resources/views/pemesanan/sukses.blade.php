
@php
    $bulanIndonesia = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $tanggalKunjungan = $pesanan->tanggal_kunjungan;
    $tanggalLabel = $tanggalKunjungan
        ? $tanggalKunjungan->format('d') . ' ' .
          $bulanIndonesia[(int) $tanggalKunjungan->format('n')] . ' ' .
          $tanggalKunjungan->format('Y')
        : '-';

    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');

    $wahanaList = $pesanan->detailPesanan
        ->map(fn ($detail) => $detail->tiket?->event?->nama_event
            ?? $detail->tiket?->nama_tiket
            ?? 'Tiket Alas Pitu')
        ->unique()
        ->values()
        ->implode(', ');

    $statusPembayaran = $pesanan->pembayaran?->status;
    $metodePembayaran = $pesanan->pembayaran?->metode;

    $pembayaranBerhasil = $statusPembayaran === 'diterima'
        || $pesanan->status === 'terkonfirmasi';

    $pembayaranDitolak = $statusPembayaran === 'ditolak';
    $bayarDiLoket = $metodePembayaran === 'bayar_di_tempat';

    if ($pembayaranBerhasil) {
        $statusLabel = 'Pembayaran Terverifikasi';
        $judulStatus = 'Pembayaran Berhasil!';
        $deskripsiStatus = 'Terima kasih telah melakukan pemesanan. E-Ticket kamu sudah siap digunakan.';
        $catatanInformasi = 'Simpan kode booking dan tunjukkan kepada petugas saat memasuki wahana.';
    } elseif ($pembayaranDitolak) {
        $statusLabel = 'Pembayaran Ditolak';
        $judulStatus = 'Pembayaran Perlu Diperiksa';
        $deskripsiStatus = 'Bukti pembayaran belum dapat diterima. Silakan hubungi petugas Alas Pitu untuk bantuan.';
        $catatanInformasi = 'Simpan kode booking dan hubungi petugas Alas Pitu untuk menyelesaikan pembayaran.';
    } elseif ($bayarDiLoket) {
        $statusLabel = 'Bayar di Loket';
        $judulStatus = 'Pemesanan Berhasil!';
        $deskripsiStatus = 'Pesanan kamu sudah tercatat. Selesaikan pembayaran langsung di loket Alas Pitu.';
        $catatanInformasi = 'Tunjukkan kode booking kepada petugas loket untuk menyelesaikan pembayaran.';
    } else {
        $statusLabel = 'Menunggu Verifikasi';
        $judulStatus = 'Pemesanan Berhasil!';
        $deskripsiStatus = 'Bukti pembayaran sudah diterima dan sedang menunggu verifikasi petugas.';
        $catatanInformasi = 'Simpan kode booking ini. Pesanan dapat digunakan setelah pembayaran terverifikasi.';
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#205b3e">
    <title>{{ $judulStatus }} | Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #205b3e;
            --green-dark: #17482f;
            --green-soft: #dce9d9;
            --cream: #fffdf2;
            --yellow: #ffc400;
            --text: #292d2a;
            --muted: #777d77;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            background: var(--cream);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        /* HERO */
        .hero {
            position: relative;
            min-height: 352px;
            overflow: hidden;
            background: url("{{ asset('images/hero-alas-pitu.webp') }}") center 48% / cover no-repeat;
        }

        .hero::before {
            position: absolute;
            inset: 0;
            content: '';
            background: linear-gradient(
                90deg,
                rgba(255, 239, 185, .96) 0%,
                rgba(255, 239, 185, .83) 36%,
                rgba(255, 239, 185, .42) 62%,
                rgba(255, 239, 185, .05) 100%
            );
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            width: min(1000px, calc(100% - 40px));
            min-height: 352px;
            margin: 0 auto;
            padding: 58px 22px 30px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 52px;
            color: var(--green);
            font-size: 18px;
            font-weight: 500;
        }

        .back-link svg {
            width: 24px;
            height: 24px;
        }

        .hero-label {
            display: inline-block;
            margin-bottom: 10px;
            padding: 5px 14px;
            border-radius: 30px;
            background: var(--yellow);
            color: #31543d;
            font-size: 14px;
        }

        .hero h1 {
            margin: 0;
            color: var(--green);
            font-size: 31px;
            font-weight: 700;
            letter-spacing: -.8px;
            line-height: 1.2;
        }

        .hero p {
            margin: 8px 0 0;
            color: #31543d;
            font-size: 14px;
        }

        /* PROGRESS */
        .progress {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: min(614px, calc(100% - 32px));
            min-height: 62px;
            margin: -31px auto 0;
            padding: 12px 30px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 9px rgba(40, 58, 43, .15);
        }

        .step {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #999a91;
            font-size: 13px;
            white-space: nowrap;
        }

        .step-number {
            display: inline-flex;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #d3d3ca;
            color: #85867e;
            font-size: 16px;
        }

        .step.active {
            color: var(--green);
            font-weight: 700;
        }

        .step.active .step-number {
            background: var(--green);
            color: white;
        }

        .step-divider {
            width: 1px;
            height: 34px;
            background: #d5d2c8;
        }

        /* MAIN CARD */
        .main-wrap {
            width: min(1000px, calc(100% - 40px));
            margin: 52px auto 118px;
        }

        .confirmation-card {
            display: grid;
            grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
            align-items: stretch;
            gap: 38px;
            padding: 52px 48px;
            border: 1px solid #e8e5d9;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 18px rgba(35, 66, 54, .18);
        }

        /* SUCCESS PANEL */
        .success-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: 8px 28px 8px 0;
            border-right: 1px solid #dedfd9;
            text-align: center;
        }

        .success-art {
            position: relative;
            display: grid;
            place-items: center;
            width: 190px;
            height: 160px;
            margin-bottom: 16px;
        }

        .success-art .confetti {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .success-art .success-check {
            position: relative;
            z-index: 1;
            width: 130px;
            height: 130px;
            object-fit: contain;
        }

        .success-panel h2 {
            margin: 0 0 5px;
            color: #262a27;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.35;
        }

        .success-description {
            max-width: 340px;
            margin: 0;
            color: #646b65;
            font-size: 12px;
            line-height: 1.6;
        }

        .status-pill {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 10px;
            border-radius: 30px;
            background: #eef3e9;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .status-pill.pending {
            background: #fff2cc;
            color: #8b6815;
        }

        .status-pill.rejected {
            background: #fde5e2;
            color: #a33a2e;
        }

        /* BOOKING CODE */
        .booking-code-box {
            width: min(100%, 255px);
            margin: 18px 0 28px;
            padding: 8px 14px 10px;
            border-radius: 6px;
            background: var(--green-soft);
            color: var(--green);
        }

        .booking-code-label {
            display: block;
            margin-bottom: 1px;
            font-size: 11px;
            font-weight: 700;
        }

        .booking-code-value {
            display: inline-block;
            max-width: calc(100% - 34px);
            overflow-wrap: anywhere;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: .2px;
            vertical-align: middle;
        }

        .copy-button {
            display: inline-grid;
            place-items: center;
            width: 27px;
            height: 27px;
            margin-left: 3px;
            padding: 0;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: var(--green);
            cursor: pointer;
            vertical-align: middle;
        }

        .copy-button:hover {
            background: rgba(32, 91, 62, .1);
        }

        .copy-button svg {
            width: 18px;
            height: 18px;
        }

        /* BUTTONS */
        .actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 39px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: background .18s ease, transform .18s ease;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button img {
            width: 16px;
            height: 16px;
            object-fit: contain;
        }

        .button-primary {
            background: var(--green);
            color: white;
        }

        .button-primary:hover {
            background: var(--green-dark);
        }

        .button-outline {
            border-color: #4c8964;
            background: white;
            color: var(--green);
        }

        .button-outline:hover {
            background: #f2f7f1;
        }

        /* DETAIL PANEL */
        .detail-panel {
            min-width: 0;
            padding: 16px 0 0;
        }

        .detail-card {
            overflow: hidden;
            border-radius: 8px;
            background: #f7f7f5;
        }

        .detail-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 43px;
            padding: 10px 22px;
            background: var(--green);
            color: white;
        }

        .detail-card-header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .visit-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #f5f4e9;
            font-size: 9px;
            white-space: nowrap;
        }

        .visit-date img {
            width: 14px;
            height: 14px;
            object-fit: contain;
        }

        .detail-card-body {
            padding: 22px;
        }

        .detail-list {
            min-width: 0;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 18px minmax(105px, .85fr) minmax(0, 1fr);
            align-items: center;
            gap: 9px;
            min-height: 42px;
            border-bottom: 1px solid #e5e6e2;
            color: #626862;
            font-size: 10px;
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-row svg {
            width: 15px;
            height: 15px;
            color: var(--green);
        }

        .detail-row strong {
            overflow-wrap: anywhere;
            color: #414741;
            font-size: 10px;
            font-weight: 600;
            text-align: right;
        }

        .detail-row.total-row strong {
            color: #3c423d;
            font-size: 13px;
            font-weight: 800;
        }

        .status-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 24px;
            padding: 11px 13px;
            border-radius: 6px;
            background: var(--green-soft);
            color: #526d55;
            font-size: 10px;
            line-height: 1.55;
        }

        .status-note img {
            flex: 0 0 16px;
            width: 16px;
            height: 16px;
            margin-top: 1px;
            object-fit: contain;
        }

        /* FOOTER */
        .site-footer {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            flex-wrap: wrap;
            gap: 55px;
            margin-top: auto;
            padding: 48px 7% 34px;
            background: var(--green);
            color: white;
            font-size: 11px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .footer-brand img {
            width: 78px;
            height: auto;
        }

        .footer-brand p {
            max-width: 190px;
            margin: 0;
            line-height: 1.5;
        }

        .footer-links {
            display: flex;
            gap: 65px;
        }

        .footer-links strong {
            display: block;
            margin-bottom: 12px;
            color: var(--yellow);
            font-weight: 600;
        }

        .footer-links a {
            display: block;
            margin: 8px 0;
            color: white;
        }

        .footer-links a:hover {
            color: var(--yellow);
        }

        .social-icons {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        .social-icons img {
            width: 16px;
            height: 16px;
            object-fit: contain;
        }

        .copyright {
            width: 100%;
            margin-top: 18px;
            color: #a8c6b2;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .confirmation-card {
                gap: 28px;
                padding: 42px 30px;
            }

            .success-panel {
                padding-right: 24px;
            }

            .detail-card-body {
                padding: 20px 16px;
            }

            .detail-row {
                grid-template-columns: 17px minmax(90px, .8fr) minmax(0, 1fr);
                gap: 7px;
            }
        }

        @media (max-width: 700px) {
            .hero,
            .hero-inner {
                min-height: 290px;
            }

            .hero-inner {
                padding: 34px 8px 25px;
            }

            .back-link {
                margin-bottom: 40px;
                font-size: 16px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .hero p {
                max-width: 330px;
                font-size: 12px;
            }

            .progress {
                margin-bottom: 0;
                padding: 10px 13px;
                gap: 8px;
            }

            .step {
                gap: 7px;
                font-size: 10px;
            }

            .step-number {
                width: 30px;
                height: 30px;
                flex-basis: 30px;
                font-size: 13px;
            }

            .step-divider {
                height: 28px;
            }

            .main-wrap {
                width: calc(100% - 28px);
                margin: 32px auto 65px;
            }

            .confirmation-card {
                grid-template-columns: 1fr;
                gap: 25px;
                padding: 30px 22px;
            }

            .success-panel {
                padding: 0 0 28px;
                border-right: 0;
                border-bottom: 1px solid #dedfd9;
            }

            .detail-panel {
                padding-top: 0;
            }

            .site-footer {
                justify-content: flex-start;
                gap: 28px;
                padding: 38px 8%;
            }

            .footer-brand {
                width: 100%;
            }

            .footer-links {
                width: 100%;
                justify-content: space-between;
                gap: 18px;
            }
        }

        @media (max-width: 420px) {
            .progress {
                padding: 9px 8px;
            }

            .step {
                gap: 5px;
                font-size: 9px;
            }

            .step-number {
                width: 27px;
                height: 27px;
                flex-basis: 27px;
            }

            .confirmation-card {
                padding: 26px 15px;
            }

            .detail-card-header {
                padding: 10px 13px;
            }

            .detail-card-header h3 {
                font-size: 12px;
            }

            .visit-date {
                font-size: 8px;
            }

            .detail-card-body {
                padding: 20px 14px;
            }

            .detail-row {
                grid-template-columns: 16px minmax(76px, .8fr) minmax(0, 1.2fr);
                gap: 6px;
                font-size: 9px;
            }

            .detail-row strong {
                font-size: 9px;
            }

            .actions {
                flex-direction: column;
            }

            .button {
                width: 100%;
            }

            .footer-links {
                flex-wrap: wrap;
            }
        }

        /* PRINT / DOWNLOAD */
        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                min-height: auto;
                background: white;
            }

            .hero,
            .progress,
            .site-footer,
            .actions {
                display: none !important;
            }

            .main-wrap {
                width: 100%;
                margin: 0;
            }

            .confirmation-card {
                grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
                gap: 25px;
                padding: 24px;
                border: 1px solid #ddd;
                box-shadow: none;
                break-inside: avoid;
            }

            .success-panel {
                border-right: 1px solid #dedfd9;
                border-bottom: 0;
                padding-right: 20px;
            }

            .status-note {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <header class="hero">
        <div class="hero-inner">

            <a href="{{ route('pemesanan.create') }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M15 4L7 12L15 20"
                        stroke="currentColor"
                        stroke-width="2.4"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>
                <span>Kembali</span>
            </a>

            <div>
                <span class="hero-label">Event / Pemesanan</span>
            </div>

            <h1>Pemesanan Alas Pitu</h1>
            <p>Pilih pengalaman seru dan pesan kunjunganmu dengan mudah.</p>

        </div>
    </header>

    <!-- PROGRESS -->
    <nav class="progress" aria-label="Tahapan pemesanan">

        <div class="step">
            <span class="step-number">1</span>
            <span>Detail Tiket</span>
        </div>

        <span class="step-divider"></span>

        <div class="step">
            <span class="step-number">2</span>
            <span>Pembayaran</span>
        </div>

        <span class="step-divider"></span>

        <div class="step active" aria-current="step">
            <span class="step-number">3</span>
            <span>Konfirmasi</span>
        </div>

    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-wrap">

        <section class="confirmation-card">

            <!-- LEFT: SUCCESS -->
            <div class="success-panel">

                <div class="success-art">
                    <img
                        src="{{ asset('images/konfirmasi/confetti.webp') }}"
                        class="confetti"
                        alt=""
                    >

                    <img
                        src="{{ asset('images/konfirmasi/success-check.webp') }}"
                        class="success-check"
                        alt="Berhasil"
                    >
                </div>

                <h2>{{ $judulStatus }}</h2>

                <p class="success-description">
                    {{ $deskripsiStatus }}
                </p>

                <span class="status-pill {{ $pembayaranDitolak ? 'rejected' : ((!$pembayaranBerhasil && !$bayarDiLoket) ? 'pending' : '') }}">
                    {{ $statusLabel }}
                </span>

                <!-- BOOKING CODE -->
                <div class="booking-code-box">

                    <span class="booking-code-label">
                        Kode Booking
                    </span>

                    <span class="booking-code-value" id="kode-booking">
                        {{ $pesanan->kode_booking }}
                    </span>

                    <button
                        type="button"
                        class="copy-button"
                        id="copy-booking"
                        aria-label="Salin kode booking"
                        title="Salin kode booking"
                    >
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect
                                x="8" y="8" width="12" height="13"
                                rx="2"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M16 8V5.5A1.5 1.5 0 0 0 14.5 4h-9A1.5 1.5 0 0 0 4 5.5v11A1.5 1.5 0 0 0 5.5 18H8"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                        </svg>
                    </button>

                </div>

                <!-- BUTTONS -->
                <div class="actions">

                    <button
                        type="button"
                        class="button button-primary"
                        id="download-ticket"
                    >
                        <img
                            src="{{ asset('images/konfirmasi/download.png') }}"
                            alt=""
                        >

                        {{ $pembayaranBerhasil ? 'Download E-Ticket' : 'Download Bukti Pesanan' }}
                    </button>

                    <a href="{{ url('/') }}" class="button button-outline">
                        <img
                            src="{{ asset('images/konfirmasi/home.png') }}"
                            alt=""
                        >

                        Kembali ke Beranda
                    </a>

                </div>

            </div>

            <!-- RIGHT: ORDER DETAILS -->
            <div class="detail-panel">

                <section class="detail-card">

                    <div class="detail-card-header">

                        <h3>Detail Pesanan</h3>

                        <span class="visit-date">
                            <img
                                src="{{ asset('images/konfirmasi/calendar.png') }}"
                                alt=""
                            >

                            {{ $tanggalLabel }}
                        </span>

                    </div>

                    <div class="detail-card-body">

                        <div class="detail-list">

                            <!-- NAMA PEMESAN -->
                            <div class="detail-row">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle
                                        cx="12" cy="8" r="3.5"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />

                                    <path
                                        d="M5 20c.5-3.2 3.2-5 7-5s6.5 1.8 7 5"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                    />
                                </svg>

                                <span>Nama Pemesan</span>

                                <strong>
                                    {{ $pesanan->user?->nama ?? '-' }}
                                </strong>

                            </div>

                            <!-- WAHANA -->
                            <div class="detail-row">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M4 6.5l5-2 6 2 5-2v13l-5 2-6-2-5 2v-13z"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linejoin="round"
                                    />

                                    <path
                                        d="M9 4.5v13M15 6.5v13"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />
                                </svg>

                                <span>Wahana</span>

                                <strong>
                                    {{ $wahanaList ?: 'Alas Pitu' }}
                                </strong>

                            </div>

                            <!-- TANGGAL -->
                            <div class="detail-row">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect
                                        x="3.5" y="5" width="17" height="16"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />

                                    <path
                                        d="M7.5 3v4M16.5 3v4M4 9.5h16"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                    />
                                </svg>

                                <span>Tanggal</span>

                                <strong>
                                    {{ $tanggalLabel }}
                                </strong>

                            </div>

                            <!-- JUMLAH TIKET -->
                            <div class="detail-row">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M4 7a2 2 0 0 0 0 4v2a2 2 0 0 0 0 4h16a2 2 0 0 0 0-4v-2a2 2 0 0 0 0-4H4z"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />

                                    <path
                                        d="M12 8v2m0 4v2"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                    />
                                </svg>

                                <span>Jumlah Tiket</span>

                                <strong>
                                    {{ number_format($jumlahTiket, 0, ',', '.') }} Tiket
                                </strong>

                            </div>

                            <!-- TOTAL PEMBAYARAN -->
                            <div class="detail-row total-row">

                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect
                                        x="3" y="4" width="18" height="16"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />

                                    <circle
                                        cx="12" cy="12" r="3.5"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />

                                    <path
                                        d="M7 8h.01M17 16h.01"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                        stroke-linecap="round"
                                    />
                                </svg>

                                <span>Total Pembayaran</span>

                                <strong>
                                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </section>

                <!-- INFORMATION -->
                <div class="status-note" role="status">

                    <img
                        src="{{ asset('images/konfirmasi/info-circle.png') }}"
                        alt=""
                    >

                    <span>
                        {{ $catatanInformasi }}
                    </span>

                </div>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="site-footer">

        <div class="footer-brand">

            <img
                src="{{ asset('images/logo-alas-pitu.webp') }}"
                alt="Logo Alas Pitu"
            >

            <p>
                Ajak keluarga dan teman-temanmu berkunjung
                ke Alas Pitu Baturraden hari ini!
            </p>

        </div>

        <nav class="footer-links" aria-label="Navigasi footer">

            <div>
                <strong>Beranda</strong>

                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('pemesanan.create') }}">Event</a>
                <a href="{{ url('/') }}#contact">Contact</a>
            </div>

            <div>
                <strong>Tentang Kami</strong>

                <a href="{{ url('/') }}#tentang">
                    Tentang Alas Pitu
                </a>
            </div>

            <div>
                <strong>Follow Us</strong>

                <div class="social-icons">

                    <img
                        src="{{ asset('images/icon-instagram.png') }}"
                        alt="Instagram"
                    >

                    <img
                        src="{{ asset('images/icon-tiktok.png') }}"
                        alt="TikTok"
                    >

                    <img
                        src="{{ asset('images/icon-location.png') }}"
                        alt="Lokasi"
                    >

                </div>
            </div>

        </nav>

        <div class="copyright">
            Copyright © {{ now()->year }}
        </div>

    </footer>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const copyButton = document.getElementById('copy-booking');

            copyButton?.addEventListener('click', async function () {

                const codeElement = document.getElementById('kode-booking');
                const code = codeElement?.textContent?.trim();

                if (!code) return;

                try {

                    if (navigator.clipboard && window.isSecureContext) {

                        await navigator.clipboard.writeText(code);

                    } else {

                        const temporaryInput = document.createElement('textarea');

                        temporaryInput.value = code;
                        temporaryInput.style.position = 'fixed';
                        temporaryInput.style.opacity = '0';

                        document.body.appendChild(temporaryInput);

                        temporaryInput.select();
                        document.execCommand('copy');

                        temporaryInput.remove();
                    }

                    copyButton.title = 'Tersalin!';
                    copyButton.style.background = 'rgba(32, 91, 62, .14)';

                } catch (error) {

                    window.prompt('Salin kode booking berikut:', code);

                }

            });

            document.getElementById('download-ticket')?.addEventListener('click', function () {
                window.print();
            });

        });
    </script>

</body>
</html>
