
@php
    $hargaTiket = (int) $tiket->harga;
    $biaya = (int) ($biayaLayanan ?? 0);
    $jumlahAwal = (int) old('tiket.' . $tiket->id, 1);
    $jumlahAwal = max(1, min($jumlahAwal, min(100, $tiket->kuota)));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#205b3e">
    <title>Pemesanan Tiket Premium | Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #205b3e;
            --green-dark: #17482f;
            --cream: #fffdf2;
            --yellow: #f5c400;
            --line: #e5e2d7;
            --muted: #77796f;
            --soft: #dce9d8;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--cream);
            color: #294b39;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a { color: inherit; text-decoration: none; }
        button, input, textarea { font: inherit; }

        /* HERO */
        .hero {
            height: 352px;
            position: relative;
            overflow: hidden;
            background: url("{{ asset('images/hero-alas-pitu.webp') }}") center 48% / cover no-repeat;
        }

        .hero:before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(255,239,185,.96),
                rgba(255,239,185,.82) 42%,
                rgba(255,239,185,.12)
            );
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            width: min(1240px, calc(100% - 64px));
            height: 100%;
            margin: auto;
            padding: 55px 20px 0;
        }

.back-link {
    display: flex;
    width: fit-content;
    align-items: center;
    gap: 12px;
    margin: 0 0 14px;
    color: var(--green);
    font-size: 16px;
    font-weight: 600;
}

.back-arrow {
    font-size: 30px;
    line-height: 1;
}

        .back-arrow { font-size: 30px; line-height: 1; }

.eyebrow {
    display: block;
    width: fit-content;
    padding: 6px 14px;
    margin: 0 0 10px;
    border-radius: 30px;
    background: var(--yellow);
    color: var(--green);
    font-size: 12px;
    font-weight: 700;
}

        .hero h1 {
            margin: 0;
            color: var(--green);
            font-size: 32px;
            font-weight: 800;
        }

        .hero p {
            margin: 8px 0 0;
            color: #31543d;
            font-size: 13px;
        }

        /* PROGRESS */

/* PROGRESS PEMESANAN */
.steps {
    position: relative;
    z-index: 2;
    width: min(768px, calc(100% - 32px));
    min-height: 64px;
    margin: -31px auto 0;
    padding: 12px 22px;

    display: grid;
    grid-template-columns: minmax(0, 1fr) 1px minmax(0, 1fr) 1px minmax(0, 1fr);
    align-items: center;
    column-gap: 0;

    border-radius: 12px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(40,58,43,.12);
}

.step {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    min-width: 0;
    color: #999a91;
    font-size: 12px;
    white-space: nowrap;
}

.step-number {
    width: 34px;
    height: 34px;
    flex: 0 0 34px;

    display: grid;
    place-items: center;

    border-radius: 50%;
    background: #d3d3ca;
    color: #fff;
    font-weight: 700;
}

.step.active {
    color: var(--green);
    font-weight: 700;
}

.step.active .step-number {
    background: var(--green);
}

.step-divider {
    width: 1px;
    height: 32px;
    background: #dedbd1;
    justify-self: center;
}


        /* MAIN */
        .main-wrap {
            width: min(1240px, calc(100% - 64px));
            margin: 48px auto 100px;
            flex: 1;
        }

        .error-box {
            margin-bottom: 18px;
            padding: 14px 18px;
            border: 1px solid #f0c7c3;
            border-radius: 9px;
            background: #fff2f0;
            color: #a83229;
            font-size: 12px;
        }

        .error-box ul {
            margin: 8px 0 0;
            padding-left: 18px;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.95fr) minmax(320px, .98fr);
            align-items: start;
            gap: 18px;
        }

        .card {
            min-width: 0;
            padding: 34px 28px;
            border: 1px solid #e8e5d9;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(35,66,54,.13);
        }

        .section-title {
            margin: 0 0 24px;
            color: var(--green);
            font-size: 19px;
            font-weight: 800;
        }

        /* TICKET */
        .ticket-detail {
            display: grid;
            grid-template-columns: 290px minmax(0,1fr);
            gap: 28px;
            align-items: center;
        }

        .ticket-photo {
            width: 100%;
            height: 180px;
            display: block;
            border-radius: 10px;
            object-fit: cover;
        }

        .ticket-badge {
            display: inline-block;
            padding: 5px 13px;
            border-radius: 20px;
            background: var(--yellow);
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
        }

        .ticket-name {
            margin: 10px 0 4px;
            color: var(--green);
            font-size: 19px;
            font-weight: 800;
        }

        .ticket-price {
            margin: 0;
            color: var(--green);
            font-size: 17px;
            font-weight: 700;
        }

        .ticket-price small {
            font-size: 12px;
            font-weight: 400;
        }

        .ticket-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 17px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 36px;
            padding: 0 9px;
            border: 1px solid var(--line);
            border-radius: 7px;
        }

        .quantity-control button {
            width: 23px;
            height: 23px;
            border: 0;
            border-radius: 50%;
            background: #e8e5d8;
            color: var(--green);
            font-weight: 800;
            cursor: pointer;
        }

        .quantity-control input {
            width: 30px;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--green);
            text-align: center;
            font-weight: 700;
            appearance: textfield;
        }

        .quantity-control input::-webkit-inner-spin-button,
        .quantity-control input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .control-divider {
            width: 1px;
            height: 34px;
            background: var(--line);
        }

        .date-control {
            min-width: 190px;
            height: 36px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 10px;
            border: 1px solid var(--line);
            border-radius: 7px;
            color: #6f776f;
        }

        .date-control svg {
            width: 17px;
            height: 17px;
            flex: 0 0 17px;
        }

        .date-control input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: #62675f;
            font-size: 11px;
        }

        /* CUSTOMER */
        .customer-section {
            margin-top: 34px;
            padding-top: 26px;
            border-top: 1px solid var(--line);
        }

        .customer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px 22px;
        }

        .field {
            display: grid;
            gap: 7px;
            min-width: 0;
        }

        .field-label {
            color: #4d514a;
            font-size: 12px;
            font-weight: 600;
        }

        .required,
        .field-error {
            color: #c33b32;
        }

        .field-error { font-size: 11px; }

        .field-input {
            width: 100%;
            min-height: 39px;
            padding: 9px 12px;
            border: 1px solid var(--line);
            border-radius: 6px;
            outline: 0;
            background: #fff;
            color: #35483d;
            font-size: 12px;
        }

        .field-input:focus,
        .date-control:focus-within {
            border-color: var(--green);
            box-shadow: 0 0 0 2px rgba(32,91,62,.08);
        }

        /* SUMMARY */
        .summary-card {
            position: sticky;
            top: 22px;
            padding: 28px 23px;
        }

        .summary-title {
            margin: 0 0 20px;
            color: var(--green);
            font-size: 18px;
            font-weight: 800;
        }

        .summary-product {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 20px;
        }

        .summary-product img {
            width: 138px;
            height: 82px;
            flex: 0 0 138px;
            border-radius: 8px;
            object-fit: cover;
        }

        .summary-product strong {
            display: block;
            color: #444;
            font-size: 14px;
        }

        .summary-meta {
            display: grid;
            gap: 12px;
            padding: 17px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            color: #62675f;
            font-size: 11px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .summary-row strong {
            color: #414741;
            text-align: right;
        }

        .summary-costs {
            display: grid;
            gap: 12px;
            padding: 18px 0;
            color: #62675f;
            font-size: 11px;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 13px;
            border-radius: 7px;
            background: var(--soft);
            color: var(--green);
            font-size: 13px;
            font-weight: 800;
        }

        .summary-total strong { font-size: 17px; }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 19px 0;
            color: #62675f;
            font-size: 10px;
            line-height: 1.5;
        }

        .terms input {
            margin: 1px 0 0;
            accent-color: var(--green);
        }

        .submit-button {
            width: 100%;
            min-height: 45px;
            border: 0;
            border-radius: 7px;
            background: var(--green);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .submit-button:hover { background: var(--green-dark); }

        .summary-note {
            margin: 11px 0 0;
            color: #929187;
            text-align: center;
            font-size: 9px;
        }

        /* FOOTER */
        .footer {
            margin-top: auto;
            padding: 48px 24px 25px;
            background: var(--green);
            color: #fff;
        }

        .footer-inner {
            width: min(1160px,100%);
            margin: auto;
            display: grid;
            grid-template-columns: 2.2fr 1fr 1fr 1fr;
            gap: 32px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .footer-brand img {
            width: 78px;
            height: auto;
            object-fit: contain;
        }

        .footer-brand p {
            max-width: 220px;
            font-size: 11px;
            line-height: 1.6;
        }

        .footer h3 {
            margin: 0 0 14px;
            color: var(--yellow);
            font-size: 12px;
        }

        .footer a {
            display: block;
            margin: 9px 0;
            color: #fff;
            font-size: 11px;
        }

        .footer-socials {
            display: flex;
            gap: 12px;
        }

        .footer-socials img {
            width: 16px;
            height: 16px;
            object-fit: contain;
        }

        .copyright {
            margin: 55px 0 0;
            color: rgba(255,255,255,.55);
            text-align: center;
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media(max-width:1100px) {
            .main-wrap,.hero-inner { width:calc(100% - 48px); }
            .booking-grid {
                grid-template-columns:minmax(0,1.6fr) minmax(300px,1fr);
            }
            .ticket-detail {
                grid-template-columns:240px minmax(0,1fr);
                gap:22px;
            }
            .ticket-photo { height:165px; }
            .ticket-controls { gap:9px; }
            .date-control { min-width:165px; }
        }

        @media(max-width:850px) {
            .booking-grid { grid-template-columns:1fr; }
            .summary-card { position:static; }
            .footer-inner { grid-template-columns:1fr 1fr; }
            .footer-brand { grid-column:1/-1; }
        }

        @media(max-width:560px) {
            .hero { height:320px; }
            .hero-inner { padding:32px 5px 0; }
            .back-link {
    margin-bottom: 12px;
}
            .hero h1 { font-size:26px; }
            .steps { padding:10px; gap:6px; }
            .step { gap:5px; font-size:9px; }
            .step-number { width:28px; height:28px; flex-basis:28px; }
            .step-divider { height:25px; }
            .main-wrap { width:calc(100% - 26px); margin-top:34px; }
            .booking-grid { gap:15px; }
            .card { padding:25px 19px; }
            .ticket-detail { grid-template-columns:1fr; gap:15px; }
            .ticket-photo { height:190px; }
            .ticket-controls { flex-wrap:wrap; }
            .date-control { flex:1 1 190px; }
            .customer-grid { grid-template-columns:1fr; }
            .footer-inner { grid-template-columns:1fr 1fr; gap:22px; }
            .footer-brand { align-items:flex-start; }
        }
        /* PERBAIKAN UKURAN FOTO TIKET PREMIUM */
.ticket-detail {
    grid-template-columns: 180px minmax(0, 1fr);
    gap: 24px;
}

.ticket-photo {
    width: 180px;
    max-width: 100%;
    height: auto;
    aspect-ratio: 138 / 81;
    object-fit: contain;
}

@media (max-width: 560px) {
    .ticket-detail {
        grid-template-columns: 1fr;
    }

    .ticket-photo {
        width: min(100%, 180px);
        height: auto;
    }
}
        .customer-grid input[readonly] { background: #f3f0e6; color: #666; }

        .quantity-control input { width: 40px; -moz-appearance: textfield; appearance: textfield; }
        .quantity-control input::-webkit-inner-spin-button { -webkit-appearance: none; }
</style>
</head>

<body>

<header class="hero">
    <div class="hero-inner">
        <a href="{{ url('/') }}" class="back-link">
            <span class="back-arrow">‹</span>
            <span>Kembali</span>
        </a>

        <span class="eyebrow">Event / Pemesanan</span>
        <h1>Pemesanan Alas Pitu</h1>
        <p>Pilih pengalaman seru dan pesan kunjunganmu dengan mudah.</p>
    </div>
</header>

<nav class="steps" aria-label="Tahapan pemesanan">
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
</nav>

<main class="main-wrap">

    @if ($errors->any())
        <div class="error-box">
            <strong>Mohon periksa kembali:</strong>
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

            <section class="card">
                <h2 class="section-title">Detail Booking</h2>

                @include('pemesanan.pilih-tiket')

                <p style="margin:0 0 18px;font-size:12px;color:#205b3e;">
                    Rombongan {{ collect(\App\Models\Pesanan::DISKON_ROMBONGAN)->reverse()->map(fn ($persen, $minimal) => "mulai {$minimal} orang diskon {$persen}%")->implode(', ') }}. Jumlah tiket bisa diketik langsung.
                </p>

                <div class="ticket-detail">

                    <img
                        class="ticket-photo"
                        src="{{ asset('images/tiket-premium.webp') }}"
                        alt="Tiket Premium Alas Pitu"
                    >

                    <div>
                        <span class="ticket-badge">Wahana</span>

                        <h3 class="ticket-name">{{ $tiket->nama_tiket }}</h3>

                        <p class="ticket-price">
                            Rp{{ number_format($hargaTiket,0,',','.') }}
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
                                min="1"
                              max="{{ min(100, $tiket->kuota) }}"
>

                                <button type="button" id="plusQty" aria-label="Tambah jumlah">+</button>
                            </div>

                            <span class="control-divider" aria-hidden="true"></span>

                            <label class="date-control" for="tanggal_kunjungan">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3.5" y="5" width="17" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="M7.5 3v4M16.5 3v4M3.5 9.5h17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>

                                <input
                                    type="date"
                                    id="tanggal_kunjungan"
                                    name="tanggal_kunjungan"
                                    value="{{ old('tanggal_kunjungan',now()->toDateString()) }}"
                                    min="{{ now()->toDateString() }}"
                                    required
                                >
                            </label>

                        </div>

                        @error('jumlah_tiket')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                        @error('tanggal_kunjungan')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <section class="customer-section">
                    <h2 class="section-title">Detail Pemesan</h2>

                    <p style="margin:0 0 14px;font-size:12px;color:#777;">
                        Nama dan email diambil dari akunmu.
                        <a href="{{ route('profile.index') }}" style="color:#205b3e;text-decoration:underline;">Ubah di Profil Saya</a>
                    </p>

                    <div class="customer-grid">

                        <div class="field">
                            <label class="field-label" for="nama_pemesan">
                                Nama Lengkap <span class="required">*</span>
                            </label>

                            <input
                                class="field-input"
                                type="text"
                                id="nama_pemesan"
                                value="{{ auth()->user()->nama }}"
                                maxlength="255"
                                autocomplete="name"
                                readonly
                            >

                        </div>

                        <div class="field">
                            <label class="field-label" for="email_pemesan">
                                Email <span class="required">*</span>
                            </label>

                            <input
                                class="field-input"
                                type="email"
                                id="email_pemesan"
                                value="{{ auth()->user()->email }}"
                                maxlength="255"
                                autocomplete="email"
                                readonly
                            >

                        </div>

                        <div class="field">
                            <label class="field-label" for="no_whatsapp">
                                Nomor WhatsApp <span class="required">*</span>
                            </label>

                            <input
                                class="field-input"
                                type="tel"
                                id="no_whatsapp"
                                name="no_whatsapp"
                                value="{{ old('no_whatsapp', auth()->user()->no_hp) }}"
                                placeholder="Masukan Nomor Whatsapp"
                                maxlength="20"
                                inputmode="tel"
                                autocomplete="tel"
                                required
                            >

                            @error('no_whatsapp')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field-label" for="catatan">
                                Catatan (opsional)
                            </label>

                            <input
                                class="field-input"
                                type="text"
                                id="catatan"
                                name="catatan"
                                value="{{ old('catatan') }}"
                                maxlength="500"
                                placeholder="Masukan Catatan"
                            >

                            @error('catatan')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </section>
            </section>

            <aside class="card summary-card">
                <h2 class="summary-title">Ringkasan Pesanan</h2>

                <div class="summary-product">
                    <img
                        src="{{ asset('images/tiket-premium.webp') }}"
                        alt="Tiket Premium"
                    >

                    <div>
                        <strong>{{ $tiket->nama_tiket }}</strong>
                    </div>
                </div>

                <div class="summary-meta">
                    <div class="summary-row">
                        <span>Tanggal</span>
                        <strong id="summaryTanggal">-</strong>
                    </div>

                    <div class="summary-row">
                        <span>Jumlah Tiket</span>
                        <strong id="summaryJumlah">{{ $jumlahAwal }} Orang</strong>
                    </div>

                    <div class="summary-row">
                        <span>Jenis Tiket</span>
                        <strong>{{ $tiket->nama_tiket }}</strong>
                    </div>

                    <div class="summary-row">
                        <span id="summaryNama">
                            {{ $tiket->nama_tiket }} × {{ $jumlahAwal }}
                        </span>

                        <strong id="summaryItem">
                            Rp{{ number_format($hargaTiket*$jumlahAwal,0,',','.') }}
                        </strong>
                    </div>
                </div>

                <div class="summary-costs">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong id="summarySubtotal">
                            Rp{{ number_format($hargaTiket*$jumlahAwal,0,',','.') }}
                        </strong>
                    </div>

                    <div class="summary-line" id="barisDiskon" hidden style="color:#205b3e">
                        <span id="labelDiskon">Diskon Rombongan</span>
                        <strong id="summaryDiskon">-Rp0</strong>
                    </div>

                    <div class="summary-row">
                        <span>Biaya Lainnya</span>
                        <strong id="summaryBiaya">
                            Rp{{ number_format($biaya,0,',','.') }}
                        </strong>
                    </div>
                </div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong id="summaryTotal">
                        Rp{{ number_format(($hargaTiket*$jumlahAwal)+$biaya,0,',','.') }}
                    </strong>
                </div>

                <label class="terms">
                    <input
                        type="checkbox"
                        id="setuju"
                        name="setuju"
                        value="1"
                        required
                        @checked(old('setuju'))
                    >

                    <span>
                        Saya menyetujui
                        syarat dan ketentuan
                        pemesanan.
                    </span>
                </label>

                <button type="submit" class="submit-button">
                    Lanjutkan Pembayaran <span aria-hidden="true">→</span>
                </button>

                <p class="summary-note">
                    Periksa kembali detail pesanan sebelum melanjutkan.
                </p>
            </aside>

        </div>
    </form>
</main>

<footer class="footer">
    <div class="footer-inner">

        <div class="footer-brand">
            <img src="{{ asset('images/logo-alas-pitu.webp') }}" alt="Logo Alas Pitu">
            <p>Ajak keluarga dan teman-temanmu berkunjung ke Alas Pitu Baturraden hari ini!</p>
        </div>

        <div>
            <h3>Beranda</h3>
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ route('event') }}">Event</a>
            <a href="{{ url('/') }}#kontak">Kontak</a>
        </div>

        <div>
            <h3>Tentang Kami</h3>
            <a href="{{ route('tentang') }}">Tentang Alas Pitu</a>
        </div>

        <div>
            <h3>Follow Us</h3>
            <div class="footer-socials">
                <a href="https://www.instagram.com/alaspitu_baturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram"></a>

                <a href="https://www.tiktok.com/@alaspitubaturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok"></a>

                <a href="https://www.google.com/maps/search/?api=1&query=Alas+Pitu+Baturraden" target="_blank" rel="noopener"><img src="{{ asset('images/icon-location.png') }}" alt="Lokasi"></a>
                @include('pengunjung.ikon-wa')
            </div>
        </div>

    </div>

    <p class="copyright">Copyright © {{ date('Y') }} Alas Pitu</p>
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

    const hargaTiket = Number(@json($hargaTiket));
    const biayaLayanan = Number(@json($biaya));
    const quantityInput = document.getElementById('quantity');
    const dateInput = document.getElementById('tanggal_kunjungan');

    function rupiah(value) {
        return 'Rp' + Number(value).toLocaleString('id-ID');
    }

    function formatTanggal(value) {
        if (!value) return '-';

        const [year, month, day] = value.split('-').map(Number);

        return new Date(year, month - 1, day).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function updateSummary() {
        const jumlah = Math.max(1, Number(quantityInput.value) || 1);
        const subtotal = hargaTiket * jumlah;
        const total = subtotal - hitungDiskon(jumlah, subtotal) + biayaLayanan;

        document.getElementById('summaryTanggal').textContent =
            formatTanggal(dateInput.value);

        document.getElementById('summaryJumlah').textContent =
            jumlah + ' Orang';

        document.getElementById('summaryNama').textContent =
            @json($tiket->nama_tiket) + ' × ' + jumlah;

        document.getElementById('summaryItem').textContent =
            rupiah(subtotal);

        document.getElementById('summarySubtotal').textContent =
            rupiah(subtotal);

        document.getElementById('summaryBiaya').textContent =
            rupiah(biayaLayanan);

        document.getElementById('summaryTotal').textContent =
            rupiah(total);
    }

    document.getElementById('minusQty').addEventListener('click', () => {
        quantityInput.value = Math.max(1, Number(quantityInput.value) - 1);
        updateSummary();
    });

    document.getElementById('plusQty').addEventListener('click', () => {
        quantityInput.value = Math.min(
            Number(quantityInput.max),
            Number(quantityInput.value) + 1
        );

        updateSummary();
    });

    dateInput.addEventListener('change', updateSummary);
    quantityInput.addEventListener('input', updateSummary);

    updateSummary();
</script>

@include('pengunjung.tombol-wa')
</body>
</html>
