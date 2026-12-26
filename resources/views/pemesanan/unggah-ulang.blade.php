@php
  $bulanIndonesia = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $tanggal = $pesanan->tanggal_kunjungan;

    $tanggalLabel = $tanggal
        ? $tanggal->format('d') . ' ' .
          $bulanIndonesia[(int) $tanggal->format('n')] . ' ' .
          $tanggal->format('Y')
        : '-';

    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');

    $jenisTiket = $pesanan->detailPesanan
        ->map(fn ($detail) =>
            $detail->tiket?->kategori === 'Premium'
                ? 'Tiket Premium'
                : 'Tiket Reguler'
        )
        ->unique()
        ->implode(', ');

    $nominalPertama = (int) $jumlahTerverifikasi;
    $totalTagihan = (int) $pesanan->total_harga;
    $sisa = (int) $sisaTagihan;

    $alasanPenolakan = $pembayaranTerakhir->catatan_admin
        ?: 'Bukti pembayaran belum sesuai dengan ketentuan. Silakan periksa kembali nominal dan bukti transfer.';

    $metode = $pembayaranTerakhir->metode === 'qris'
        ? 'QRIS'
        : 'Bayar di Loket';


@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#205b3e">

    <title>Unggah Ulang Pembayaran | Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --green: #205b3e;
            --green-dark: #17482f;
            --green-soft: #dce9d9;
            --cream: #fffdf2;
            --yellow: #ffc400;
            --red: #d94738;
            --red-soft: #fde7e3;
            --text: #292d2a;
            --muted: #777d77;
            --border: #dedfd9;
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

        button,
        input {
            font: inherit;
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 322px;
            overflow: hidden;
            background:
                url("{{ asset('images/hero-alas-pitu.webp') }}")
                center 48% / cover no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(255,239,185,.97),
                rgba(255,239,185,.80) 48%,
                rgba(255,239,185,.12)
            );
        }

        .hero-inner {
            position: relative;
            width: min(1380px, calc(100% - 140px));
            min-height: 322px;
            margin: auto;
            padding: 48px 18px 30px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
            color: var(--green);
            font-size: 17px;
        }

        .back-link svg {
            width: 23px;
            height: 23px;
        }

        .hero-label {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            background: var(--yellow);
            color: var(--green);
            font-size: 12px;
        }

        .hero h1 {
            margin: 10px 0 5px;
            color: var(--green);
            font-size: 29px;
            font-weight: 800;
        }

        .hero p {
            margin: 0;
            color: #31543d;
            font-size: 13px;
        }

        /* MAIN LAYOUT */

        .main-wrap {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, .95fr);
            align-items: start;
            gap: 22px;
            width: min(1380px, calc(100% - 140px));
            margin: -18px auto 85px;
        }

        .left-column {
            display: flex;
            flex-direction: column;
            gap: 15px;
            min-width: 0;
        }

        .card {
            border: 1px solid #ebe9df;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 17px rgba(35,66,54,.12);
        }

        /* PAYMENT SUMMARY CARD */

        .payment-card {
            padding: 22px 26px;
        }

        .rejected-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 22px;
            padding: 13px 14px;
            border-radius: 7px;
            background: var(--red-soft);
            color: #922e24;
        }

        .rejected-alert svg {
            flex: 0 0 19px;
            width: 19px;
            height: 19px;
            margin-top: 1px;
        }

        .rejected-alert strong {
            display: block;
            margin-bottom: 3px;
            font-size: 11px;
        }

        .rejected-alert p {
            margin: 0;
            font-size: 10px;
            line-height: 1.6;
        }

        .section-title {
            margin: 0 0 12px;
            color: var(--green);
            font-size: 14px;
            font-weight: 700;
        }

        /* BILLING */

        .billing-box {
            padding: 17px 22px;
            border: 1px solid #d8d8d2;
            border-radius: 7px;
        }

        .billing-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 13px;
            color: #626862;
            font-size: 11px;
        }

        .billing-row:last-child {
            margin-bottom: 0;
        }

        .billing-row strong {
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
        }

        .billing-divider {
            height: 1px;
            margin: 17px 0;
            background: var(--border);
        }

        .billing-row.remaining span {
            font-weight: 700;
        }

        .billing-row.remaining strong {
            color: var(--red);
            font-size: 16px;
        }

        /* PAYMENT HISTORY */

        .history-section {
            margin-top: 23px;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .history-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 54px;
            padding: 9px 12px;
            border: 1px solid #b9cbbd;
            border-radius: 7px;
            background: #fff;
        }

        .history-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .history-icon {
            display: grid;
            flex: 0 0 42px;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 7px;
            background: var(--green-soft);
            color: var(--green);
        }

        .history-icon svg {
            width: 21px;
            height: 21px;
        }

        .history-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .history-info strong {
            overflow: hidden;
            max-width: 280px;
            color: var(--green);
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .history-info small {
            color: #888;
            font-size: 9px;
        }

        .history-status {
            flex-shrink: 0;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .status-rejected {
            background: #fde5e2;
            color: #a33a2e;
        }

        .status-accepted {
            background: #dcefe0;
            color: var(--green);
        }

        .status-pending {
            background: #fff0bd;
            color: #856510;
        }

        .history-empty {
            padding: 18px;
            border: 1px dashed #c8d3c9;
            border-radius: 7px;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        /* ADDITIONAL PAYMENT */

        .additional-payment {
            margin-top: 23px;
        }

        .additional-description {
            margin: -7px 0 12px;
            color: #777;
            font-size: 10px;
            line-height: 1.5;
        }

        .additional-box {
            padding: 15px 22px;
            border: 1px solid #d8d8d2;
            border-radius: 7px;
        }

        .additional-row {
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 7px 0;
            border-bottom: 1px solid var(--border);
        }

        .additional-row:last-child {
            border-bottom: 0;
        }

        .additional-row span {
            color: #777;
            font-size: 10px;
        }

        .additional-row strong {
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
        }

        .additional-note {
            margin-top: 12px;
            color: #777;
            font-size: 9px;
            line-height: 1.6;
        }

        /* ORDER CARD RIGHT */

        .order-card {
            position: sticky;
            top: 20px;
            padding: 20px 18px;
        }

        .order-card h3 {
            margin: 0 0 17px;
            color: var(--green);
            font-size: 17px;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            min-height: 39px;
            padding: 8px 7px;
            border-bottom: 1px solid #e9e9e4;
            color: #666;
            font-size: 11px;
        }

        .order-row strong {
            color: #343a35;
            font-size: 10px;
            text-align: right;
        }

        .order-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 18px;
            padding: 10px 9px;
            border-radius: 6px;
            background: var(--green-soft);
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
        }

        .order-total strong {
            font-size: 14px;
        }

        /* COUNTDOWN */

        .countdown-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 13px;
            padding: 12px;
            border-radius: 7px;
            background: #fff1c9;
            color: #76612c;
            font-size: 10px;
        }

        .countdown-box svg {
            flex: 0 0 17px;
            width: 17px;
            height: 17px;
        }

        .countdown-box strong {
            color: #51452a;
        }

        /* ORDER BUTTONS */

        .order-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 70px;
        }

        .button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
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

        /* UPLOAD CARD */

        .upload-card {
            padding: 26px;
        }

        .upload-title {
            margin: 0 0 5px;
            color: var(--green);
            font-size: 14px;
            font-weight: 700;
        }

        .upload-description {
            margin: 0 0 21px;
            color: #888;
            font-size: 10px;
            line-height: 1.6;
        }

        .upload-area {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 115px;
            padding: 20px;
            border: 1px dashed #78917e;
            border-radius: 7px;
            background: #fff;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .upload-area:hover {
            background: #f6faf5;
            border-color: var(--green);
        }

        .upload-area.has-file {
            background: #f2f8f1;
            border-color: var(--green);
        }

        .upload-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            margin-bottom: 9px;
            border-radius: 50%;
            background: var(--green-soft);
            color: var(--green);
        }

        .upload-icon svg {
            width: 20px;
            height: 20px;
        }

        .upload-area strong {
            color: var(--green);
            font-size: 10px;
        }

        .upload-area small {
            margin-top: 5px;
            color: #888;
            font-size: 9px;
        }

.upload-area input {
    display: block;
    width: 100%;
    max-width: 300px;
    margin-top: 15px;
    font-family: inherit;
    font-size: 13px;
    color: #205B3E;
    cursor: pointer;
}

.upload-area input::file-selector-button {
    background: #205B3E;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 10px 15px;
    margin-right: 10px;
    font-family: inherit;
    cursor: pointer;
}

.upload-area input::file-selector-button:hover {
    background: #153F2B;
}

        .file-name {
            display: block;
            max-width: 100%;
            margin-top: 8px;
            overflow-wrap: anywhere;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .error-message {
            margin-top: 7px;
            color: var(--red);
            font-size: 10px;
        }

        .upload-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 17px;
        }

        .upload-actions .button {
            width: auto;
            min-width: 135px;
        }

        .button:disabled {
            opacity: .5;
            cursor: not-allowed;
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

        @media(max-width: 900px) {
            .hero-inner,
            .main-wrap {
                width: calc(100% - 50px);
            }

            .main-wrap {
                grid-template-columns: minmax(0, 1fr) 290px;
            }

            .payment-card {
                padding: 20px;
            }

            .order-card {
                padding: 18px 14px;
            }

            .footer-links {
                gap: 25px;
            }
        }

        @media(max-width: 700px) {
            .hero,
            .hero-inner {
                min-height: 300px;
            }

            .hero-inner {
                width: calc(100% - 36px);
                padding: 32px 5px 25px;
            }

            .back-link {
                margin-bottom: 40px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .hero-label {
                font-size: 10px;
            }

            .main-wrap {
                display: flex;
                flex-direction: column;
                width: calc(100% - 28px);
                margin: -15px auto 55px;
            }

            .left-column,
            .order-card {
                width: 100%;
            }

            .order-card {
                position: static;
                order: -1;
            }

            .order-actions {
                margin-top: 25px;
            }

            .payment-card,
            .upload-card {
                padding: 20px 17px;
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

        @media(max-width: 420px) {
            .hero h1 {
                font-size: 21px;
            }

            .billing-box,
            .additional-box {
                padding: 14px;
            }

            .history-item {
                gap: 7px;
                padding: 8px;
            }

            .history-icon {
                flex-basis: 35px;
                width: 35px;
                height: 35px;
            }

            .history-info strong {
                max-width: 150px;
            }

            .upload-actions {
                flex-direction: column;
            }

            .upload-actions .button {
                width: 100%;
            }

            .footer-links {
                flex-wrap: wrap;
            }
        }
        /* PERBAIKAN HEADER */

.hero {
    min-height: 440px;
}

.hero-inner {
    width: 86%;
    max-width: 1242px;
    min-height: 440px;
    margin: auto;
    padding: 75px 0 50px;
}

.back-link {
    display: flex;
    align-items: center;
    width: fit-content;
    gap: 25px;
    font-size: 32px;
    font-weight: 400;
    margin-bottom: 95px;
}

.back-link svg {
    width: 45px;
    height: 45px;
}

.hero-label {
    display: block;
    width: fit-content;
    max-width: 100%;
    margin-left: 25px;
    padding: 6px 17px;
    border-radius: 25px;
    background: #FFBF00;
    font-size: 20px;
    font-weight: 400;
}

.hero h1 {
    margin: 10px 0 10px 25px;
    font-size: 40px;
    font-weight: 700;
    letter-spacing: -1px;
}

.hero p {
    margin-left: 25px;
    font-size: 20px;
    color: #205B3E;
}

/* CONTAINER */

.main-wrap {
    width: 86%;
    max-width: 1242px;
    margin: -26px auto 65px;
    display: grid;
    grid-template-columns: minmax(0, 1.76fr) minmax(300px, 1fr);
    gap: 32px;
    align-items: start;
}

.card {
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.09);
}

.left-column {
    gap: 22px;
}

/* RESPONSIVE */

@media (max-width: 900px) {

    .main-wrap {
        grid-template-columns: 1fr;
        width: 92%;
    }

    .hero-inner {
        width: 92%;
    }

    .order-card {
        position: static;
    }
}

@media (max-width: 600px) {

    .hero {
        min-height: 340px;
    }

    .hero-inner {
        min-height: 340px;
        padding: 40px 0 60px;
    }

    .back-link {
        font-size: 22px;
        gap: 12px;
        margin-bottom: 50px;
    }

    .back-link svg {
        width: 30px;
        height: 30px;
    }

    .hero-label {
        margin-left: 0;
        font-size: 12px;
        padding: 7px 12px;
    }

    .hero h1 {
        margin: 12px 0;
        font-size: 26px;
    }

    .hero p {
        margin-left: 0;
        font-size: 14px;
        line-height: 1.6;
    }

    .main-wrap {
        margin-top: -20px;
        gap: 20px;
    }
}
    </style>
</head>

<body>

    <!-- HERO -->
    <header class="hero">
        <div class="hero-inner">

            <a href="{{ route('pemesanan.sukses', $pesanan->kode_booking) }}"
                class="back-link">

                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M15 4L7 12L15 20"
                        stroke="currentColor"
                        stroke-width="2.4"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>

                Kembali
            </a>

            <span class="hero-label">
                Riwayat Pemesanan / Unggah Ulang Bukti Pembayaran
            </span>

            <h1>Unggah Ulang Bukti Pembayaran</h1>

            <p>
                Kirim bukti yang sesuai agar pesananmu bisa diverifikasi.
            </p>

        </div>
    </header>


    <!-- MAIN -->
    <main class="main-wrap">

        <!-- LEFT COLUMN -->
        <div class="left-column">

            <!-- PAYMENT SUMMARY -->
            <section class="card payment-card">

                <!-- REJECTION ALERT -->
                <div class="rejected-alert">

                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10"
                            fill="#a83329"/>

                        <path d="M12 7V13"
                            stroke="white"
                            stroke-width="2"
                            stroke-linecap="round"/>

                        <circle cx="12" cy="17" r="1"
                            fill="white"/>
                    </svg>

                    <div>
                        <strong>Bukti pembayaranmu ditolak</strong>

                        <p>
                            Alasan: {{ $alasanPenolakan }}
                        </p>
                    </div>

                </div>


                <!-- BILLING SUMMARY -->
                <h3 class="section-title">
                    Ringkasan Pembayaran
                </h3>

                <div class="billing-box">

                    <div class="billing-row">
                        <span>Total Tagihan</span>

                        <strong>
                            Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="billing-row">
                        <span>Pembayaran Terverifikasi</span>

                        <strong>
                            Rp{{ number_format($nominalPertama, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="billing-divider"></div>

                    <div class="billing-row remaining">
                        <span>Nominal Belum Terverifikasi</span>

                        <strong>
                            Rp{{ number_format($sisa, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>


                <!-- PAYMENT HISTORY -->
                <div class="history-section">

                    <h3 class="section-title">
                        Riwayat Bukti Pembayaran
                    </h3>

                    <div class="history-list">

                        @forelse($riwayatPembayaran as $riwayat)

                            @php
                                $status = $riwayat->status;

                                $statusClass = match($status) {
                                    'diterima' => 'status-accepted',
                                    'ditolak' => 'status-rejected',
                                    default => 'status-pending',
                                };

                                $statusLabel = match($status) {
                                    'diterima' => 'Diterima',
                                    'ditolak' => 'Ditolak',
                                    default => 'Menunggu',
                                };

                                $namaFile = $riwayat->bukti_bayar
                                    ? basename($riwayat->bukti_bayar)
                                    : 'Pembayaran di loket';
                            @endphp

                            <div class="history-item">

                                <div class="history-left">

                                    <div class="history-icon">
                                        <svg viewBox="0 0 24 24"
                                            fill="none">
                                            <rect x="3" y="3"
                                                width="18" height="18"
                                                rx="4"
                                                stroke="currentColor"
                                                stroke-width="1.6"/>

                                            <circle cx="9" cy="9"
                                                r="2"
                                                stroke="currentColor"
                                                stroke-width="1.5"/>

                                            <path d="M4 17L9 12L13 16L16 13L20 17"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                        </svg>
                                    </div>

                                    <div class="history-info">

                                        @if($riwayat->bukti_bayar)

                                            <a href="{{ asset('storage/' . ltrim($riwayat->bukti_bayar, '/')) }}"
                                                target="_blank"
                                                rel="noopener">

                                                <strong>
                                                    {{ $namaFile }}
                                                </strong>

                                            </a>

                                        @else

                                            <strong>
                                                {{ $namaFile }}
                                            </strong>

                                        @endif

                                        <small>
                                            Rp{{ number_format((int) $riwayat->jumlah, 0, ',', '.') }}
                                            ·
                                            {{ $riwayat->created_at?->format('d/m/Y H:i') }}
                                        </small>

                                    </div>

                                </div>

                                <span class="history-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>

                            </div>

                        @empty

                            <div class="history-empty">
                                Belum ada riwayat pembayaran.
                            </div>

                        @endforelse

                    </div>

                </div>



<!-- INFORMASI PEMBAYARAN -->

<div class="additional-payment">

    <h3 class="section-title">
        Informasi Pembayaran
    </h3>

    <p class="additional-description">
        Silakan periksa kembali alasan penolakan
        sebelum mengunggah bukti pembayaran.
    </p>

    <div class="additional-box">

        <div class="additional-row">

            <span>Metode Pembayaran</span>

            <strong>
                {{ $metode }}
            </strong>

        </div>

        <div class="additional-row">

            <span>Total Tagihan</span>

            <strong>
                Rp{{ number_format($totalTagihan, 0, ',', '.') }}
            </strong>

        </div>

    </div>

    <p class="additional-note">
        Jika kamu sudah membayar sesuai total tagihan,
        cukup unggah ulang bukti pembayaran yang jelas
        tanpa melakukan pembayaran kembali.
    </p>

</div>
            </section>


            <!-- UPLOAD FORM -->
            <section class="card upload-card">

                <h3 class="upload-title">
                    Unggah Bukti Pembayaran*
                </h3>

                <p class="upload-description">
                    Setelah membayar, unggah tangkapan layar atau foto
                    bukti pembayaran di bawah ini.
                </p>


                <form
                    action="{{ route('pemesanan.unggah-ulang.simpan', $pesanan->kode_booking) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="uploadForm">

                    @csrf

                    <label class="upload-area" id="uploadArea">

                        <div class="upload-icon">

                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 16V4M7 9L12 4L17 9"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/>

                                <path d="M4 16V19C4 20.1 4.9 21 6 21H18C19.1 21 20 20.1 20 19V16"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"/>
                            </svg>

                        </div>

                        <strong id="uploadText">
                            Klik untuk memilih file atau seret ke sini
                        </strong>

                        <small>
                            Format JPG, PNG, atau PDF. Maksimal 2 MB.
                        </small>

                        <span class="file-name" id="fileName"></span>

                        <input
                            type="file"
                            name="bukti_bayar"
                            id="buktiBayar"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required>

                    </label>

                    @error('bukti_bayar')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="upload-actions">

                        <a href="{{ route('pemesanan.sukses', $pesanan->kode_booking) }}"
                            class="button button-outline">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="button button-primary"
                            id="submitButton">

                            Kirim Ulang Bukti

                        </button>

                    </div>

                </form>

            </section>

        </div>


        <!-- RIGHT COLUMN -->
        <aside class="card order-card">

            <h3>Pesanan</h3>

            <div class="order-row">
                <span>Kode Booking</span>

                <strong>
                    {{ $pesanan->kode_booking }}
                </strong>
            </div>

            <div class="order-row">
                <span>Jenis Tiket</span>

                <strong>
                    {{ $jenisTiket ?: 'Tiket Reguler' }}
                </strong>
            </div>

            <div class="order-row">
                <span>Tanggal</span>

                <strong>
                    {{ $tanggalLabel }}
                </strong>
            </div>

            <div class="order-row">
                <span>Jumlah</span>

                <strong>
                    {{ $jumlahTiket }} Orang
                </strong>
            </div>


            <div class="order-total">
                <span>Total</span>

                <strong>
                    Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                </strong>
            </div>


            <!-- COUNTDOWN -->
            <div class="countdown-box">

                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="9"
                        stroke="currentColor"
                        stroke-width="1.6"/>

                    <path d="M12 7V12L15 14"
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>

                <span>
                    Batas unggah ulang
<strong>
    {{ $batasUnggahUlang->copy()
        ->timezone('Asia/Jakarta')
        ->format('d/m/Y H:i') }} WIB
</strong>
                </span>

            </div>


            <!-- ACTIONS -->
            <div class="order-actions">

        <button type="submit"
        form="uploadForm"
        class="button button-primary">

    Kirim Ulang Bukti

        </button>

                <a href="{{ route('pemesanan.sukses', $pesanan->kode_booking) }}"
                    class="button button-outline">

                    Batal

                </a>

            </div>

        </aside>

    </main>


    <!-- FOOTER -->
    <footer class="site-footer">

        <div class="footer-brand">

            <img
                src="{{ asset('images/logo-alas-pitu.webp') }}"
                alt="Logo Alas Pitu">

            <p>
                Ajak keluarga dan teman-temanmu berkunjung
                ke Alas Pitu Baturraden hari ini!
            </p>

        </div>


        <nav class="footer-links">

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
                        alt="Instagram">

                    <img
                        src="{{ asset('images/icon-tiktok.png') }}"
                        alt="TikTok">

                    <img
                        src="{{ asset('images/icon-location.png') }}"
                        alt="Lokasi">

                </div>

            </div>

        </nav>


        <div class="copyright">
            Copyright © {{ now()->year }}
        </div>

    </footer>

</body>
</html>
