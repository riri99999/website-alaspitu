@php
    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pemesanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
        }

        h1 {
            color: #205b3e;
        }

        .info {
            margin-top: 25px;
            line-height: 2;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #205b3e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Pemesanan Berhasil!</h1>

        <p>Terima kasih telah melakukan pemesanan tiket Alas Pitu.</p>

        <div class="info">
            <h3>Informasi Pemesanan</h3>

            <p>Kode Booking: {{ $pesanan->kode_booking }}</p>

            <p>Nama Pemesan: {{ $pesanan->user?->nama ?? '-' }}</p>

            <p>Tanggal Kunjungan:
                {{ $pesanan->tanggal_kunjungan->format('d-m-Y') }}
            </p>

            <p>Jumlah Tiket: {{ $jumlahTiket }}</p>

            <p>Total Pembayaran:
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </p>

            <p>Status:
                {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
            </p>
        </div>

        <a href="{{ url('/') }}" class="button">
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>