<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --green: #205b3e;
            --green-dark: #17472f;
            --cream: #fffdf2;
            --yellow: #f5b900;
            --line: #e4e0d3;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #294b39;
            background: var(--cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }

        /* HERO */

        .hero {
            height: 352px;
            position: relative;
            background-image: url("{{ asset('images/hero-alas-pitu.webp') }}");
            background-position: center 48%;
            background-size: cover;
            overflow: visible;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(255,239,185,.96),
                rgba(255,239,185,.78) 42%,
                rgba(255,239,185,.12)
            );
        }

        .hero-inner {
            position: relative;
            width: min(1000px, calc(100% - 40px));
            height: 100%;
            margin: auto;
            padding: 58px 22px 0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 52px;
            color: var(--green);
            font-size: 18px;
        }

        .back-arrow {
            font-size: 38px;
            line-height: 25px;
        }

        .eyebrow {
            display: inline-block;
            padding: 5px 14px;
            margin-bottom: 10px;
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
        }

        .hero p {
            margin-top: 8px;
            font-size: 14px;
        }

        /* STEPS */

        .steps {
            position: relative;
            z-index: 2;
            width: min(614px, calc(100% - 32px));
            min-height: 62px;
            margin: -31px auto 0;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 7px rgba(40,58,43,.15);
        }

        .step {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
            color: #999a91;
            font-size: 13px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #d3d3ca;
            color: #85867e;
        }

        .step.active {
            color: var(--green);
            font-weight: 600;
        }

        .step.active .step-number {
            color: white;
            background: var(--green);
        }

        .step-divider {
            width: 1px;
            height: 34px;
            background: #d5d2c8;
        }

        /* MAIN */

        .main-wrap {
            width: min(1000px, calc(100% - 40px));
            margin: 52px auto 0;
            padding-bottom: 100px;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 16px;
            align-items: stretch;
        }

        .booking-card {
            min-width: 0;
            min-height: 450px;
            padding: 40px 28px;
            border: 1px solid #e8e5d9;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 16px rgba(35,66,54,.15);
        }

        .section-title {
            margin: 0;
            color: var(--green);
            font-size: 19px;
            font-weight: 700;
        }

        /* TICKET */

        .ticket-detail {
            display: grid;
            grid-template-columns: 233px minmax(0,1fr);
            gap: 30px;
            margin-top: 18px;
        }

        .ticket-photo {
            width: 100%;
            height: 146px;
            object-fit: cover;
            border-radius: 12px;
        }

        .ticket-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            background: var(--yellow);
            font-size: 10px;
        }

        .ticket-name {
            margin: 10px 0 2px;
            color: var(--green);
            font-size: 18px;
        }

        .ticket-price {
            margin: 0;
            color: var(--green);
            font-size: 15px;
        }

        .ticket-price small {
            font-size: 12px;
        }

        .ticket-controls {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 17px;
            flex-wrap: wrap;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 32px;
            padding: 0 8px;
            border: 1px solid var(--line);
            border-radius: 7px;
        }

        .quantity-control button {
            width: 19px;
            height: 19px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #dedccd;
            color: #555;
            cursor: pointer;
        }

        .quantity-control input {
            width: 28px;
            border: 0;
            outline: 0;
            background: transparent;
            text-align: center;
            font-size: 13px;
        }

        .date-control {
            height: 32px;
            padding: 0 8px;
            border: 1px solid var(--line);
            border-radius: 6px;
            color: var(--green);
            background: white;
            font-size: 11px;
        }

        .session-wrap {
            margin-top: 14px;
        }

        .session-wrap label {
            display: block;
            margin-bottom: 6px;
            font-size: 11px;
        }

        .session-wrap select {
            width: 100%;
            height: 34px;
            padding: 0 8px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: white;
            font-size: 11px;
        }

        /* CUSTOMER */

        .customer-section {
            margin-top: 36px;
        }

        .customer-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            column-gap: 35px;
            row-gap: 20px;
            margin-top: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #4d514a;
            font-size: 12px;
        }

        .required {
            color: #d64a3e;
        }

        .field input {
            width: 100%;
            height: 34px;
            padding: 7px 10px;
            border: 1px solid #e2dfd2;
            border-radius: 4px;
            outline: 0;
            background: transparent;
            color: #4e594e;
            font-size: 11px;
        }

        .field input:focus {
            border-color: var(--green);
        }

        /* SUMMARY */

        .summary-card {
            padding: 40px 27px;
        }

        .summary-product {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 22px;
        }

        .summary-product img {
            width: 105px;
            height: 66px;
            object-fit: cover;
            border-radius: 9px;
        }

        .summary-product-name {
            color: #55564f;
            font-size: 13px;
            font-weight: 700;
        }

        .summary-meta {
            display: grid;
            gap: 9px;
            margin: 20px 0;
            padding-bottom: 18px;
            border-bottom: 1px solid #e1dece;
            color: #5d6258;
            font-size: 10px;
        }

        .meta-row {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .meta-row svg {
            width: 14px;
            height: 14px;
            color: var(--green);
        }

        .summary-lines {
            display: grid;
            gap: 8px;
            color: #5d6258;
            font-size: 11px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-line strong {
            color: #55564f;
            font-size: 12px;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding: 9px;
            border-radius: 6px;
            background: #dce9d8;
            color: var(--green);
            font-size: 14px;
            font-weight: 700;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin: 20px 0;
            color: #5d6258;
            font-size: 10px;
            line-height: 1.5;
        }

        .terms input {
            accent-color: var(--green);
        }

        .submit-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            width: 100%;
            min-height: 43px;
            border: 0;
            border-radius: 8px;
            background: var(--green);
            color: white;
            font-size: 13px;
            cursor: pointer;
        }

        .submit-button:hover {
            background: var(--green-dark);
        }

        /* ERROR */

        .error-box {
            margin-bottom: 18px;
            padding: 12px 16px;
            border: 1px solid #f2c5c1;
            border-radius: 8px;
            background: #fff3f2;
            color: #a83229;
            font-size: 12px;
        }

        /* FOOTER */

        .footer {
            min-height: 290px;
            margin-top: auto;
            background: var(--green);
            color: white;
        }

        .footer-inner {
            width: min(928px, calc(100% - 48px));
            margin: auto;
            padding-top: 59px;
            display: grid;
            grid-template-columns: 2.5fr 1fr 1fr .8fr;
            gap: 38px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .footer-logo {
            width: 80px;
            object-fit: contain;
        }

        .footer-description {
            max-width: 220px;
            font-size: 11px;
            line-height: 1.5;
        }

        .footer-heading {
            margin: 0 0 16px;
            color: #f5c400;
            font-size: 12px;
        }

        .footer-link {
            display: block;
            margin-bottom: 16px;
            font-size: 11px;
        }

        .footer-socials {
            display: flex;
            gap: 12px;
        }

        .footer-socials img {
            width: 12px;
            height: 12px;
            object-fit: contain;
        }

        .copyright {
            margin: 80px 0 0;
            padding-bottom: 24px;
            color: rgba(255,255,255,.5);
            text-align: center;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media(max-width:850px) {
            .main-wrap {
                width: min(680px,calc(100% - 32px));
            }

            .booking-grid {
                grid-template-columns: 1fr;
            }

            .booking-card {
                min-height: auto;
            }

            .footer-inner {
                grid-template-columns: 2fr 1fr 1fr;
            }

            .footer-brand {
                grid-column: 1/-1;
            }
        }

        @media(max-width:560px) {
            .hero {
                height: 330px;
            }

            .hero-inner {
                padding: 35px 4px 0;
            }

            .back-link {
                margin-bottom: 52px;
                font-size: 16px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .steps {
                padding: 10px;
                gap: 7px;
            }

            .step {
                gap: 5px;
                font-size: 10px;
            }

            .step-number {
                width: 30px;
                height: 30px;
                flex: 0 0 30px;
                font-size: 12px;
            }

            .main-wrap {
                margin-top: 35px;
            }

            .booking-card {
                padding: 28px 20px;
            }

            .ticket-detail {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .ticket-photo {
                height: 190px;
            }

            .customer-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .footer-inner {
                grid-template-columns: 1fr 1fr;
                gap: 25px;
                padding-top: 38px;
            }

            .footer-brand {
                grid-column: 1/-1;
                gap: 20px;
            }

            .footer-logo {
                width: 70px;
            }

            .copyright {
                margin-top: 35px;
            }
        }
        .customer-grid input[readonly] { background: #f3f0e6; color: #666; }

        .quantity-control input { width: 40px; -moz-appearance: textfield; appearance: textfield; }
        .quantity-control input::-webkit-inner-spin-button { -webkit-appearance: none; }
</style>
</head>

<body>

@php
    $jumlahAwal = $tiket ? (int) old('tiket.' . $tiket->id, 1) : 0;
    $namaTampilan = $tiket?->nama_tiket ?? 'Tiket Reguler';
    $hargaTiket = $tiket ? (int) $tiket->harga : 0;
@endphp

<header class="hero">
    <div class="hero-inner">

        <a href="{{ url('/') }}" class="back-link">
            <span class="back-arrow">‹</span>
            <span>Kembali</span>
        </a>

        <div>
            <span class="eyebrow">Event / Pemesanan</span>
            <h1>Pemesanan Alas Pitu</h1>
            <p>Pilih pengalaman seru dan pesan kunjunganmu dengan mudah.</p>
        </div>

    </div>
</header>

<div class="steps">

    <div class="step active">
        <span class="step-number">1</span>
        <span>Detail Tiket</span>
    </div>

    <span class="step-divider"></span>

    <div class="step">
        <span class="step-number">2</span>
        <span>Pembayaran</span>
    </div>

    <span class="step-divider"></span>

    <div class="step">
        <span class="step-number">3</span>
        <span>Konfirmasi</span>
    </div>

</div>

<main class="main-wrap">

    @if ($errors->any())
        <div class="error-box">
            <strong>Mohon periksa kembali isian pemesanan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="POST" id="bookingForm">
        @csrf

        <div class="booking-grid">

            <section class="booking-card">

                <h2 class="section-title">Detail Booking</h2>

                @include('pemesanan.pilih-tiket')

                <p style="margin:0 0 18px;font-size:12px;color:#205b3e;">
                    Rombongan {{ collect(\App\Models\Pesanan::DISKON_ROMBONGAN)->reverse()->map(fn ($persen, $minimal) => "mulai {$minimal} orang diskon {$persen}%")->implode(', ') }}. Jumlah tiket bisa diketik langsung.
                </p>

                @if ($tiket)

                    <div class="ticket-detail">

                        <img
                            class="ticket-photo"
                            src="{{ asset('images/tiket-premium.webp') }}"
                            alt="Wahana Alas Pitu"
                        >

                        <div>

                            <span class="ticket-badge">Wahana</span>

                            <h3 class="ticket-name">
                                {{ $namaTampilan }}
                            </h3>

                            <p class="ticket-price">
                                Rp{{ number_format($hargaTiket, 0, ',', '.') }}
                                <small>/ orang</small>
                            </p>

                            <div class="ticket-controls">

                                <div class="quantity-control">

                                    <button type="button" id="minusQty">−</button>

                                    <input
                                        type="number"
                                        id="quantity"
                                        name="tiket[{{ $tiket->id }}]"
                                        value="{{ $jumlahAwal }}"
                                        min="0"
                                        max="{{ min(100, $tiket->kuota) }}"
                                    >

                                    <button type="button" id="plusQty">+</button>

                                </div>

                                <input
                                    type="date"
                                    class="date-control"
                                    id="tanggal_kunjungan"
                                    name="tanggal_kunjungan"
                                    value="{{ old('tanggal_kunjungan', now()->toDateString()) }}"
                                    min="{{ now()->toDateString() }}"
                                    required
                                >

                            </div>

                            @if ($tiket->event_id !== null)

                                <div class="session-wrap">

                                    <label for="sesi_{{ $tiket->id }}">
                                        Pilih Sesi Pertunjukan
                                    </label>

                                    <select
                                        id="sesi_{{ $tiket->id }}"
                                        name="sesi[{{ $tiket->id }}]"
                                    >

                                        <option value="">Pilih sesi</option>

                                        @foreach ($jadwalSesis->get($tiket->event_id, collect()) as $sesi)
                                            <option
                                                value="{{ $sesi->id }}"
                                                @selected((string) old('sesi.' . $tiket->id) === (string) $sesi->id)
                                            >
                                                {{ $sesi->hari }} - {{ substr($sesi->jam, 0, 5) }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>

                            @endif

                        </div>

                    </div>

                @else

                    <p>Tiket belum tersedia. Silakan hubungi pengelola Alas Pitu.</p>

                @endif

                <div class="customer-section">

                    <h3 class="section-title" style="font-size:16px;">
                        Detail Pemesan
                    </h3>

                    <p style="margin:0 0 14px;font-size:12px;color:#777;">
                        Nama dan email diambil dari akunmu.
                        <a href="{{ route('profile.index') }}" style="color:#205b3e;text-decoration:underline;">Ubah di Profil Saya</a>
                    </p>

                    <div class="customer-grid">

                        <div class="field">
                            <label for="nama_pemesan">
                                Nama Lengkap<span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nama_pemesan"
                                value="{{ auth()->user()->nama }}"
                                maxlength="255"
                                autocomplete="name"
                                readonly
                            >
                        </div>

                        <div class="field">
                            <label for="email_pemesan">
                                Email<span class="required">*</span>
                            </label>

                            <input
                                type="email"
                                id="email_pemesan"
                                value="{{ auth()->user()->email }}"
                                maxlength="255"
                                autocomplete="email"
                                readonly
                            >
                        </div>

                        <div class="field">
                            <label for="no_whatsapp">
                                Nomor WhatsApp<span class="required">*</span>
                            </label>

                            <input
                                type="tel"
                                id="no_whatsapp"
                                name="no_whatsapp"
                                value="{{ old('no_whatsapp', auth()->user()->no_hp) }}"
                                placeholder="Masukan Nomor WhatsApp"
                                maxlength="20"
                                autocomplete="tel"
                                required
                            >
                        </div>

                        <div class="field">
                            <label for="catatan">
                                Catatan (opsional)
                            </label>

                            <input
                                type="text"
                                id="catatan"
                                name="catatan"
                                value="{{ old('catatan') }}"
                                placeholder="Masukan Catatan"
                                maxlength="500"
                            >
                        </div>

                    </div>

                </div>

            </section>

            <aside class="booking-card summary-card">

                <h2 class="section-title">Ringkasan Pesanan</h2>

                <div class="summary-product">

                    <img
                        src="{{ asset('images/tiket-premium.webp') }}"
                        alt="{{ $namaTampilan }}"
                    >

                    <span class="summary-product-name">
                        {{ $namaTampilan }}
                    </span>

                </div>

                <div class="summary-meta">

                    <div class="meta-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3.5" y="5" width="17" height="16" rx="2"></rect>
                            <path d="M7.5 3v4M16.5 3v4M3.5 9.5h17"></path>
                        </svg>

                        <span id="summaryDate">-</span>
                    </div>

                    <div class="meta-row">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3.2"></circle>
                            <path d="M2.8 20c.4-3.4 2.5-5.4 6.2-5.4s5.8 2 6.2 5.4"></path>
                        </svg>

                        <span id="summaryPeople">{{ $jumlahAwal }} Orang</span>
                    </div>

                </div>

                <div class="summary-lines">

                    <div class="summary-line">
                        <span>Subtotal</span>
                        <strong id="summarySubtotal">Rp0</strong>
                    </div>

                    <div class="summary-line" id="barisDiskon" hidden style="color:#205b3e">
                        <span id="labelDiskon">Diskon Rombongan</span>
                        <strong id="summaryDiskon">-Rp0</strong>
                    </div>

                </div>

                <div class="summary-total">
                    <span>Total</span>
                    <span id="summaryTotal">Rp0</span>
                </div>

                <label class="terms">
                    <input
                        type="checkbox"
                        name="setuju"
                        value="1"
                        required
                    >

                    <span>
                        Saya menyetujui syarat dan ketentuan pemesanan.
                    </span>
                </label>

                <button type="submit" class="submit-button">
                    <span>Lanjutkan Pembayaran</span>
                    <span style="font-size:20px;">→</span>
                </button>

            </aside>

        </div>

    </form>

</main>

<footer class="footer">

    <div class="footer-inner">

        <div class="footer-brand">

            <img
                class="footer-logo"
                src="{{ asset('images/logo-alas-pitu.webp') }}"
                alt="Logo Alas Pitu"
            >

            <p class="footer-description">
                Ajak keluarga dan teman-temanmu berkunjung ke Alas Pitu Baturraden hari ini!
            </p>

        </div>

        <div>
            <h3 class="footer-heading">Beranda</h3>
            <a class="footer-link" href="{{ route('event') }}">Event</a>
            <a class="footer-link" href="{{ url('/') }}#kontak">Kontak</a>
        </div>

        <div>
            <h3 class="footer-heading">Tentang Kami</h3>
            <a class="footer-link" href="{{ route('tentang') }}">Tentang Alas Pitu</a>
        </div>

        <div>
            <h3 class="footer-heading">Follow Us</h3>

            <div class="footer-socials">

                <a href="https://www.instagram.com/alaspitu_baturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram"></a>

                <a href="https://www.tiktok.com/@alaspitubaturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok"></a>

                <a href="https://www.google.com/maps/search/?api=1&query=Alas+Pitu+Baturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-location.png') }}" alt="Lokasi"></a>
                @include('pengunjung.ikon-wa')

            </div>
        </div>

    </div>

    <p class="copyright">
        Copyright © {{ date('Y') }}
    </p>

</footer>

<script>
    // Diskon rombongan: minimal orang → persen. Hitungan akhirnya tetap di server.
    const diskonRombongan = @json(\App\Models\Pesanan::DISKON_ROMBONGAN);

    function hitungDiskon(jumlah, subtotal) {
        const persen = Object.entries(diskonRombongan)
            .filter(([minimal]) => jumlah >= Number(minimal))
            .reduce((besar, [, nilai]) => Math.max(besar, nilai), 0);
        const potongan = Math.round(subtotal * persen / 100);

        document.getElementById('barisDiskon').hidden = persen === 0;
        document.getElementById('labelDiskon').textContent = 'Diskon Rombongan (' + persen + '%)';
        document.getElementById('summaryDiskon').textContent = '-' + rupiah(potongan);

        return potongan;
    }

    const hargaTiket = {{ $hargaTiket }};

    const inputJumlah = document.getElementById('quantity');
    const inputTanggal = document.getElementById('tanggal_kunjungan');

    const inputSesi = document.getElementById(
        'sesi_{{ $tiket->id ?? 0 }}'
    );

    function rupiah(nilai) {
        return 'Rp' + Number(nilai).toLocaleString('id-ID');
    }

    function formatTanggal(value) {
        if (!value) return '-';

        const tanggal = new Date(value + 'T00:00:00');

        return tanggal.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function updateRingkasan() {

        const jumlah = inputJumlah
            ? Number(inputJumlah.value) || 0
            : 0;

        const subtotal = jumlah * hargaTiket;

        document.getElementById('summarySubtotal').textContent =
            rupiah(subtotal);

        document.getElementById('summaryTotal').textContent =
            rupiah(subtotal - hitungDiskon(jumlah, subtotal));

        document.getElementById('summaryPeople').textContent =
            jumlah + ' Orang';

        document.getElementById('summaryDate').textContent =
            formatTanggal(inputTanggal?.value);
    }

    document.getElementById('minusQty')?.addEventListener('click', function () {

        const current = Number(inputJumlah.value) || 0;

        inputJumlah.value = Math.max(0, current - 1);

        updateRingkasan();

    });

    document.getElementById('plusQty')?.addEventListener('click', function () {

        const current = Number(inputJumlah.value) || 0;
        const maximum = Number(inputJumlah.max) || 999;

        inputJumlah.value = Math.min(maximum, current + 1);

        updateRingkasan();

    });

    inputTanggal?.addEventListener('change', updateRingkasan);
    inputJumlah?.addEventListener('input', updateRingkasan);

    document.getElementById('bookingForm').addEventListener('submit', function (event) {

        const jumlah = Number(inputJumlah?.value) || 0;

        if (jumlah < 1) {
            event.preventDefault();
            alert('Pilih minimal satu tiket terlebih dahulu.');
            return;
        }

        if (!inputTanggal.value) {
            event.preventDefault();
            alert('Silakan pilih tanggal kunjungan.');
            return;
        }

        if (inputSesi && !inputSesi.value) {
            event.preventDefault();
            alert('Silakan pilih sesi pertunjukan.');
        }

    });

    updateRingkasan();
</script>

@include('pengunjung.tombol-wa')
</body>
</html>
