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
        * { box-sizing: border-box; }

        :root {
            --green: #205b3e;
            --green-dark: #1d563b;
            --cream: #fffdf2;
            --card: #f6f4e9;
            --yellow: #f5b900;
            --muted: #77796f;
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

        a { color: inherit; text-decoration: none; }
        button, input, textarea, select { font: inherit; }

        /* HERO BANNER */
        .hero {
            height: 352px;
            position: relative;
            overflow: hidden;
            background-image: url("{{ asset('images/hero-alas-pitu.webp') }}");
            background-position: center 48%;
            background-size: cover;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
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
            height: 100%;
            margin: 0 auto;
            padding: 58px 22px 0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            color: var(--green);
            font-size: 18px;
            margin-bottom: 52px;
        }

        .back-arrow {
            font-size: 38px;
            font-weight: 400;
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
            line-height: 1.2;
        }

        .hero h1 {
            margin: 0;
            color: var(--green);
            font-size: 31px;
            line-height: 1.2;
            font-weight: 700;
            letter-spacing: -.8px;
        }

        .hero p {
            margin: 8px 0 0;
            color: #31543d;
            font-size: 14px;
        }

        /* THREE STEP INDICATOR */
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
            background: var(--card);
            box-shadow: 0 3px 7px rgba(40, 58, 43, .15);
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 36px;
            border-radius: 50%;
            background: #d3d3ca;
            color: #85867e;
            font-size: 16px;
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
            height: 34px;
            width: 1px;
            background: #d5d2c8;
        }

        /* MAIN LAYOUT */
        .main-wrap {
            width: min(1000px, calc(100% - 40px));
            margin: 52px auto 0;
            padding-bottom: 119px;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: stretch;
            gap: 16px;
        }

        .booking-card {
            min-width: 0;
            min-height: 483px;
            padding: 44px 28px;
            border: 1px solid #e8e5d9;
            border-radius: 12px;
            background: var(--card);
            box-shadow: 0 5px 16px rgba(35, 66, 54, .15);
        }

        .section-title {
            margin: 0;
            color: var(--green);
            font-size: 19px;
            line-height: 1.35;
            font-weight: 700;
        }

        /* TICKET DETAIL */
        .ticket-detail {
            display: grid;
            grid-template-columns: 233px minmax(0, 1fr);
            gap: 37px;
            margin-top: 18px;
        }

        .ticket-photo {
            display: block;
            width: 233px;
            height: 146px;
            object-fit: cover;
            object-position: center;
            border-radius: 12px;
        }

        .ticket-info {
            min-width: 0;
            padding-top: 1px;
        }

        .ticket-badge {
            display: inline-block;
            min-width: 60px;
            padding: 4px 12px;
            border-radius: 20px;
            background: var(--yellow);
            color: #31543d;
            text-align: center;
            font-size: 9px;
            line-height: 1.3;
        }

        .ticket-name {
            margin: 11px 0 1px;
            color: var(--green);
            font-size: 18px;
            line-height: 1.25;
            font-weight: 700;
        }

        .ticket-price {
            margin: 0;
            color: var(--green);
            font-size: 15px;
        }

        .ticket-price small {
            font-size: 13px;
            font-weight: 400;
        }

        .ticket-controls {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-top: 17px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 92px;
            height: 30px;
            padding: 0 8px;
            border: 1px solid var(--line);
            border-radius: 7px;
        }

        .quantity-control button {
            width: 17px;
            height: 17px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            color: #6e7468;
            background: #dedccd;
            font-size: 12px;
            line-height: 17px;
            cursor: pointer;
        }

        .quantity-control input {
            width: 26px;
            min-width: 26px;
            flex: 0 0 26px;
            padding: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: #4b5149;
            text-align: center;
            font-size: 14px;
            appearance: textfield;
            -moz-appearance: textfield;
        }

        .quantity-control input::-webkit-inner-spin-button,
        .quantity-control input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .control-divider {
            height: 32px;
            width: 1px;
            background: #d8d5ca;
        }

        .date-picker-wrap {
            position: relative;
            width: 181px;
        }

        .date-control {
            display: flex;
            align-items: center;
            width: 100%;
            height: 28px;
            padding: 0 8px;
            border: 1px solid var(--line);
            border-radius: 6px;
            color: var(--green);
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        .date-control svg {
            flex: 0 0 14px;
            margin-right: 7px;
        }

        .date-picker-label {
            flex: 1;
            color: #77796f;
            font-size: 10px;
        }

        .date-picker-chevron {
            width: 11px;
            height: 11px;
            margin-left: 5px;
        }

        .calendar-popover {
            position: absolute;
            z-index: 30;
            top: calc(100% + 9px);
            left: 0;
            width: 271px;
            padding: 13px 14px 14px;
            border: 1px solid #e8e5d9;
            border-radius: 12px;
            background: #fbfaf4;
            box-shadow: 0 8px 24px rgba(35, 66, 54, .18);
        }

        .calendar-popover[hidden] { display: none; }

        .calendar-header {
            display: grid;
            grid-template-columns: 31px 1fr 31px;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
        }

        .calendar-nav {
            width: 30px;
            height: 30px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #294b39;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .calendar-nav:disabled {
            opacity: .3;
            cursor: not-allowed;
        }

        .calendar-title {
            display: flex;
            justify-content: center;
            gap: 4px;
        }

        .calendar-title select {
            max-width: 105px;
            height: 29px;
            padding: 0 5px;
            border: 0;
            border-radius: 5px;
            outline: 0;
            background: #fff;
            color: #333b34;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .calendar-weekdays,
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 2px;
            text-align: center;
        }

        .calendar-weekdays {
            margin-bottom: 7px;
            color: #343a34;
            font-size: 11px;
            font-weight: 600;
        }

        .calendar-weekdays span {
            display: flex;
            height: 20px;
            align-items: center;
            justify-content: center;
        }

        .calendar-day {
            width: 100%;
            height: 30px;
            padding: 0;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: #303630;
            font-size: 11px;
            cursor: pointer;
        }

        .calendar-day:hover:not(:disabled) {
            background: #e8eee5;
        }

        .calendar-day.muted {
            color: #c8c9c2;
        }

        .calendar-day:disabled {
            color: #d4d4ce;
            cursor: not-allowed;
        }

        .calendar-day.selected,
        .calendar-day.selected:disabled {
            background: var(--green);
            color: #fff;
            font-weight: 700;
        }

        .calendar-day.today:not(.selected) {
            outline: 1px solid #9fb6a4;
            outline-offset: -2px;
        }

        /* CUSTOMER DETAILS */
        .customer-section {
            margin-top: 36px;
        }

        .customer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 45px;
            row-gap: 22px;
            margin-top: 17px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #4d514a;
            font-size: 12px;
        }

        .required { color: #d64a3e; }

        .field input,
        .field textarea {
            display: block;
            width: 100%;
            height: 32px;
            padding: 7px 10px;
            border: 1px solid #e2dfd2;
            border-radius: 4px;
            outline: 0;
            background: transparent;
            color: #4e594e;
            font-size: 10px;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: var(--green);
        }

        .field input[readonly] {
            color: #62685f;
        }

        .field textarea {
            height: 32px;
            min-height: 32px;
            resize: vertical;
        }

        /* ORDER SUMMARY */
        .summary-card {
            padding: 44px 27px;
        }

        .summary-product {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 22px;
        }

        .summary-product img {
            width: 111px;
            height: 66px;
            flex: 0 0 111px;
            object-fit: cover;
            border-radius: 9px;
        }

        .summary-product-name {
            color: #55564f;
            font-size: 14px;
            font-weight: 700;
        }

        .summary-meta {
            display: grid;
            gap: 8px;
            margin: 20px 0 21px;
            padding-bottom: 19px;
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
            width: 13px;
            height: 13px;
            color: var(--green);
            flex: 0 0 13px;
        }

        .summary-lines {
            display: grid;
            gap: 7px;
            color: #5d6258;
            font-size: 10px;
        }

        .summary-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .summary-line strong {
            color: #55564f;
            font-size: 12px;
            font-weight: 600;
        }

        .summary-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 15px;
            padding: 8px 9px;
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
            margin: 18px 0 18px;
            color: #5d6258;
            font-size: 9px;
            line-height: 1.5;
        }

        .terms input {
            width: 13px;
            height: 13px;
            margin: 0;
            accent-color: var(--green);
            flex: 0 0 13px;
        }

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            width: 100%;
            min-height: 42px;
            border: 0;
            border-radius: 8px;
            background: var(--green);
            color: white;
            font-size: 13px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .submit-button:hover { background: #17472f; }

        .summary-note {
            margin: 10px 0 0;
            color: #929187;
            text-align: center;
            font-size: 9px;
        }

        /* FOOTER */
        .footer {
            min-height: 290px;
            margin-top: auto;
            background: #205b3e;
            color: white;
        }

        .footer-inner {
            width: min(928px, calc(100% - 48px));
            margin: 0 auto;
            padding-top: 59px;
            display: grid;
            grid-template-columns: 2.5fr 1fr 1fr .8fr;
            gap: 38px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .footer-logo {
            width: 80px;
            height: auto;
            object-fit: contain;
        }

        .footer-description {
            max-width: 220px;
            margin: 0;
            color: rgba(255,255,255,.9);
            font-size: 11px;
            line-height: 1.5;
        }

        .footer-heading {
            margin: 0 0 16px;
            color: #f5c400;
            font-size: 12px;
            font-weight: 600;
        }

        .footer-link {
            display: block;
            margin-bottom: 17px;
            color: rgba(255,255,255,.9);
            font-size: 11px;
        }

        .footer-socials {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-socials img {
            width: 12px;
            height: 12px;
            object-fit: contain;
        }

        .copyright {
            margin: 91px 0 0;
            padding-bottom: 24px;
            color: rgba(255,255,255,.48);
            text-align: center;
            font-size: 11px;
        }

        .error-box {
            margin-bottom: 18px;
            padding: 12px 16px;
            border: 1px solid #f2c5c1;
            border-radius: 8px;
            background: #fff3f2;
            color: #a83229;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .main-wrap {
                width: min(680px, calc(100% - 32px));
                padding-bottom: 60px;
            }

            .booking-grid { grid-template-columns: 1fr; }
            .booking-card { min-height: 0; }
            .summary-card { padding: 30px; }
            .footer-inner { grid-template-columns: 2fr 1fr 1fr; }
            .footer-brand { grid-column: 1 / -1; }
            .copyright { margin-top: 55px; }
        }

        @media (max-width: 560px) {
            .hero { height: 330px; }
            .hero-inner { padding: 35px 4px 0; }
            .back-link { margin-bottom: 52px; font-size: 16px; }
            .hero h1 { font-size: 26px; }
            .hero p { max-width: 320px; line-height: 1.5; }
            .steps { padding: 10px 12px; gap: 8px; }
            .step { gap: 6px; font-size: 10px; }
            .step-number { width: 30px; height: 30px; flex-basis: 30px; font-size: 13px; }
            .step-divider { height: 28px; }
            .main-wrap { margin-top: 35px; }
            .booking-card { padding: 28px 20px; }
            .ticket-detail { grid-template-columns: 1fr; gap: 16px; }
            .ticket-photo { width: 100%; height: 190px; }
            .ticket-controls { gap: 10px; flex-wrap: wrap; }
            .date-control { flex: 1; min-width: 150px; }
            .customer-grid { grid-template-columns: 1fr; gap: 15px; }
            .summary-product img { width: 100px; flex-basis: 100px; }
            .footer-inner { grid-template-columns: 1fr 1fr; gap: 26px; padding-top: 38px; }
            .footer-brand { grid-column: 1 / -1; gap: 20px; }
            .footer-logo { width: 70px; }
            .footer-description { font-size: 10px; }
            .copyright { margin-top: 35px; }
        }
    </style>
</head>

<body>
    @php
        $tiket = $tikets->firstWhere('nama_tiket', 'Tiket Masuk') ?? $tikets->first();
        $pelanggan = auth()->user();
        $jumlahAwal = $tiket ? (int) old('tiket.' . $tiket->id, 1) : 0;
        $namaTampilan = 'Tiket Reguler';
        $hargaTiket = $tiket ? (int) $tiket->harga : 0;
        $biaya = (int) ($biayaLayanan ?? 0);
    @endphp

    <!-- HERO -->
    <header class="hero">
        <div class="hero-inner">
            <a href="{{ url('/') }}" class="back-link">
                <span class="back-arrow">‹</span>
                <span>Kembali</span>
            </a>

            <div>
                <span class="eyebrow">Event&nbsp; / &nbsp;Pemesanan</span>
                <h1>Pemesanan Alas Pitu</h1>
                <p>Pilih pengalaman seru dan pesan kunjunganmu dengan mudah.</p>
            </div>
        </div>
    </header>

    <!-- STEP INDICATOR -->
    <div class="steps" aria-label="Tahapan pemesanan">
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
                <ul style="margin:6px 0 0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pemesanan.store') }}" method="POST" id="bookingForm">
            @csrf

            <div class="booking-grid">
                <!-- DETAIL BOOKING -->
                <section class="booking-card">
                    <h2 class="section-title">Detail Booking</h2>

                    @if ($tiket)
                        <div class="ticket-detail">
                            <img
                                class="ticket-photo"
                                src="{{ asset('images/hero-alas-pitu.webp') }}"
                                alt="Wahana Alas Pitu"
                            >

                            <div class="ticket-info">
                                <span class="ticket-badge">Wahana</span>
                                <h3 class="ticket-name">{{ $namaTampilan }}</h3>
                                <p class="ticket-price">
                                    {{ 'Rp' . number_format($hargaTiket, 0, ',', '.') }}
                                    <small>/ orang</small>
                                </p>

                                <div class="ticket-controls">
                                    <div class="quantity-control">
                                        <button type="button" id="minusQty" aria-label="Kurangi jumlah">−</button>
                                        <input
                                            type="number"
                                            id="quantity"
                                            name="tiket[{{ $tiket->id }}]"
                                            value="{{ $jumlahAwal }}"
                                            min="0"
                                            max="{{ (int) $tiket->kuota }}"
                                            readonly
                                        >
                                        <button type="button" id="plusQty" aria-label="Tambah jumlah">+</button>
                                    </div>

                                    <span class="control-divider"></span>

                                    <div class="date-picker-wrap" id="datePickerWrap">
                                        <button type="button" class="date-control" id="datePickerTrigger"
                                                aria-haspopup="dialog" aria-expanded="false">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                <rect x="3.5" y="5" width="17" height="16" rx="2"></rect>
                                                <path d="M7.5 3v4M16.5 3v4M3.5 9.5h17"></path>
                                            </svg>
                                            <span class="date-picker-label" id="datePickerLabel">Pilih Tanggal</span>
                                            <svg class="date-picker-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="m6 9 6 6 6-6"></path>
                                            </svg>
                                        </button>

                                        <input
                                            type="hidden"
                                            id="tanggal_kunjungan"
                                            name="tanggal_kunjungan"
                                            value="{{ old('tanggal_kunjungan', now()->toDateString()) }}"
                                        >

                                        <div class="calendar-popover" id="calendarPopover" role="dialog"
                                             aria-label="Pilih tanggal kunjungan" hidden>
                                            <div class="calendar-header">
                                                <button type="button" class="calendar-nav" id="calendarPrev" aria-label="Bulan sebelumnya">‹</button>
                                                <div class="calendar-title">
                                                    <select id="calendarMonth" aria-label="Pilih bulan"></select>
                                                    <select id="calendarYear" aria-label="Pilih tahun"></select>
                                                </div>
                                                <button type="button" class="calendar-nav" id="calendarNext" aria-label="Bulan berikutnya">›</button>
                                            </div>
                                            <div class="calendar-weekdays">
                                                <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
                                            </div>
                                            <div class="calendar-days" id="calendarDays"></div>
                                        </div>
                                    </div>
                                </div>

                                @if ($tiket->event_id !== null)
                                    <div style="margin-top:12px;">
                                        <label for="sesi_{{ $tiket->id }}" style="display:block;font-size:11px;margin-bottom:5px;">
                                            Pilih Sesi Pertunjukan
                                        </label>
                                        <select
                                            id="sesi_{{ $tiket->id }}"
                                            name="sesi[{{ $tiket->id }}]"
                                            style="width:100%;height:30px;border:1px solid var(--line);border-radius:5px;background:transparent;padding:0 8px;font-size:11px;"
                                        >
                                            <option value="">Pilih sesi</option>
                                            @foreach ($jadwalSesis->get($tiket->event_id, collect()) as $sesi)
                                                <option value="{{ $sesi->id }}" @selected((string) old('sesi.' . $tiket->id) === (string) $sesi->id)>
                                                    {{ $sesi->hari }} — {{ substr($sesi->jam, 0, 5) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <p style="font-size:13px;color:#8a5a20;margin-top:22px;">
                            Tiket reguler belum tersedia. Silakan hubungi pengelola Alas Pitu.
                        </p>
                    @endif

                    <!-- DETAIL PEMESAN -->
                    <div class="customer-section">
                        <h3 class="section-title" style="font-size:16px;">Detail Pemesan</h3>

                        <div class="customer-grid">
                            <div class="field">
                                <label for="nama">Nama Lengkap<span class="required">*</span></label>
                                <input
                                    type="text"
                                    id="nama"
                                    value="{{ $pelanggan->nama ?? '' }}"
                                    placeholder="Masukan Nama Lengkap"
                                    readonly
                                >
                            </div>

                            <div class="field">
                                <label for="email">Email<span class="required">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    value="{{ $pelanggan->email ?? '' }}"
                                    placeholder="Masukan Email"
                                    readonly
                                >
                            </div>

                            <div class="field">
                                <label for="telepon">Nomor WhatsApp<span class="required">*</span></label>
                                <input
                                    type="text"
                                    id="telepon"
                                    value="{{ $pelanggan->no_hp ?? '' }}"
                                    placeholder="Masukan Nomor Whatsapp"
                                    readonly
                                >
                            </div>

                            <div class="field">
                                <label for="catatan">Catatan (opsional)</label>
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

                <!-- RINGKASAN PESANAN -->
                <aside class="booking-card summary-card">
                    <h2 class="section-title">Ringkasan Pesanan</h2>

                    <div class="summary-product">
                        <img src="{{ asset('images/hero-alas-pitu.webp') }}" alt="Tiket Reguler Alas Pitu">
                        <span class="summary-product-name">{{ $namaTampilan }}</span>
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
                                <path d="M2.8 20c.4-3.4 2.5-5.4 6.2-5.4s5.8 2 6.2 5.4M16 5.5a3 3 0 0 1 0 5.8M17 14.8c2.5.5 3.8 2.2 4.2 5.2"></path>
                            </svg>
                            <span id="summaryPeople">{{ $jumlahAwal }} Orang</span>
                        </div>
                    </div>

                    <div class="summary-lines">
                        <div class="summary-line">
                            <span>Subtotal</span>
                            <strong id="summarySubtotal">Rp0</strong>
                        </div>
                        <div class="summary-line">
                            <span>Biaya Lainnya</span>
                            <strong id="summaryFee">{{ 'Rp' . number_format($biaya, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span id="summaryTotal">Rp0</span>
                    </div>

                    <label class="terms">
                        <input type="checkbox" id="agreeTerms" required>
                        <span>Saya menyetujui <a href="#" style="color:var(--green);text-decoration:underline;">syarat dan ketentuan</a> pemesanan</span>
                    </label>

                    <button type="submit" class="submit-button">
                        <span>Lanjutkan Pembayaran</span>
                        <span style="font-size:20px;line-height:1;">→</span>
                    </button>
                </aside>
            </div>
        </form>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <img class="footer-logo" src="{{ asset('images/logo-alas-pitu.webp') }}" alt="Logo Alas Pitu">
                <p class="footer-description">
                    Ajak keluarga dan teman-temanmu berkunjung ke Alas Pitu Baturraden hari ini!
                </p>
            </div>

            <div>
                <h3 class="footer-heading">Beranda</h3>
                <a class="footer-link" href="/">Event</a>
                <a class="footer-link" href="/">Contact</a>
            </div>

            <div>
                <h3 class="footer-heading">Tentang Kami</h3>
                <a class="footer-link" href="/">Blog</a>
            </div>

            <div>
                <h3 class="footer-heading">Follow Us</h3>
                <div class="footer-socials">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram">
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok">
                    </a>
                    <a href="#" aria-label="Lokasi Alas Pitu">
                        <img src="{{ asset('images/icon-location.png') }}" alt="Lokasi">
                    </a>
                </div>
            </div>
        </div>

        <p class="copyright">Copyright © {{ date('Y') }}</p>
    </footer>

    <script>
        const hargaTiket = {{ $hargaTiket }};
        const biayaLayanan = {{ $biaya }};
        const inputJumlah = document.getElementById('quantity');
        const inputTanggal = document.getElementById('tanggal_kunjungan');
        const inputSesi = document.getElementById('sesi_{{ $tiket->id ?? 0 }}');

        // Kalender custom bergaya Figma
        const calendarPopover = document.getElementById('calendarPopover');
        const calendarTrigger = document.getElementById('datePickerTrigger');
        const calendarLabel = document.getElementById('datePickerLabel');
        const calendarDays = document.getElementById('calendarDays');
        const monthSelect = document.getElementById('calendarMonth');
        const yearSelect = document.getElementById('calendarYear');
        const minDate = parseLocalDate('{{ now()->toDateString() }}');
        let selectedDate = inputTanggal.value ? parseLocalDate(inputTanggal.value) : null;
        let viewDate = selectedDate ? new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1)
                                   : new Date(minDate.getFullYear(), minDate.getMonth(), 1);

        const monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        function parseLocalDate(value) {
            const parts = value.split('-').map(Number);
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function toISODate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function formatInputDate(date) {
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            return `${day}/${month}/${date.getFullYear()}`;
        }

        function sameDate(a, b) {
            return a && b &&
                a.getFullYear() === b.getFullYear() &&
                a.getMonth() === b.getMonth() &&
                a.getDate() === b.getDate();
        }

        function monthIsBeforeMinimum(date) {
            return date.getFullYear() < minDate.getFullYear() ||
                (date.getFullYear() === minDate.getFullYear() && date.getMonth() < minDate.getMonth());
        }

        monthNames.forEach((name, index) => {
            const option = document.createElement('option');
            option.value = index;
            option.textContent = name;
            monthSelect.appendChild(option);
        });

        const firstYear = minDate.getFullYear();
        for (let year = firstYear; year <= firstYear + 10; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            yearSelect.appendChild(option);
        }

        function renderCalendar() {
            const year = viewDate.getFullYear();
            const month = viewDate.getMonth();

            monthSelect.value = String(month);
            yearSelect.value = String(year);
            document.getElementById('calendarPrev').disabled = monthIsBeforeMinimum(
                new Date(year, month - 1, 1)
            );

            calendarDays.innerHTML = '';

            // Kalender dimulai pada hari Senin seperti referensi Figma.
            const firstWeekday = (new Date(year, month, 1).getDay() + 6) % 7;
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const totalCells = Math.ceil((firstWeekday + daysInMonth) / 7) * 7;

            for (let index = 0; index < totalCells; index++) {
                const date = new Date(year, month, index - firstWeekday + 1);
                const inCurrentMonth = date.getMonth() === month;
                const isBeforeMinimum = date < minDate;
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'calendar-day';
                button.textContent = date.getDate();

                if (!inCurrentMonth) button.classList.add('muted');
                if (sameDate(date, selectedDate)) button.classList.add('selected');
                if (sameDate(date, minDate)) button.classList.add('today');

                button.disabled = isBeforeMinimum || !inCurrentMonth;
                button.setAttribute('aria-label', date.toLocaleDateString('id-ID', {
                    day: 'numeric', month: 'long', year: 'numeric'
                }));

                button.addEventListener('click', () => {
                    selectedDate = date;
                    inputTanggal.value = toISODate(date);
                    calendarLabel.textContent = formatInputDate(date);
                    closeCalendar();
                    updateRingkasan();
                    renderCalendar();
                });

                calendarDays.appendChild(button);
            }
        }

        function openCalendar() {
            calendarPopover.hidden = false;
            calendarTrigger.setAttribute('aria-expanded', 'true');
            renderCalendar();
        }

        function closeCalendar() {
            calendarPopover.hidden = true;
            calendarTrigger.setAttribute('aria-expanded', 'false');
        }

        calendarTrigger.addEventListener('click', () => {
            if (calendarPopover.hidden) openCalendar();
            else closeCalendar();
        });

        document.getElementById('calendarPrev').addEventListener('click', () => {
            const previous = new Date(viewDate.getFullYear(), viewDate.getMonth() - 1, 1);
            if (!monthIsBeforeMinimum(previous)) {
                viewDate = previous;
                renderCalendar();
            }
        });

        document.getElementById('calendarNext').addEventListener('click', () => {
            viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth() + 1, 1);
            renderCalendar();
        });

        monthSelect.addEventListener('change', () => {
            viewDate = new Date(viewDate.getFullYear(), Number(monthSelect.value), 1);
            if (monthIsBeforeMinimum(viewDate)) {
                viewDate = new Date(minDate.getFullYear(), minDate.getMonth(), 1);
            }
            renderCalendar();
        });

        yearSelect.addEventListener('change', () => {
            viewDate = new Date(Number(yearSelect.value), viewDate.getMonth(), 1);
            if (monthIsBeforeMinimum(viewDate)) {
                viewDate = new Date(minDate.getFullYear(), minDate.getMonth(), 1);
            }
            renderCalendar();
        });

        document.addEventListener('click', (event) => {
            const wrap = document.getElementById('datePickerWrap');
            if (!wrap.contains(event.target)) closeCalendar();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeCalendar();
        });

        if (selectedDate) {
            calendarLabel.textContent = formatInputDate(selectedDate);
        }

        function rupiah(nilai) {
            return 'Rp' + Number(nilai).toLocaleString('id-ID');
        }

        function updateRingkasan() {
            const jumlah = inputJumlah ? Number(inputJumlah.value) || 0 : 0;
            const subtotal = jumlah * hargaTiket;
            const biaya = jumlah > 0 ? biayaLayanan : 0;
            const total = subtotal + biaya;

            document.getElementById('summarySubtotal').textContent = rupiah(subtotal);
            document.getElementById('summaryFee').textContent = rupiah(biaya);
            document.getElementById('summaryTotal').textContent = rupiah(total);
            document.getElementById('summaryPeople').textContent = jumlah + ' Orang';

            const tanggal = inputTanggal ? inputTanggal.value : '';
            document.getElementById('summaryDate').textContent = tanggal
                ? parseLocalDate(tanggal).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                })
                : '-';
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

        document.getElementById('bookingForm').addEventListener('submit', function (event) {
            const jumlah = inputJumlah ? Number(inputJumlah.value) || 0 : 0;

            if (!inputTanggal.value) {
                event.preventDefault();
                alert('Silakan pilih tanggal kunjungan.');
                return;
            }

            if (jumlah < 1) {
                event.preventDefault();
                alert('Pilih minimal satu tiket terlebih dahulu.');
                return;
            }

            if (inputSesi && !inputSesi.value) {
                event.preventDefault();
                alert('Silakan pilih sesi pertunjukan.');
            }
        });

        updateRingkasan();
    </script>
</body>
</html>
