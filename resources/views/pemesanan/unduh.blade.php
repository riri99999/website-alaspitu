@php
    use BaconQrCode\Renderer\ImageRenderer;
    use BaconQrCode\Renderer\Image\SvgImageBackEnd;
    use BaconQrCode\Renderer\RendererStyle\RendererStyle;
    use BaconQrCode\Writer;

    // Data pemesanan
    $kodeBooking = $pesanan->kode_booking;

    $namaPemesan = $pesanan->user?->nama ?? '-';

    $namaTiket = $pesanan->judulTiket();

    $jumlahTiket = $pesanan->detailPesanan->sum('jumlah');

    $tanggalKunjungan = $pesanan->tanggal_kunjungan
        ->locale('id')
        ->translatedFormat('d F Y');

    $jamOperasional = !empty($jam)
        ? $jam . ' WIB'
        : '08.00 - 17.00 WIB';

    $sudahLewat = $pesanan->tanggal_kunjungan->format('Y-m-d')
        < now('Asia/Jakarta')->toDateString();

    // Logo Alas Pitu
    $logoPath = public_path('images/logo-alas-pitu.webp');

    $logo = is_file($logoPath)
        ? base64_encode(file_get_contents($logoPath))
        : null;

    // Membuat QR Code
    $renderer = new ImageRenderer(
        new RendererStyle(320, 4),
        new SvgImageBackEnd()
    );

    $writer = new Writer($renderer);

    $qrCode = $writer->writeString($kodeBooking);

    // Mengambil elemen SVG dari QR Code
    $document = new DOMDocument();

    $document->loadXML($qrCode, LIBXML_NONET);

    $qrElement = $document->documentElement;

    $qrElement->setAttribute('x', '800');
    $qrElement->setAttribute('y', '115');
    $qrElement->setAttribute('width', '320');
    $qrElement->setAttribute('height', '320');

    $qrSvg = $document->saveXML($qrElement);
@endphp

<svg xmlns="http://www.w3.org/2000/svg"
     xmlns:xlink="http://www.w3.org/1999/xlink"
     width="1200"
     height="620"
     viewBox="0 0 1200 620"
     font-family="Arial, sans-serif">

    <!-- BACKGROUND -->

    <rect width="1200"
          height="620"
          fill="#FFFDF2"/>

    <!-- KARTU TIKET -->

    <rect x="20"
          y="20"
          width="1160"
          height="580"
          rx="20"
          fill="#FFFFFF"
          stroke="#E0E7DE"
          stroke-width="2"/>

    <!-- HEADER HIJAU -->

    <path d="
        M40 20
        H1160
        Q1180 20 1180 40
        V110
        H20
        V40
        Q20 20 40 20
        Z"
        fill="#205B3E"/>

    <!-- LOGO -->

    @if ($logo)

        <image
            x="75"
            y="33"
            width="110"
            height="64"
            preserveAspectRatio="xMidYMid meet"
            xlink:href="data:image/webp;base64,{{ $logo }}"
        />

    @else

        <text x="75"
              y="77"
              fill="#FFFFFF"
              font-size="32"
              font-weight="bold">

            Alas Pitu

        </text>

    @endif

    <!-- JUDUL -->

    <text x="1110"
          y="78"
          text-anchor="end"
          fill="#FFFFFF"
          font-size="36"
          font-weight="bold">

        E Ticket

    </text>

    <!-- JENIS TIKET -->

    <text x="85"
          y="190"
          fill="#205B3E"
          font-size="19">

        Jenis Tiket

    </text>

    <text x="85"
          y="235"
          fill="#205B3E"
          font-size="36"
          font-weight="bold"
          @if (mb_strlen($namaTiket) > 28)
              textLength="570"
              lengthAdjust="spacingAndGlyphs"
          @endif
    >{{ $namaTiket }}</text>

    <!-- NAMA PEMESAN -->

    <text x="85"
          y="305"
          fill="#205B3E"
          font-size="16">

        Nama Pemesan

    </text>

    <text x="85"
          y="342"
          fill="#505050"
          font-size="26"
          font-weight="bold"
          @if (mb_strlen($namaPemesan) > 18)
              textLength="270"
              lengthAdjust="spacingAndGlyphs"
          @endif
    >{{ $namaPemesan }}</text>

    <!-- JUMLAH TIKET -->

    <text x="395"
          y="305"
          fill="#205B3E"
          font-size="16">

        Jumlah

    </text>

    <text x="395"
          y="342"
          fill="#505050"
          font-size="26"
          font-weight="bold">

        {{ $jumlahTiket }} Orang

    </text>

    <!-- TANGGAL KUNJUNGAN -->

    <text x="85"
          y="403"
          fill="#205B3E"
          font-size="16">

        Tanggal Kunjungan

    </text>

    <text x="85"
          y="440"
          fill="#505050"
          font-size="25"
          font-weight="bold">

        {{ $tanggalKunjungan }}

    </text>

    <!-- JAM OPERASIONAL -->

    <text x="395"
          y="403"
          fill="#205B3E"
          font-size="16">

        Jam Kunjungan

    </text>

    <text x="395"
          y="440"
          fill="#505050"
          font-size="25"
          font-weight="bold"
          @if (mb_strlen($jamOperasional) > 20)
              textLength="280"
              lengthAdjust="spacingAndGlyphs"
          @endif
    >{{ $jamOperasional }}</text>

    <!-- INFORMASI TIKET -->

    <rect x="85"
          y="485"
          width="590"
          height="65"
          rx="9"
          fill="#DFE9DB"/>

    <text x="380"
          y="512"
          text-anchor="middle"
          fill="#405047"
          font-size="15">

        Berlaku hanya pada tanggal kunjungan.

    </text>

    <text x="380"
          y="534"
          text-anchor="middle"
          fill="#405047"
          font-size="15">

        Satu QR untuk semua pengunjung dalam pesanan ini.

    </text>

    <!-- GARIS PEMISAH -->

    <line x1="730"
          y1="155"
          x2="730"
          y2="555"
          stroke="#205B3E"
          stroke-width="1.5"
          stroke-dasharray="6 6"/>

    <!-- QR CODE -->

    {!! $qrSvg !!}

    <!-- KODE BOOKING -->

    <text x="960"
          y="451"
          text-anchor="middle"
          fill="#205B3E"
          font-size="17">

        Kode Booking

    </text>

    <text x="960"
          y="493"
          text-anchor="middle"
          fill="#205B3E"
          font-size="34"
          font-weight="bold">

        {{ $kodeBooking }}

    </text>

    <!-- STATUS TIKET -->

    @if ($sudahLewat)

        <rect x="870"
              y="515"
              width="180"
              height="36"
              rx="18"
              fill="#FCE5E2"/>

        <text x="960"
              y="539"
              text-anchor="middle"
              fill="#A62D24"
              font-size="16"
              font-weight="bold">

            Kedaluwarsa

        </text>

    @else

        <rect x="870"
              y="515"
              width="180"
              height="36"
              rx="18"
              fill="#DFE9DB"/>

        <text x="960"
              y="539"
              text-anchor="middle"
              fill="#205B3E"
              font-size="16"
              font-weight="bold">

            Terverifikasi

        </text>

    @endif

</svg>