<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Testing Alas Pitu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #fffdf2;
            color: #205b3e;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            padding: 30px;
            border-radius: 14px;
            background: #205b3e;
            color: white;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 0;
            color: #dcebdc;
        }

        .notice {
            padding: 15px;
            border-radius: 8px;
            background: #fff0bf;
            color: #795b00;
            margin-bottom: 20px;
        }

        .success {
            padding: 15px;
            border-radius: 8px;
            background: #dcebdd;
            color: #205b3e;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8df;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card-header h3 {
            margin: 0;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .menunggu {
            background: #fff0bf;
            color: #856404;
        }

        .diterima {
            background: #dcebdd;
            color: #205b3e;
        }

        .ditolak {
            background: #ffe0dc;
            color: #a52c20;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin: 22px 0;
        }

        .info-item {
            padding: 13px;
            border-radius: 8px;
            background: #f7f8f3;
        }

        .info-item small {
            display: block;
            color: #888;
            margin-bottom: 7px;
        }

        .info-item strong {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
        }

        button, .button-link {
            border: none;
            padding: 12px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            text-decoration: none;
        }

        .approve {
            background: #205b3e;
            color: white;
        }

        .reject {
            background: #b7352b;
            color: white;
        }

        .detail {
            background: #e4eddf;
            color: #205b3e;
        }

        input {
            padding: 12px;
            border: 1px solid #ccd5cb;
            border-radius: 7px;
            min-width: 220px;
        }

        .proof {
            display: inline-block;
            margin-top: 5px;
            color: #205b3e;
            font-weight: bold;
        }

        .empty {
            padding: 45px;
            text-align: center;
            background: white;
            border-radius: 12px;
        }

        @media(max-width:600px) {
            body {
                padding: 15px;
            }

            .info {
                grid-template-columns: 1fr;
            }

            .actions {
                align-items: stretch;
                flex-direction: column;
            }

            .actions form,
            .actions button {
                width: 100%;
            }

            input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Panel Testing Alas Pitu</h1>
        <p>Pengujian sistem pemesanan dan pembayaran tiket.</p>
    </div>

    <div class="notice">
        <strong>Mode Testing Lokal</strong><br>
        Halaman ini hanya untuk menguji transaksi.
        Setiap simulasi akan mengubah data transaksi di database.
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notice">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <h2>Daftar Transaksi</h2>

    @forelse($pesanans as $pesanan)

        @php
            $pembayaran = $pesanan->pembayaran;

            $status = $pembayaran->status ?? 'menunggu';

            $statusClass = in_array(
                $status,
                ['menunggu', 'diterima', 'ditolak']
            ) ? $status : 'menunggu';

            $jumlah = $pesanan->detailPesanan->sum('jumlah');

            $namaTiket = $pesanan->detailPesanan
                ->map(fn($detail) =>
                    $detail->tiket?->nama_tiket ?? 'Tiket Alas Pitu'
                )
                ->unique()
                ->implode(', ');
        @endphp

        <div class="card">

            <div class="card-header">

                <h3>{{ $pesanan->kode_booking }}</h3>

                <span class="status {{ $statusClass }}">
                    {{ strtoupper($status) }}
                </span>

            </div>

            <div class="info">

                <div class="info-item">
                    <small>Nama Pemesan</small>
                    <strong>
                        {{ $pesanan->user?->name ?? $pesanan->user?->nama ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Email</small>
                    <strong>
                        {{ $pesanan->user?->email ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Jenis Tiket</small>
                    <strong>{{ $namaTiket ?: '-' }}</strong>
                </div>

                <div class="info-item">
                    <small>Jumlah Tiket</small>
                    <strong>{{ $jumlah }} tiket</strong>
                </div>

                <div class="info-item">
                    <small>Metode Pembayaran</small>
                    <strong>
                        {{ strtoupper($pembayaran->metode ?? '-') }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Total Pembayaran</small>
                    <strong>
                        Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Tanggal Kunjungan</small>
                    <strong>
                        {{ $pesanan->tanggal_kunjungan?->format('d-m-Y') ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Status Pesanan</small>
                    <strong>{{ $pesanan->status }}</strong>
                </div>

                <div class="info-item">
                    <small>Catatan Admin</small>
                    <strong>
                        {{ $pembayaran->catatan_admin ?? '-' }}
                    </strong>
                </div>

            </div>

            @if($pembayaran->bukti_bayar)

                <a
                    class="proof"
                    href="{{ asset('storage/' . ltrim($pembayaran->bukti_bayar, '/')) }}"
                    target="_blank"
                    rel="noopener"
                >
                    Lihat Bukti Pembayaran ↗
                </a>

            @else

                <p>Bukti pembayaran belum tersedia.</p>

            @endif

            <div class="actions">

                <form
                    method="POST"
                    action="{{ route('testing.pembayaran.terima', $pesanan->kode_booking) }}"
                    onsubmit="return confirm('Terima pembayaran ini?')"
                >
                    @csrf

                    <button type="submit" class="approve">
                        Simulasikan Berhasil
                    </button>
                </form>

                <form
                    method="POST"
                    action="{{ route('testing.pembayaran.tolak', $pesanan->kode_booking) }}"
                    onsubmit="return confirm('Tolak pembayaran ini?')"
                >
                    @csrf

                    <input
                        type="text"
                        name="catatan_admin"
                        maxlength="500"
                        placeholder="Alasan penolakan"
                        required
                    >

                    <button type="submit" class="reject">
                        Simulasikan Gagal
                    </button>
                </form>

                <a
                    class="button-link detail"
                    href="{{ route('pemesanan.sukses', $pesanan->kode_booking) }}"
                    target="_blank"
                >
                    Lihat Halaman Customer
                </a>

            </div>

        </div>

    @empty

        <div class="empty">
            <h3>Belum Ada Transaksi</h3>
            <p>Silakan lakukan pemesanan melalui halaman Customer.</p>
        </div>

    @endforelse

</div>

</body>
</html>
