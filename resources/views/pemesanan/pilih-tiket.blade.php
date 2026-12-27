{{-- Pilihan tiket di atas form pesan. Isinya mengikuti tiket aktif di Kelola Tiket admin. --}}
@if ($tikets->count() > 1)
    <style>
        .pilih-tiket { display: flex; flex-wrap: wrap; gap: 10px; margin: 14px 0 24px; }
        .pilih-tiket a { border: 1px solid #205b3e; border-radius: 30px; padding: 10px 20px; color: #205b3e; font-size: 13px; font-weight: 600; text-decoration: none; }
        .pilih-tiket a:hover { background: #edf5ef; }
        .pilih-tiket a.dipilih { background: #205b3e; color: #fff; }
    </style>

    <nav class="pilih-tiket" aria-label="Pilih tiket">
        @foreach ($tikets as $pilihan)
            <a href="{{ route('pemesanan.create', ['tiket' => $pilihan->id]) }}"
               class="{{ $pilihan->is($tiket) ? 'dipilih' : '' }}">{{ $pilihan->nama_tiket }}</a>
        @endforeach
    </nav>
@endif
