@php
    use BaconQrCode\Renderer\ImageRenderer;
    use BaconQrCode\Renderer\Image\SvgImageBackEnd;
    use BaconQrCode\Renderer\RendererStyle\RendererStyle;
    use BaconQrCode\Writer;

    $tanggalLabel = $pesanan->tanggal_kunjungan?->locale('id')->translatedFormat('d F Y') ?? '-';
    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');

    $wahanaList = $pesanan->detailPesanan
        ->map(fn ($detail) => $detail->tiket?->event?->nama_event
            ?? $detail->tiket?->nama_tiket
            ?? 'Tiket Alas Pitu')
        ->unique()
        ->values()
        ->implode(', ');

    $pembayaran = $pesanan->pembayaran;
    $kode = $pesanan->kode_booking;
    $siap = $pesanan->tiketSiap();
    $batal = $pesanan->status === 'dibatalkan';
    $ditolak = !$batal && $pembayaran?->status === 'ditolak';
    $loket = $pembayaran?->metode === 'bayar_di_tempat';
    $menunggu = !$batal && !$siap && !$ditolak && !$loket
        && $pembayaran?->status === 'menunggu' && !empty($pembayaran->bukti_bayar);
    $lewat = $pesanan->tanggal_kunjungan?->format('Y-m-d') < now('Asia/Jakarta')->toDateString();

    $warna = 'pending';
    $tombol = 'Lihat Status';
    $tujuan = route('pemesanan.detail', $kode);

    if ($batal) {
        $warna = 'rejected';
        $statusLabel = 'Dibatalkan';
        $judulStatus = 'Pesanan Dibatalkan';
        $deskripsiStatus = 'Tiket untuk pesanan ini tidak berlaku.';
        $catatanInformasi = 'Buka riwayat untuk melihat pesanan lainnya.';
        $tombol = 'Riwayat Pemesanan';
        $tujuan = route('pemesanan.riwayat');
    } elseif ($siap) {
        $warna = 'success';
        $statusLabel = 'Terverifikasi';
        $judulStatus = 'Pembayaran Berhasil!';
        $deskripsiStatus = 'Terima kasih sudah memesan tiket di Alas Pitu.';
        $catatanInformasi = $lewat
            ? 'Tanggal kunjungan sudah lewat. Tiket ini tidak berlaku lagi.'
            : 'Tunjukkan QR Code kepada petugas pada tanggal kunjungan.';
        $tombol = 'Unduh E Ticket';
        $tujuan = route('pemesanan.e-ticket', ['kodeBooking' => $kode, 'unduh' => 1]);

        $renderer = new ImageRenderer(new RendererStyle(320, 4), new SvgImageBackEnd());
        $qr = base64_encode((new Writer($renderer))->writeString($kode));
    } elseif ($ditolak) {
        $warna = 'rejected';
        $statusLabel = 'Ditolak';
        $judulStatus = 'Bukti Pembayaran Ditolak';
        $deskripsiStatus = $pembayaran->alasan_penolakan ?: 'Petugas belum bisa memverifikasi bukti pembayaranmu.';
        $catatanInformasi = 'Periksa alasan penolakan dan unggah bukti yang sesuai tanpa memesan ulang.';
        $tombol = 'Unggah Ulang Bukti';
        $tujuan = route('pemesanan.unggah-ulang', $kode);
    } elseif (!$pembayaran) {
        $statusLabel = 'Belum Dibayar';
        $judulStatus = 'Lanjutkan Pembayaran';
        $deskripsiStatus = 'Pesananmu sudah tercatat.';
        $catatanInformasi = 'Pilih metode pembayaran untuk melanjutkan.';
        $tombol = 'Bayar Sekarang';
        $tujuan = route('pemesanan.pembayaran', $kode);
    } elseif ($loket && $pembayaran->status === 'menunggu') {
        $statusLabel = 'Bayar di Loket';
        $judulStatus = 'Pemesanan Berhasil!';
        $deskripsiStatus = 'Selesaikan pembayaran langsung di loket Alas Pitu.';
        $catatanInformasi = 'Tunjukkan kode booking kepada petugas loket.';
    } else {
        $statusLabel = 'Menunggu Verifikasi';
        $judulStatus = $menunggu ? 'Bukti Pembayaran Diterima' : 'Menunggu Konfirmasi';
        $deskripsiStatus = $menunggu
            ? 'Terima kasih! Petugas sedang memeriksa bukti pembayaranmu.'
            : 'Periksa detail pesanan untuk melihat status terbaru.';
        $catatanInformasi = 'QR Code akan muncul setelah petugas mengonfirmasi pembayaran.';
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
            --red: #ef4141;
            --text: #292d2a;
            --muted: #777d77;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            background: var(--cream);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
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
            min-height: 350px;
            overflow: hidden;
            background: url("{{ asset('images/hero-alas-pitu.webp') }}")
                center 48% / cover no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(255,239,185,.96),
                rgba(255,239,185,.78) 48%,
                rgba(255,239,185,.08)
            );
        }

        .hero-inner {
            position: relative;
            width: min(1000px, calc(100% - 40px));
            min-height: 350px;
            margin: auto;
            padding: 55px 20px 30px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
            color: var(--green);
            font-size: 17px;
        }

        .back-link svg {
            width: 23px;
            height: 23px;
        }

        .hero-label {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 30px;
            background: var(--yellow);
            color: var(--green);
            font-size: 13px;
        }

        .hero h1 {
            margin: 10px 0 5px;
            color: var(--green);
            font-size: 31px;
        }

        .hero p {
            margin: 0;
            color: #31543d;
            font-size: 13px;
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
            margin: -30px auto 0;
            padding: 12px 25px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 9px rgba(40,58,43,.15);
        }

        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #999;
            font-size: 12px;
            white-space: nowrap;
        }

        .step-number {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #d3d3d3;
            color: #777;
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
            height: 30px;
            background: #ddd;
        }

        /* MAIN */

        .main-wrap {
            width: min(1000px, calc(100% - 40px));
            margin: 52px auto 100px;
        }

        .confirmation-card {
            display: grid;
            grid-template-columns: minmax(0,.95fr) minmax(0,1.05fr);
            gap: 35px;
            padding: 45px;
            border: 1px solid #e8e5d9;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 18px rgba(35,66,54,.18);
        }

        /* LEFT STATUS */

        .success-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding-right: 28px;
            border-right: 1px solid #dedfd9;
            text-align: center;
        }

        .status-pill {
            display: inline-block;
            margin-bottom: 15px;
            padding: 5px 12px;
            border-radius: 30px;
            background: #eef3e9;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .status-pill.pending {
            background: #fff0bd;
            color: #8b6815;
        }

        .status-pill.rejected {
            background: #fde5e2;
            color: #a33a2e;
        }

        .status-icon {
            display: grid;
            place-items: center;
            width: 125px;
            height: 125px;
            margin-bottom: 18px;
            border-radius: 50%;
        }

        .status-icon svg {
            width: 70px;
            height: 70px;
        }

        .status-icon.pending {
            background: var(--yellow);
            color: white;
        }

        .status-icon.rejected {
            background: var(--red);
            color: white;
        }

        .status-icon.success {
            position: relative;
            background: var(--green-soft);
        }

        .status-icon.success img {
            position: relative;
            z-index: 1;
            width: 105px;
            height: 105px;
            object-fit: contain;
        }

        .success-panel h2 {
            margin: 0 0 7px;
            font-size: 20px;
            font-weight: 800;
        }

        .success-description {
            max-width: 330px;
            margin: 0;
            color: #646b65;
            font-size: 12px;
            line-height: 1.7;
        }

        /* PROOF INFORMATION */

        .proof-card {
            display: flex;
            align-items: center;
            gap: 12px;
            width: min(100%, 285px);
            min-height: 58px;
            margin: 20px 0;
            padding: 10px 12px;
            border: 1px solid #b9cbbd;
            border-radius: 8px;
            background: white;
            text-align: left;
        }

        .proof-icon {
            display: grid;
            flex: 0 0 38px;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 7px;
            background: var(--green-soft);
        }

        .proof-icon img {
            width: 21px;
            height: 21px;
            object-fit: contain;
        }

        .proof-copy {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .proof-copy strong {
            color: var(--green);
            font-size: 10px;
        }

        .proof-copy small {
            color: #888;
            font-size: 9px;
        }

        /* BOOKING CODE */

        .booking-code-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: min(100%, 275px);
            margin: 20px 0 28px;
            padding: 10px 14px;
            border-radius: 6px;
            background: var(--green-soft);
            color: var(--green);
        }

        .booking-code-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .booking-code-content small {
            font-size: 10px;
        }

        .booking-code-content strong {
            overflow-wrap: anywhere;
            font-size: 16px;
            font-weight: 800;
        }

        .booking-code-content strong {
            user-select: all;
            cursor: text;
            overflow-wrap: anywhere;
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
            gap: 8px;
            min-height: 39px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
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

        /* RIGHT DETAIL */

        .detail-panel {
            min-width: 0;
            padding-top: 12px;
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
            gap: 10px;
            padding: 12px 18px;
            background: var(--green);
            color: white;
        }

        .detail-card-header h3 {
            margin: 0;
            font-size: 14px;
        }

        .visit-date {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
        }

        .visit-date img {
            width: 15px;
            height: 15px;
            object-fit: contain;
        }

        .detail-card-body {
            padding: 22px;
        }

        /* QR LAYOUT */

        .booking-details-layout {
            display: grid;
            grid-template-columns: 155px minmax(0,1fr);
            align-items: center;
            gap: 18px;
        }

        .booking-qr-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding-right: 15px;
            border-right: 1px solid #dedfd9;
            text-align: center;
        }

        .qr-frame {
            position: relative;
            display: grid;
            place-items: center;
            width: 145px;
            height: 145px;
            padding: 5px;
            overflow: hidden;
            background: white;
        }

        .qr-frame img, .qr-preview {
            display: block;
            width: 100%;
            height: 100%;
        }

        .qr-preview {
            filter: blur(4px);
            opacity: .75;
        }

        .qr-title {
            color: #59625b;
            font-size: 10px;
            font-weight: 700;
        }

        .qr-booking-code {
            max-width: 100%;
            overflow-wrap: anywhere;
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
        }

        .qr-frame-rejected {
            border: 1px dashed #78917e;
            border-radius: 8px;
            background: white;
            color: var(--green);
        }

        .qr-frame-rejected svg {
            width: 48px;
            height: 48px;
        }

        .qr-locked-label {
            color: #777;
            font-size: 10px;
        }

        /* DETAIL ROW */

        .detail-list {
            min-width: 0;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 17px minmax(75px,.85fr) minmax(0,1fr);
            align-items: center;
            gap: 7px;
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
            text-align: right;
        }

        .detail-row.total-row strong {
            font-size: 13px;
            font-weight: 800;
        }

        /* INFORMATION */

        .status-note {
            display: flex;
            gap: 10px;
            margin-top: 22px;
            padding: 11px 13px;
            border-radius: 6px;
            background: var(--green-soft);
            color: #526d55;
            font-size: 10px;
            line-height: 1.5;
        }

        .status-note img {
            flex: 0 0 16px;
            width: 16px;
            height: 16px;
            object-fit: contain;
        }
       .status-note.rejected-note {
        background: #dce9d9;
        color: #526d55;
}

        /* FOOTER */

        .site-footer {
            display: flex;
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
            line-height: 1.5;
        }

        .footer-links {
            display: flex;
            gap: 55px;
        }

        .footer-links strong {
            display: block;
            margin-bottom: 12px;
            color: var(--yellow);
        }

        .footer-links a {
            display: block;
            margin: 8px 0;
            color: white;
        }

        .social-icons {
            display: flex;
            align-items: center;
            gap: 10px;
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
                gap: 25px;
                padding: 32px 25px;
            }

            .booking-details-layout {
                grid-template-columns: 125px minmax(0,1fr);
                gap: 12px;
            }

            .qr-frame {
                width: 120px;
                height: 120px;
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
            }

            .hero h1 {
                font-size: 26px;
            }

            .progress {
                padding: 10px;
                gap: 7px;
            }

            .step {
                gap: 6px;
                font-size: 9px;
            }

            .step-number {
                width: 29px;
                height: 29px;
            }

            .main-wrap {
                width: calc(100% - 28px);
                margin: 32px auto 60px;
            }

            .confirmation-card {
                grid-template-columns: minmax(0,1fr);
                gap: 25px;
                padding: 28px 20px;
            }

            .success-panel {
                padding: 0 0 25px;
                border-right: 0;
                border-bottom: 1px solid #dedfd9;
            }

            .detail-panel {
                padding-top: 0;
            }

            .booking-details-layout {
                grid-template-columns: minmax(0,1fr);
            }

            .booking-qr-section {
                padding: 0 0 18px;
                border-right: 0;
                border-bottom: 1px solid #dedfd9;
            }

            .site-footer {
                justify-content: flex-start;
                gap: 25px;
                padding: 35px 8%;
            }

            .footer-brand,
            .footer-links {
                width: 100%;
            }

            .footer-links {
                justify-content: space-between;
                gap: 15px;
            }
        }

        @media (max-width: 420px) {
            .confirmation-card {
                padding: 23px 14px;
            }

            .detail-card-body {
                padding: 15px 10px;
            }

            .detail-row {
                grid-template-columns: 15px minmax(65px,.8fr) minmax(0,1.2fr);
                gap: 5px;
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

        .success-description, .detail-row strong { overflow-wrap: anywhere; }
        .detail-panel, .detail-list, .detail-row { min-width: 0; }
        .qr-frame:not(.qr-frame-rejected) { padding: 0; display: block; }
        .status-icon.success { background: transparent; }
        .status-icon.success img { width: 100%; height: 100%; }

        @media (min-width: 1100px) {
            .main-wrap { width: min(1240px, 90%); margin: 66px auto 145px; }
            .confirmation-card { padding: 60px 48px; min-height: 600px; align-items: center; gap: 44px; }
            .success-panel { padding-right: 40px; min-height: 465px; }
            .status-icon { width: 155px; height: 155px; }
            .success-panel h2 { font-size: 24px; }
            .success-description, .button { font-size: 14px; }
            .button { min-height: 45px; }
            .detail-row, .status-note { font-size: 12px; }
            .site-footer { justify-content: space-around; font-size: 14px; padding: 70px 7% 48px; }
        }

        @media (max-width: 970px) {
            .booking-details-layout { grid-template-columns: minmax(0, 1fr); }
            .booking-qr-section { border: 0; padding: 0 0 14px; }
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            .hero,
            .progress,
            .site-footer,
            .actions {
                display: none !important;
            }

            body {
                background: white;
            }

            .main-wrap {
                width: 100%;
                margin: 0;
            }

            .confirmation-card {
                box-shadow: none;
                break-inside: avoid;
            }
        }
        
    </style>
</head>

<body>

    <!-- HERO -->
    <header class="hero">
        <div class="hero-inner">

            <a href="{{ route('pemesanan.create', ['tiket' => $pesanan->detailPesanan->first()?->tiket_id]) }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M15 4L7 12L15 20"
                        stroke="currentColor"
                        stroke-width="2.4"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>
                Kembali
            </a>

            <span class="hero-label">Event / Pemesanan</span>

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

        <div class="step active">
            <span class="step-number">3</span>
            <span>Konfirmasi</span>
        </div>

    </nav>

    <!-- MAIN -->
    <main class="main-wrap">

        <section class="confirmation-card">

            <!-- LEFT: STATUS -->
            <div class="success-panel">

                @unless ($siap)
                    <span class="status-pill {{ $warna }}">{{ $statusLabel }}</span>
                @endunless

                @if ($siap)

                    <div class="status-icon success">
                        <img
                            src="{{ asset('images/konfirmasi/success-check.webp') }}"
                            alt="Pembayaran berhasil"
                        >
                    </div>

                @elseif ($ditolak || $batal)

                    <div class="status-icon rejected">
                        <svg viewBox="0 0 100 100" fill="none">
                            <path
                                d="M27 27L73 73M73 27L27 73"
                                stroke="white"
                                stroke-width="8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                @else

                    <div class="status-icon pending">
                        <svg viewBox="0 0 100 100" fill="none">
                            <circle
                                cx="50"
                                cy="50"
                                r="30"
                                stroke="white"
                                stroke-width="7"
                            />
                            <path
                                d="M50 32V51L64 60"
                                stroke="white"
                                stroke-width="7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </div>

                @endif

                <h2>{{ $judulStatus }}</h2>

                <p class="success-description">
                    {{ $deskripsiStatus }}
                </p>

                @if ($menunggu)
                    <div class="proof-card">
                        <span class="proof-icon">
                            <img src="{{ asset('images/gallery.png') }}" alt="">
                        </span>
                        <span class="proof-copy">
                            <strong>Bukti pembayaran {{ strtoupper($pembayaran->metode) }}</strong>
                            <small>
                                @if ($pembayaran->tanggal_bayar)
                                    Diunggah {{ $pembayaran->tanggal_bayar->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                @else
                                    Menunggu pemeriksaan petugas
                                @endif
                            </small>
                        </span>
                    </div>
                @else
                    <div class="booking-code-box">
                        <div class="booking-code-content">
                            <small>Kode Booking</small>
                            <strong title="Pilih kode, lalu salin">{{ $kode }}</strong>
                        </div>
                    </div>
                @endif

                <div class="actions">
                    <a href="{{ $tujuan }}" class="button button-primary">
                        @if ($siap)
                            <img src="{{ asset('images/konfirmasi/download.png') }}" alt="">
                        @elseif ($ditolak)
                            <svg width="21"
     height="21"
     viewBox="0 0 24 24"
     fill="white"
     xmlns="http://www.w3.org/2000/svg">

    <path d="M19.35 10.04A7.49 7.49 0 0 0
             5.5 8A6 6 0 0 0 6 20H19
             A5 5 0 0 0 19.35 10.04Z"/>

    <path d="M12 21V11M8 15L12 11L16 15"
          stroke="#205b3e"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
          fill="none"/>

</svg>
                        @endif
                        {{ $tombol }}
                    </a>

                    <a href="{{ url('/') }}" class="button button-outline">

                        <img
                            src="{{ asset('images/konfirmasi/home.png') }}"
                            alt=""
                        >

                        Kembali ke Beranda

                    </a>

                </div>

            </div>

            <!-- RIGHT: DETAIL PESANAN -->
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

                        <div class="booking-details-layout">

                            <!-- QR BOOKING -->
                            <div class="booking-qr-section">

                                @if ($siap)
                                    <a class="qr-frame" href="{{ route('pemesanan.e-ticket', $kode) }}">
                                        <img src="data:image/svg+xml;base64,{{ $qr }}" alt="Buka E Ticket {{ $kode }}">
                                    </a>
                                    <span class="qr-title">{{ $lewat ? 'Tanggal kunjungan sudah lewat' : 'Pindai saat masuk' }}</span>
                                @elseif ($menunggu)
                                    {{-- Ilustrasi tanpa data pesanan --}}
                                    <div class="qr-frame">
                                        <svg class="qr-preview" viewBox="0 0 100 100" aria-hidden="true">
                                            <path fill="none" stroke="#111" stroke-width="6"
                                                d="M5 5h24v24H5z M71 5h24v24H71z M5 71h24v24H5z
                                                   M12 17h10 M78 17h10 M12 83h10
                                                   M39 2v18h13V6h10v25H42v13H20v10H3
                                                   M2 39h9v23h22V50h19v12h20V48h22V37H59
                                                   M40 99V70h15v21h13V72h14V58h14v22H78v15h20"/>
                                        </svg>
                                    </div>
                                    <span class="qr-title">Menunggu verifikasi</span>
                                    <span class="qr-booking-code">{{ $kode }}</span>
                                @else
                                    <div class="qr-frame qr-frame-rejected">

                                        <svg viewBox="0 0 24 24" fill="none">
                                            <rect
                                                x="5" y="10" width="14" height="11"
                                                rx="2"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            />

                                            <path
                                                d="M8 10V7a4 4 0 0 1 8 0v3"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            />

                                            <circle
                                                cx="12" cy="15.5" r="1.2"
                                                fill="currentColor"
                                            />
                                        </svg>

                                    </div>

                                    <span class="qr-locked-label">QR Code belum tersedia</span>
                                @endif
                            </div>

                            <!-- DETAIL LIST -->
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
                                        />
                                    </svg>

                                    <span>Tanggal</span>

                                    <strong>{{ $tanggalLabel }}</strong>

                                </div>

                                <!-- JUMLAH TIKET -->
                                <div class="detail-row">

                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M4 7a2 2 0 0 0 0 4v2a2 2 0 0 0 0 4h16a2 2 0 0 0 0-4v-2a2 2 0 0 0 0-4H4z"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                        />
                                    </svg>

                                    <span>Jumlah Tiket</span>

                                    <strong>
                                        {{ number_format($jumlahTiket, 0, ',', '.') }} Tiket
                                    </strong>

                                </div>

                                <!-- TOTAL -->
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
                                    </svg>

                                    <span>Total Pembayaran</span>

                                    <strong>
                                        Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>

                <!-- INFORMATION -->
                <div class="status-note {{ ($ditolak || $batal) ? 'rejected-note' : '' }}">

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

        <nav class="footer-links">

            <div>
                <strong>Beranda</strong>
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('event') }}">Event</a>
                <a href="{{ url('/') }}#kontak">Kontak</a>
            </div>

            <div>
                <strong>Tentang Kami</strong>
                <a href="{{ route('tentang') }}">Tentang Alas Pitu</a>
            </div>

            <div>
                <strong>Follow Us</strong>

                <div class="social-icons">

                    <a href="https://www.instagram.com/alaspitu_baturraden" target="_blank" rel="noopener"><img
                        src="{{ asset('images/icon-instagram.png') }}"
                        alt="Instagram"
                    ></a>

                    <a href="https://www.tiktok.com/@alaspitubaturraden" target="_blank" rel="noopener"><img
                        src="{{ asset('images/icon-tiktok.png') }}"
                        alt="TikTok"
                    ></a>

                    <a href="https://www.google.com/maps/search/?api=1&query=Alas+Pitu+Baturraden" target="_blank" rel="noopener"><img
                        src="{{ asset('images/icon-location.png') }}"
                        alt="Lokasi"
                    ></a>
                    @include('pengunjung.ikon-wa')

                </div>

            </div>

        </nav>

        <div class="copyright">
            Copyright © {{ now()->year }}
        </div>

    </footer>
@include('pengunjung.tombol-wa')
</body>
</html>
