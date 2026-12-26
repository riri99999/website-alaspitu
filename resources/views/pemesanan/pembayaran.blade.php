@php
    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');
    $subtotalTiket = $pesanan->detailPesanan->sum('subtotal');
    $namaTiket = $pesanan->detailPesanan->first()?->tiket?->nama_tiket ?? 'Tiket Alas Pitu';
    $kategoriTiket = $pesanan->detailPesanan->first()?->tiket?->kategori;

$gambarTiket = $kategoriTiket === 'Premium'
    ? 'images/tiket-premium.webp'
    : 'images/kolam.png';

    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $tanggalKunjungan = $pesanan->tanggal_kunjungan;
    $metodeDipilih = old('metode', 'qris');

    // Nomor mengikuti contoh desain Figma. Ubah jika nomor DANA/GoPay resmi berbeda.
    $danaNumber = '0812 3456 7890';
    $danaAccountName = 'Alas Pitu Baturraden';

    // GoPay dibuat sama seperti DANA; ubah jika akun GoPay memakai nomor berbeda.
    $gopayNumber = '0812 3456 7890';
    $gopayAccountName = 'Alas Pitu Baturraden';

    // Contoh rekening sesuai desain Figma. Pastikan data rekening resmi sebelum dipakai.
    $bankName = 'BCA (Bank Central Asia)';
    $bankAccountNumber = '1234 5678 90';
    $bankAccountName = 'Alas Pitu Baturraden';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Alas Pitu</title>
 

@vite('resources/css/app.css')

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">


</head>

<body>

<header class="hero">
    <a href="{{ ($pesanan->detailPesanan->first()?->tiket?->kategori === 'Premium' ? route('pemesanan.premium') : route('pemesanan.create')) }}" class="back">
        ← &nbsp; Kembali
    </a>

    <div>
        <span class="hero-label">Event / Pemesanan</span>
    </div>

    <h1>Pemesanan Alas Pitu</h1>
    <p>Pilih pengalaman seru dan pesan kunjunganmu dengan mudah.</p>
</header>

<div class="progress">
    <div class="step">
        <span class="step-number">1</span>
        <span>Detail Tiket</span>
    </div>

    <div class="step active">
        <span class="step-number">2</span>
        <span>Pembayaran</span>
    </div>

    <div class="step">
        <span class="step-number">3</span>
        <span>Konfirmasi</span>
    </div>
</div>

<form action="{{ route('pemesanan.pembayaran.simpan', $pesanan->kode_booking) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <main class="container">

        <section class="card">

            <h2>Metode Pembayaran</h2>

            <div class="methods">

                <label class="method-card">
                    <input type="radio" name="metode" value="qris"
                        {{ $metodeDipilih === 'qris' ? 'checked' : '' }} required>
                    <img class="method-logo" src="{{ asset('images/qris-logo.png') }}" alt="QRIS">
                    <span>QRIS</span>
                </label>

<label class="method-card">
    <input type="radio" name="metode" value="bayar_di_tempat"
        {{ $metodeDipilih === 'bayar_di_tempat' ? 'checked' : '' }}>

    <img class="method-logo"
         src="{{ asset('images/bank.png') }}"
         alt="Bayar di Tempat">

    <span>Bayar di Tempat</span>
</label>

            </div>

            @error('metode')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="notice">
                <span class="notice-icon">!</span>
                <span id="payment-instruction">
                    Pilih metode pembayaran, lalu ikuti informasi pembayaran yang ditampilkan.
                </span>
            </div>

<!-- PANEL QRIS -->
<div class="payment-panel qris-panel" id="qris-panel">
    <div class="qr-details">
        <img class="qr-image"
             src="{{ asset('images/qris.png') }}"
             alt="QRIS Alas Pitu">

        <div class="qr-copy">
            <h3>QR Alas Pitu</h3>

            <div class="qr-price">
                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </div>

            <div class="qr-help">
                Silakan scan QRIS dan lakukan pembayaran.
                Setelah itu unggah bukti pembayaran.
            </div>
        </div>
    </div>
</div>

<!-- PANEL BAYAR DI TEMPAT -->
<div class="payment-panel bayar-tempat-panel" id="bayar-tempat-panel">
    <div class="dana-info-card">

        <div class="dana-info-row">
            <div class="dana-info-text">
                <span class="dana-info-label">Metode Pembayaran</span>
                <strong class="dana-info-value">
                    Bayar Langsung di Loket
                </strong>
            </div>
        </div>

        <div class="dana-info-row">
            <div class="dana-info-text">
                <span class="dana-info-label">Kode Booking</span>
                <strong class="dana-info-value">
                    {{ $pesanan->kode_booking }}
                </strong>
            </div>
        </div>

        <div class="dana-info-row">
            <div class="dana-info-text">
                <span class="dana-info-label">Total Pembayaran</span>
                <strong class="dana-info-value">
                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <div class="qr-help">
            Tunjukkan kode booking kepada petugas
            dan lakukan pembayaran langsung di loket.
        </div>

    </div>
</div>

<div class="upload-section" id="upload-section">

    <hr class="section-divider">

            <h3 class="upload-title">Unggah Bukti Pembayaran*</h3>

            <p class="upload-description">
                Setelah membayar, unggah tangkapan layar atau foto bukti pembayaran di bawah ini.
            </p>

            <label for="bukti_bayar" class="upload-box">
                <span class="upload-icon"><img src="{{ asset('images/upload.png') }}" alt=""></span>
                <strong>Klik untuk memilih file atau seret ke sini</strong>
                <small>Format JPG, PNG, atau PDF · Maks. 2 MB</small>

                <input type="file"
                       name="bukti_bayar"
                       id="bukti_bayar"
                       accept=".jpg,.jpeg,.png,.pdf"
                       required>
            </label>

            <div class="file-preview" id="file-preview">
                <span class="file-symbol"><img src="{{ asset('images/gallery.png') }}" alt=""></span>

                <span class="file-info">
                    <strong id="file-name"></strong>
                    <small id="file-size"></small>
                </span>

                <button type="button"
                        class="remove-file"
                        id="remove-file"
                        aria-label="Hapus file"><img src="{{ asset('images/trash.png') }}" alt="Hapus"></button>
            </div>

            @error('bukti_bayar')
                <div class="error">{{ $message }}</div>
            @enderror
            </div>

            <a href="{{ ($pesanan->detailPesanan->first()?->tiket?->kategori === 'Premium' ? route('pemesanan.premium') : route('pemesanan.create')) }}" class="previous">
                ← &nbsp; Sebelumnya
            </a>

        </section>

        <aside class="card summary-card">

            <h2>Ringkasan Pesanan</h2>

            <div class="ticket-preview">
                <img src="{{ asset($gambarTiket) }}" alt="{{ $namaTiket }}">/* RESPONSIVE */
                <strong>{{ $namaTiket }}</strong>
            </div>

            <div class="booking-meta">
                <span>
                    <b class="meta-icon">▦</b>
                    {{ $tanggalKunjungan->format('d') }}
                    {{ $namaBulan[(int) $tanggalKunjungan->format('n')] }}
                    {{ $tanggalKunjungan->format('Y') }}
                </span>

                <span>
                    <b class="meta-icon">♙</b>
                    {{ $jumlahTiket }} Orang
                </span>
            </div>

            <hr class="summary-line">

            <div class="summary-row">
                <span>Subtotal</span>
                <strong>Rp {{ number_format($subtotalTiket, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-row">
                <span>Biaya Lainnya</span>
                <strong>Rp {{ number_format($pesanan->biaya_layanan, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
            </div>

            <label class="terms">
                <input type="checkbox"
                       name="setuju"
                       value="1"
                       required
                       {{ old('setuju') ? 'checked' : '' }}>

                <span>
                    Saya menyetujui
                    <a href="#">syarat dan ketentuan</a>
                    pemesanan.
                </span>
            </label>

            @error('setuju')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="confirm-button">
                Konfirmasi Pembayaran &nbsp; →
            </button>

        </aside>

    </main>
</form>

<footer>

    <div class="footer-brand">
        <img src="{{ asset('images/logo-alas-pitu.webp') }}" alt="Logo Alas Pitu">

        <p>
            Ajak keluarga dan teman-temanmu berkunjung ke Alas Pitu Baturraden hari ini!
        </p>
    </div>

    <div class="footer-links">
        <div>
            <strong>Beranda</strong>
            <span>Event</span>
            <span>Contact</span>
        </div>

        <div>
            <strong>Tentang Kami</strong>
            <span>Blog</span>
        </div>

        <div>
            <strong>Follow Us</strong>
            <div class="social-icons">
                <img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram">
                <img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok">
                <img src="{{ asset('images/icon-location.png') }}" alt="Lokasi">
            </div>
        </div>
    </div>

    <div class="copyright">
        Copyright © 2026
    </div>

</footer>

<script>
    const inputBukti = document.getElementById('bukti_bayar');
    const uploadBox = document.querySelector('.upload-box');
    const preview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const fileSize = document.getElementById('file-size');
    const removeButton = document.getElementById('remove-file');

    inputBukti.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            preview.classList.remove('show');
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent =
            (file.size / 1024).toFixed(0) + ' KB · Siap diunggah';

        preview.classList.add('show');
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        uploadBox.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadBox.classList.add('dragging');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        uploadBox.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadBox.classList.remove('dragging');
        });
    });

    uploadBox.addEventListener('drop', function (event) {
        if (event.dataTransfer.files.length) {
            inputBukti.files = event.dataTransfer.files;
            inputBukti.dispatchEvent(new Event('change'));
        }
    });

    removeButton.addEventListener('click', function () {
        inputBukti.value = '';
        preview.classList.remove('show');
        fileName.textContent = '';
        fileSize.textContent = '';
    });

   const qrisPanel = document.getElementById('qris-panel');
const tempatPanel = document.getElementById('bayar-tempat-panel');
const uploadSection = document.getElementById('upload-section');
const paymentInstruction = document.getElementById('payment-instruction');
const confirmButton = document.querySelector('.confirm-button');

function updatePaymentMethod(method) {
    const isTempat = method === 'bayar_di_tempat';

    qrisPanel.hidden = isTempat;
    tempatPanel.hidden = !isTempat;
    uploadSection.hidden = isTempat;
    inputBukti.required = !isTempat;

    paymentInstruction.textContent = isTempat
        ? 'Silakan lakukan pembayaran langsung di loket.'
        : 'Silakan scan QRIS dan unggah bukti pembayaran.';

    confirmButton.textContent = isTempat
        ? 'Konfirmasi Pesanan →'
        : 'Konfirmasi Pembayaran →';
}

document.querySelectorAll('[name="metode"]').forEach(radio => {
    radio.addEventListener('change', () => {
        updatePaymentMethod(radio.value);
    });
});

updatePaymentMethod(
    document.querySelector('[name="metode"]:checked').value
);
    document.querySelectorAll('[data-copy-value]').forEach(function (button) {
        button.addEventListener('click', async function () {
            const value = this.dataset.copyValue;
            const originalText = this.innerHTML;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(value);
                } else {
                    const temporaryInput = document.createElement('textarea');
                    temporaryInput.value = value;
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.opacity = '0';
                    document.body.appendChild(temporaryInput);
                    temporaryInput.select();
                    document.execCommand('copy');
                    temporaryInput.remove();
                }

                this.textContent = 'Tersalin ✓';
                const visibleFeedback = Array.from(document.querySelectorAll('.copy-feedback'))
                    .find((element) => element.offsetParent !== null);
                if (visibleFeedback) visibleFeedback.textContent = 'Berhasil disalin.';
            } catch (error) {
                const visibleFeedback = Array.from(document.querySelectorAll('.copy-feedback'))
                    .find((element) => element.offsetParent !== null);
                if (visibleFeedback) {
                    visibleFeedback.textContent = 'Tidak bisa menyalin otomatis. Silakan salin manual.';
                }
            }

            setTimeout(() => {
                this.innerHTML = originalText;
            }, 1400);
        });
    });
</script>

</body>
</html>
