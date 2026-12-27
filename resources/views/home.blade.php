@php
    // Halaman yang belum ada di website diarahkan ke bagian di Beranda, supaya tidak jadi 404.
    // Begitu route-nya dibuat, link di bawah otomatis pindah ke halaman aslinya.
    $linkTentang = Route::has('tentang') ? route('tentang') : '#tentang';
    $linkEvent   = Route::has('event') ? route('event') : '#event';
    $linkTiket   = match (true) {
        Route::has('tiket')            => route('tiket'),
        Route::has('pemesanan.create') => route('pemesanan.create'),
        default                        => $linkEvent,
    };

    $instagram = 'https://www.instagram.com/alaspitu_baturraden';
    $tiktok    = 'https://www.tiktok.com/@alaspitubaturraden';
    $lokasi    = 'https://www.google.com/maps/search/?api=1&query=Alas+Pitu+Baturraden';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Alas Pitu Baturraden</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --green:#1F5C3A; --yellow:#FFB800; --cream:#FDFAF1; --soft:#FFEDB8; --text:#3a3a3a;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cream);color:var(--text);line-height:1.5}
img{display:block;max-width:100%}
a{text-decoration:none;color:inherit}
.container{max-width:1200px;margin:0 auto;padding:0 24px}
.accent{color:var(--yellow)}

/* Buttons */
.btn{display:inline-flex;align-items:center;gap:10px;background:var(--yellow);color:var(--green);
  padding:12px 28px;border-radius:999px;font-weight:500;font-size:15px}
.btn-sm{padding:6px 16px;font-size:12px}

/* Navbar */
.navbar .container{display:flex;align-items:center;justify-content:space-between;padding-top:24px;padding-bottom:24px}
.logo img{height:60px}
.nav-menu{display:flex;gap:8px;background:#f3f0e6;padding:10px 20px;border-radius:999px}
.nav-menu a{font-size:12px;padding:8px 22px;border-radius:999px}
.nav-menu a.active{background:var(--yellow);font-weight:600}
.btn-akun .avatar{width:28px;height:28px;border-radius:50%;object-fit:cover}
.btn-akun{display:flex;align-items:center;gap:10px;background:var(--yellow);padding:12px 24px;border-radius:999px;font-size:12px;font-weight:600}

/* Hero */
.hero .container{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;padding-top:40px;padding-bottom:90px}
.hero h1{font-size:44px;line-height:1.25;color:var(--green);font-weight:500;margin-bottom:24px}
.hero p{max-width:420px;font-size:15px;margin-bottom:28px}
.socials{display:flex;gap:12px;margin-top:20px}
.social-icon{width:40px;height:40px;border-radius:50%;background:var(--green);color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px}
.hero-img{position:relative}
.hero-img > img{width:100%;height:420px;object-fit:cover;border-radius:16px}
.review-card{position:absolute;right:24px;bottom:-40px;background:#fff;border-radius:16px;padding:14px 20px;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:260px}
.review-card .top{font-size:13px;font-weight:600;display:flex;gap:8px;align-items:center}
.review-card .bottom{display:flex;align-items:center;gap:12px;margin-top:8px;font-weight:700;font-size:18px}
.avatars{display:flex}
.avatars img{width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid #fff;margin-left:-8px}
.avatars .more{width:34px;height:34px;border-radius:50%;background:var(--green);color:#fff;font-size:10px;display:flex;align-items:center;justify-content:center;margin-left:-8px}

/* Tentang */
.about{background:var(--green);color:#fff;padding:80px 0}
.about .container{display:grid;grid-template-columns:1.1fr 1fr;gap:48px;align-items:center}
.about h2{font-size:36px;font-weight:500;line-height:1.3;margin-bottom:16px}
.about p{font-size:15px;max-width:560px}
.about img{width:100%;height:220px;object-fit:cover;border-radius:12px}

/* Visi Misi */
.visi{padding:80px 0}
.visi-head{display:grid;grid-template-columns:1fr 2fr;gap:48px;align-items:start;margin-bottom:40px}
.title-underline{font-size:36px;font-weight:500;color:var(--green)}
.title-underline::after{content:"";display:block;width:60px;height:5px;background:var(--yellow);border-radius:4px;margin-top:12px}
.visi-head p{font-size:15px;text-align:justify}
.visi-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.visi-card{background:var(--soft);border-radius:12px;padding:48px 28px;text-align:center;min-height:300px}
.visi-card .icon{width:64px;height:64px;margin:0 auto 16px}
.visi-card h3{font-size:20px;font-weight:600;color:var(--green);margin-bottom:12px}
.visi-card p{font-size:13px}

/* Event */
.event{padding:60px 0 80px}
.event-head{text-align:center;margin-bottom:48px}
.event-head h2{font-size:28px;font-weight:500;color:var(--green)}
.event-head h2::after{content:"";display:block;width:60px;height:5px;background:var(--yellow);border-radius:4px;margin:8px auto 24px}
.event-head h3{font-size:34px;font-weight:500}
.event-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.event-card{position:relative;height:310px;border-radius:12px;overflow:hidden;color:#fff}
.event-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.event-card::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(to top,rgba(31,92,58,.95) 0%,rgba(31,92,58,.6) 45%,rgba(31,92,58,.1) 100%)}
.event-info{position:absolute;z-index:2;left:44px;right:40px;bottom:32px;display:flex;justify-content:space-between;align-items:flex-end;gap:16px}
.event-info h4{font-size:36px;font-weight:500;line-height:1.2}
.event-info p{font-size:13px;max-width:220px}

/* Kontak */
.contact{padding:60px 0 80px}
.contact .container{display:grid;grid-template-columns:1fr 1.2fr;gap:48px;align-items:center}
.contact h2{font-size:34px;font-weight:500;color:var(--green);line-height:1.3;margin-bottom:32px}
.contact-item{display:flex;align-items:center;gap:16px;margin-bottom:20px;font-size:15px}
.contact-item .social-icon{width:40px;height:40px;flex:none}
.map iframe{width:100%;height:280px;border:0;border-radius:8px}

/* Footer */
footer{background:var(--green);color:#fff;padding:60px 0 24px}
.footer-top{display:grid;grid-template-columns:auto 1fr auto auto auto;gap:40px;align-items:start}
.footer-logo img{height:56px}
.footer-top p{font-size:12px;max-width:200px}
.footer-col h5{color:var(--yellow);font-weight:500;font-size:14px;margin-bottom:12px}
.footer-col a{display:block;font-size:12px;margin-bottom:10px}
.footer-social{display:flex;align-items:center;gap:10px}
.footer-social a{margin-bottom:0}
.footer-social img{width:14px;height:auto}
.copyright{text-align:center;font-size:12px;margin-top:80px}

/* Responsive */
@media(max-width:900px){
  .hero .container,.about .container,.contact .container,.visi-head{grid-template-columns:1fr}
  .visi-cards,.event-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr 1fr}
  .navbar .container{flex-wrap:wrap;gap:16px}
  .nav-menu{order:3;width:100%;justify-content:space-between;gap:0;padding:8px}
  .nav-menu a{padding:8px 12px;white-space:nowrap}
  .hero h1{font-size:34px}
  .event-info{left:20px;right:20px;bottom:24px}
  .event-info h4{font-size:26px}
  .event-info .btn{flex:none}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="container">
    <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="Alas Pitu"></a>
    <nav class="nav-menu">
      <a href="{{ url('/') }}" class="active">Beranda</a>
      <a href="{{ $linkTentang }}">Tentang Kami</a>
      <a href="{{ $linkEvent }}">Jadwal Show</a>
      <a href="{{ $linkTiket }}">Tiket</a>
    </nav>
    @auth
      <a href="{{ route('profile.index') }}" class="btn-akun">
        <img class="avatar" src="{{ auth()->user()->foto_profil ? route('profile.photo') : asset('images/avatar-user.jpg') }}" alt="">
        {{ auth()->user()->nama ?? 'Akun' }}
      </a>
    @else
      <a href="{{ route('login') }}" class="btn-akun"><img src="{{ asset('images/icon-user.png') }}" alt="" width="16" height="16"> Akun</a>
    @endauth
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div>
      <h1>Lebih Dekat dengan <span class="accent">Alam</span>,<br>Lebih Banyak Cerita</h1>
      <p>Alas Pitu Baturraden hadir sebagai destinasi wisata alam bagi siapa saja yang ingin menikmati suasana hijau, udara sejuk.</p>
      <a href="{{ $linkTentang }}" class="btn">Kenali Alas Pitu <span>→</span></a>
      <div class="socials">
        <a href="{{ $instagram }}" target="_blank" rel="noopener" class="social-icon"><img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram" width="18"></a>
        <a href="{{ $tiktok }}" target="_blank" rel="noopener" class="social-icon"><img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok" width="18"></a>
        <a href="{{ $lokasi }}" target="_blank" rel="noopener" class="social-icon"><img src="{{ asset('images/icon-location.png') }}" alt="Lokasi" width="18"></a>
      </div>
    </div>
    <div class="hero-img">
      <img src="{{ asset('images/hero.jpg') }}" alt="Gerbang Alas Pitu">
      <div class="review-card">
        <div class="top">15K reviews on <span>★★★★★</span></div>
        <div class="bottom">
          <img src="{{ asset('images/icon-forward.png') }}" alt="" width="18" height="18">
          <span>4.9</span>
          <div class="avatars">
            <img src="{{ asset('images/avatar-1.jpg') }}" alt="">
            <img src="{{ asset('images/avatar-2.jpg') }}" alt="">
            <img src="{{ asset('images/avatar-3.jpg') }}" alt="">
            <img src="{{ asset('images/avatar-4.jpg') }}" alt="">
            <span class="more">15K</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TENTANG -->
<section class="about" id="tentang">
  <div class="container">
    <div>
      <h2>Mengenal Lebih Dekat<br><span class="accent">Alas Pitu</span></h2>
      <p>Alas Pitu merupakan destinasi wisata di Baturraden yang menghadirkan pengalaman berkunjung dengan daya tarik alam dan sentuhan budaya yang khas. Melalui suasana yang menarik dan ornamen tradisional yang menghiasi kawasan wisata.</p>
    </div>
    <img src="{{ asset('images/tentang.jpg') }}" alt="Kawasan Alas Pitu">
  </div>
</section>

<!-- VISI & MISI -->
<section class="visi">
  <div class="container">
    <div class="visi-head">
      <h2 class="title-underline">Visi &amp; Misi</h2>
      <p>Visi utama dari Alas Pitu Baturraden berlandaskan pada moto perusahaan, yaitu "Maju Bersama". Visi ini menjadi prinsip mendasar yang ditanamkan secara berkelanjutan kepada seluruh elemen karyawan</p>
    </div>
    <div class="visi-cards">
      <div class="visi-card">
        <img class="icon" src="{{ asset('images/icon-award.png') }}" alt="">
        <h3>Atraksi Wisata Unggulan</h3>
        <p>Mengembangkan dan menyajikan wahana wisata terpadu yang menjadi daya tarik utama</p>
      </div>
      <div class="visi-card">
        <img class="icon" src="{{ asset('images/icon-award.png') }}" alt="">
        <h3>Wisata Edukatif dan Budaya</h3>
        <p>Menyediakan sarana rekreasi tematik yang mengedukasi masyarakat melalui pengenalan unsur kebudayaan &amp; alam.</p>
      </div>
      <div class="visi-card">
        <img class="icon" src="{{ asset('images/icon-award.png') }}" alt="">
        <h3>Inovasi Pertunjukan</h3>
        <p>Menghadirkan pertunjukan langsung berkala sebagai nilai keunggulan kompetitif yang membedakan Alas Pitu.</p>
      </div>
    </div>
  </div>
</section>

<!-- EVENT -->
<section class="event" id="event">
  <div class="container">
    <div class="event-head">
      <h2>Event</h2>
      <h3>Temukan Keseruan di Alas Pitu</h3>
    </div>
    <div class="event-grid">
      <article class="event-card">
        <img src="{{ asset('images/event-minizoo.jpg') }}" alt="Mini Zoo">
        <div class="event-info">
          <div><h4>Mini Zoo</h4><p>wisata yang memadukan hiburan dan pembelajaran.</p></div>
          <a href="{{ $linkEvent }}" class="btn btn-sm">Selengkapnya →</a>
        </div>
      </article>
      <article class="event-card">
        <img src="{{ asset('images/event-cowboy.jpg') }}" alt="Cowboy Teater">
        <div class="event-info">
          <div><h4>Cowboy Teater</h4><p>Pertunjukan yang menarik dan menghibur</p></div>
          <a href="{{ $linkEvent }}" class="btn btn-sm">Selengkapnya →</a>
        </div>
      </article>
      <article class="event-card">
        <img src="{{ asset('images/event-edutaiment.jpg') }}" alt="Edutaiment">
        <div class="event-info">
          <div><h4>Edutaiment</h4><p>wisata yang memadukan hiburan dan pembelajaran.</p></div>
          <a href="{{ $linkEvent }}" class="btn btn-sm">Selengkapnya →</a>
        </div>
      </article>
      <article class="event-card">
        <img src="{{ asset('images/event-waterpark.jpg') }}" alt="WaterPark">
        <div class="event-info">
          <div><h4>WaterPark</h4><p>wisata yang memadukan hiburan dan pembelajaran.</p></div>
          <a href="{{ $linkEvent }}" class="btn btn-sm">Selengkapnya →</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- KONTAK -->
<section class="contact" id="kontak">
  <div class="container">
    <div>
      <h2>Mari Terhubung dan Jelajahi<br><span class="accent">Alas Pitu</span> Bersama</h2>
      <div class="contact-item"><span class="social-icon"><img src="{{ asset('images/icon-instagram.png') }}" alt="" width="18"></span> @@alaspitu_baturraden</div>
      <div class="contact-item"><span class="social-icon"><img src="{{ asset('images/icon-tiktok.png') }}" alt="" width="18"></span> @@alaspitubaturraden</div>
      <div class="contact-item"><span class="social-icon"><img src="{{ asset('images/icon-location.png') }}" alt="" width="18"></span> Jalan Raya Baturaden Karangmangu Central Java</div>
    </div>
    <div class="map">
      <iframe src="https://www.google.com/maps?q=Alas+Pitu+Baturraden&output=embed" loading="lazy" allowfullscreen></iframe>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-top">
      <a href="{{ url('/') }}" class="footer-logo"><img src="{{ asset('images/logo.png') }}" alt="Alas Pitu"></a>
      <p>Ajak keluargamu dan teman-temanmu berkunjung ke Alas Pitu Baturraden hari ini!</p>
      <div class="footer-col">
        <h5><a href="{{ url('/') }}">Beranda</a></h5>
        <a href="{{ $linkEvent }}">Event</a>
        <a href="#kontak">Kontak</a>
      </div>
      <div class="footer-col">
        <h5><a href="{{ $linkTentang }}">Tentang Kami</a></h5>
      </div>
      <div class="footer-col">
        <h5>Follow Us</h5>
        <div class="footer-social">
          <a href="{{ $instagram }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-instagram.png') }}" alt="Instagram"></a>
          <a href="{{ $tiktok }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-tiktok.png') }}" alt="TikTok"></a>
          <a href="{{ $lokasi }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-location.png') }}" alt="Lokasi"></a>
        </div>
      </div>
    </div>
    <p class="copyright">Copyright © 2026</p>
  </div>
</footer>

</body>
</html>
