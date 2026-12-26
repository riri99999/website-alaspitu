{{--
    Ikon SVG inline untuk halaman admin (gaya mengikuti ikon vuesax di Figma).
    Pakai: <x-admin.icon name="tiket" :size="24" />
    Warna mengikuti `color` elemen induk (currentColor).
--}}
@props(['name', 'size' => 24])

@php
    $atribut = $attributes->merge([
        'width' => $size,
        'height' => $size,
        'viewBox' => '0 0 24 24',
        'aria-hidden' => 'true',
        'focusable' => 'false',
    ]);
    $garis = 'fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
@endphp

@switch($name)
    @case('dashboard')
        <svg {{ $atribut }} fill="currentColor">
            <rect x="2" y="2" width="9" height="9" rx="2.5"/>
            <rect x="13" y="2" width="9" height="9" rx="4.5"/>
            <rect x="2" y="13" width="9" height="9" rx="4.5"/>
            <rect x="13" y="13" width="9" height="9" rx="2.5"/>
        </svg>
        @break

    @case('tiket')
        <svg {{ $atribut }} fill="currentColor">
            <path d="M5 4h14a2 2 0 0 1 2 2v4a2 2 0 0 0 0 4v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4a2 2 0 0 0 0-4V6a2 2 0 0 1 2-2z"/>
        </svg>
        @break

    @case('konfirmasi')
        <svg {{ $atribut }}>
            <path fill="currentColor" d="M7 4h1.2A2 2 0 0 0 10 5.5h4A2 2 0 0 0 15.8 4H17a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3z"/>
            <rect fill="currentColor" x="9" y="1.8" width="6" height="3" rx="1.2"/>
            <path d="M8.5 13.5l2.3 2.3 4.7-4.8" fill="none" stroke="#205c3b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('laporan')
        <svg {{ $atribut }}>
            <path fill="currentColor" d="M6 4h12a3 3 0 0 1 3 3v8.5L15.5 21H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3z"/>
            <rect fill="currentColor" x="7" y="2" width="1.8" height="4" rx=".9"/>
            <rect fill="currentColor" x="15.2" y="2" width="1.8" height="4" rx=".9"/>
            <path d="M7.5 10.5h9M7.5 14.5h5" fill="none" stroke="#205c3b" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('riwayat')
        <svg {{ $atribut }}>
            <circle fill="currentColor" cx="12" cy="12" r="10"/>
            <path d="M12 6.8V12l3.6 2.2" fill="none" stroke="#205c3b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('website')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M11 2.5H9c-5 0-7 2-7 7v5c0 5 2 7 7 7h6c5 0 7-2 7-7v-2"/>
            <path d="m16 3.6-7.4 7.4c-.3.3-.6.9-.6 1.3l-.4 2.6c-.2 1 .5 1.6 1.4 1.5l2.6-.4c.4-.1 1-.4 1.3-.7L20.4 8c1.2-1.2 1.8-2.7 0-4.5s-3.2-1.2-4.4.1z"/>
            <path d="M15 4.6c.6 2.2 2.3 3.9 4.4 4.4"/>
        </svg>
        @break

    @case('keluar')
        <svg {{ $atribut }}>
            <path fill="currentColor" d="M9 2.5h5.5a3 3 0 0 1 3 3V9h-6.2a3 3 0 0 0 0 6h6.2v3.5a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3v-13a3 3 0 0 1 3-3z"/>
            <path d="M11.3 12H22m0 0-2.8-2.8M22 12l-2.8 2.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('lonceng')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M12 3.5a5.5 5.5 0 0 0-5.5 5.5v2.6c0 .6-.3 1.5-.6 2L5 15.3c-.7 1.1-.2 2.4 1 2.8 4 1.3 8.1 1.3 12 0 1.1-.4 1.6-1.7 1-2.8l-.9-1.7c-.3-.5-.6-1.4-.6-2V9A5.5 5.5 0 0 0 12 3.5z"/>
            <path d="M14.5 18.8a2.6 2.6 0 0 1-5 0"/>
        </svg>
        @break

    @case('uang')
        <svg {{ $atribut }} {!! $garis !!}>
            <circle cx="9.5" cy="9" r="6.5"/>
            <path d="M11.3 7.2a2 2 0 0 0-1.8-.9c-1 0-1.8.5-1.8 1.3 0 2 3.7.8 3.7 2.8 0 .8-.8 1.4-1.9 1.4a2.2 2.2 0 0 1-2-1M9.5 5.2v7.6"/>
            <path d="M17.4 10.6a5.2 5.2 0 1 1-6.6 7.5"/>
        </svg>
        @break

    @case('stopwatch')
        <svg {{ $atribut }} {!! $garis !!}>
            <circle cx="12" cy="13.5" r="7.5"/>
            <path d="M12 9.5v4M9.5 2.8h5"/>
        </svg>
        @break

    @case('papan-centang')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M8.5 4H7a3 3 0 0 0-3 3v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3h-1.5"/>
            <rect x="8.5" y="2.5" width="7" height="3.5" rx="1.4"/>
            <path d="m8.8 13.2 2.2 2.2 4.4-4.6"/>
        </svg>
        @break

    @case('tambah-lingkaran')
        <svg {{ $atribut }}>
            <circle cx="12" cy="12" r="11" fill="#fff"/>
            <path d="M12 7v10M7 12h10" fill="none" stroke="#205c3b" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('tambah')
        <svg {{ $atribut }} fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <path d="M12 3v18M3 12h18"/>
        </svg>
        @break

    @case('edit')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M13.3 4.6 5.1 13.3c-.3.3-.6.9-.7 1.4l-.3 2.6c-.1.9.6 1.6 1.5 1.4l2.6-.4c.5-.1 1-.4 1.4-.7l8.2-8.7c1.4-1.5 2.1-3.2-.1-5.3-2.2-2.1-3.9-1.3-5.3.1z"/>
            <path d="M11.9 6.1a5.7 5.7 0 0 0 5 4.8M3 22h18"/>
        </svg>
        @break

    @case('hapus')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M3.5 6h17M9 6V4.5c0-.8.7-1.5 1.5-1.5h3c.8 0 1.5.7 1.5 1.5V6M18.5 6l-.7 12.6a2.5 2.5 0 0 1-2.5 2.4H8.7a2.5 2.5 0 0 1-2.5-2.4L5.5 6M10 10.5v6M14 10.5v6"/>
        </svg>
        @break

    @case('panah-kiri')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M14.5 5.5 8 12l6.5 6.5"/>
        </svg>
        @break

    @case('panah-kanan')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="m9.5 5.5 6.5 6.5-6.5 6.5"/>
        </svg>
        @break

    @case('sukses')
        <svg {{ $atribut }}>
            <circle cx="12" cy="12" r="11" fill="currentColor"/>
            <path d="m7 12.3 3.3 3.2L17 8.8" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('gagal')
        <svg {{ $atribut }}>
            <circle cx="12" cy="12" r="11" fill="currentColor"/>
            <path d="M12 6.8v6.4M12 16.6v.2" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('gambar')
        <svg {{ $atribut }} {!! $garis !!}>
            <rect x="3" y="4" width="18" height="16" rx="3"/>
            <circle cx="9" cy="9.5" r="1.8"/>
            <path d="m3.5 17 5-4.5 3.5 3 3-2.5 5.5 4.5"/>
        </svg>
        @break

    @case('kamera')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.7l1.4-2h4.8l1.4 2h1.7A2.5 2.5 0 0 1 20 8.5v8a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5z"/>
            <circle cx="12" cy="12.5" r="3.2"/>
        </svg>
        @break

    @case('mata')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
        @break

    @case('mata-tutup')
        <svg {{ $atribut }} {!! $garis !!}>
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/>
            <circle cx="12" cy="12" r="3"/>
            <path d="M4 20 20 4"/>
        </svg>
        @break

    @case('cek-lingkaran')
        <svg {{ $atribut }} {!! $garis !!}>
            <circle cx="12" cy="12" r="9"/>
            <path d="m8.3 12.2 2.5 2.5 4.9-5"/>
        </svg>
        @break

    @default
        <svg {{ $atribut }}></svg>
@endswitch
