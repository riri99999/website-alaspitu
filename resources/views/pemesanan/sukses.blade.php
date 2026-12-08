<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil — {{ $pesanan->kode_booking }}</title>
    <style>
        :root {
            --primary: #1b5e3a;
            --primary-dark: #13442a;
            --primary-soft: #e8f5ee;
            --amber-bg: #fef3c7;
            --amber-text: #92400e;
            --bg: #f4f6f5;
            --surface: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --radius: 12px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            padding: 32px 16px 48px;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .header {
            text-align: center;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .check-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .header h1 { font-size: 1.5rem; margin-bottom: 6px; }
        .header p { color: var(--muted); font-size: 0.94rem; }

        .booking-box {
            background: #f9fafb;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .booking-label { font-size: 0.8rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; }
        .booking-code { font-size: 1.35rem; font-weight: 800; color: var(--primary); letter-spacing: 0.05em; }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            background: var(--amber-bg);
            color: var(--amber-text);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .info-item-label { font-size: 0.8rem; color: var(--muted); }
        .info-item-val { font-size: 0.95rem; font-weight: 600; }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        th, td {
            text-align: left;
            padding: 10px 8px;
            border-bottom: 1px solid var(--border);
            font-size: 0.92rem;
        }

        th { color: var(--muted); font-weight: 600; font-size: 0.82rem; }
        .text-right { text-align: right; }

        .sesi-note {
            display: block;
            font-size: 0.8rem;
            color: var(--primary);
            margin-top: 2px;
        }

        .totals {
            border-top: 1px solid var(--border);
            padding-top: 14px;
            margin-bottom: 24px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.94rem;
            margin-bottom: 8px;
        }

        .totals-grand {
            display: flex;
            justify-content: space-between;
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--primary);
            padding-top: 10px;
            border-top: 1px solid var(--border);
            margin-top: 8px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }

        .btn-outline {
            background: #fff;
            color: var(--text);
            border-color: #d1d5db;
        }

        .btn-outline:hover { background: #f9fafb; }

        @media (max-width: 600px) {
            .info-grid { grid-template-columns: 1fr; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>
    @php
        $statusLabel = match ($pesanan->status) {
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'terkonfirmasi' => 'Terkonfirmasi',
            'dibatalkan' => 'Dibatalkan',
            default => ucwords(str_replace('_', ' ', $pesanan->status)),
        };

        $subtotalTiket = $pesanan->detailPesanan->sum('subtotal');
    @endphp

    <main class="container">
        <div class="card">
            <div class="header">
                <div class="check-circle">&#10003;</div>
                <h1>Pesanan Berhasil Dibuat</h1>
                <p>Simpan kode booking di bawah ini untuk proses pembayaran dan verifikasi tiket.</p>
            </div>

            <div class="booking-box">
                <div>
                    <div class="booking-label">Kode Booking</div>
                    <div class="booking-code" id="kode-booking">{{ $pesanan->kode_booking }}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span class="status-badge">{{ $statusLabel }}</span>
                    <button type="button" class="btn btn-outline" id="btn-copy" style="padding: 6px 12px; font-size: 0.82rem;">
                        Salin Kode
                    </button>
                </div>
            </div>

            <div class="info-grid">
                <div>
                    <div class="info-item-label">Pemesan</div>
                    <div class="info-item-val">{{ $pesanan->user?->nama ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-item-label">Email</div>
                    <div class="info-item-val">{{ $pesanan->user?->email ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-item-label">Tanggal Kunjungan</div>
                    <div class="info-item-val">{{ $pesanan->tanggal_kunjungan->format('d M Y') }}</div>
                </div>
                <div>
                    <div class="info-item-label">Tanggal Pesan</div>
                    <div class="info-item-val">{{ $pesanan->created_at?->format('d M Y, H:i') }} WIB</div>
                </div>
                @if ($pesanan->catatan)
                    <div style="grid-column: 1 / -1;">
                        <div class="info-item-label">Catatan</div>
                        <div class="info-item-val">{{ $pesanan->catatan }}</div>
                    </div>
                @endif
            </div>

            <h2 class="section-title">Rincian Tiket</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->detailPesanan as $detail)
                        <tr>
                            <td>
                                <strong>{{ $detail->tiket?->nama_tiket ?? 'Tiket' }}</strong>
                                @if ($detail->jadwalSesi)
                                    <span class="sesi-note">
                                        Sesi: {{ $detail->jadwalSesi->hari }} &bull; {{ substr($detail->jadwalSesi->jam, 0, 5) }} WIB
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">{{ $detail->jumlah }}</td>
                            <td class="text-right">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <div class="totals-row">
                    <span>Subtotal Tiket</span>
                    <span>Rp {{ number_format($subtotalTiket, 0, ',', '.') }}</span>
                </div>
                <div class="totals-row">
                    <span>Biaya Layanan</span>
                    <span>Rp {{ number_format($pesanan->biaya_layanan, 0, ',', '.') }}</span>
                </div>
                <div class="totals-grand">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('pemesanan.create') }}" class="btn btn-primary">Pesan Tiket Lagi</a>
                <a href="{{ url('/') }}" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('btn-copy')?.addEventListener('click', async function () {
            const kode = document.getElementById('kode-booking')?.textContent?.trim();
            if (!kode || !navigator.clipboard) return;
            await navigator.clipboard.writeText(kode);
            const original = this.textContent;
            this.textContent = 'Tersalin!';
            setTimeout(() => { this.textContent = original; }, 1500);
        });
    </script>
</body>
</html>