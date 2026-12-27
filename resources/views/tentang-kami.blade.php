@php
    // Halaman yang belum ada di website diarahkan ke bagian di Beranda, supaya tidak jadi 404.
    // Begitu route-nya dibuat, link di bawah otomatis pindah ke halaman aslinya.
    $linkEvent   = Route::has('event') ? route('event') : url('/') . '#event';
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
<title>Tentang Kami - Alas Pitu Baturraden</title>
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

/* Buttons & icons */
.social-icon{width:40px;height:40px;border-radius:50%;background:var(--green);display:flex;align-items:center;justify-content:center;flex:none}

/* Navbar */
.navbar .container{display:flex;align-items:center;justify-content:space-between;padding-top:24px;padding-bottom:24px}
.logo img{height:60px}
.nav-menu{display:flex;gap:8px;background:#f3f0e6;padding:10px 20px;border-radius:999px}
.nav-menu a{font-size:12px;padding:8px 22px;border-radius:999px}
.nav-menu a.active{background:var(--yellow);font-weight:600}
.btn-akun{display:flex;align-items:center;gap:10px;background:var(--yellow);padding:12px 24px;border-radius:999px;font-size:12px;font-weight:600}
.btn-akun .avatar{width:28px;height:28px;border-radius:50%;object-fit:cover}

/* Intro */
.intro{padding:60px 0 80px}
.intro .container{display:grid;grid-template-columns:1.4fr 1fr;gap:48px;align-items:center}
.intro h1{font-size:40px;font-weight:500;line-height:1.3;margin-bottom:12px}
.intro p{font-size:16px;max-width:600px}
.intro img{width:100%;height:220px;object-fit:cover;border-radius:16px}

/* Visi Misi */
.visi{padding:60px 0 80px}
.visi-head{display:grid;grid-template-columns:1fr 2fr;gap:48px;align-items:start;margin-bottom:40px}
.title-underline{font-size:36px;font-weight:500;color:var(--green)}
.title-underline::after{content:"";display:block;width:60px;height:5px;background:var(--yellow);border-radius:4px;margin-top:12px}
.visi-head p{font-size:15px;text-align:justify}
.visi-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.visi-card{background:var(--soft);border-radius:12px;padding:48px 28px;text-align:center;min-height:300px}
.visi-card .icon{width:64px;height:64px;margin:0 auto 16px}
.visi-card h3{font-size:20px;font-weight:600;color:var(--green);margin-bottom:12px}
.visi-card p{font-size:13px}

/* Testimoni */
.testi{padding:60px 0 80px}
.testi-head{text-align:center;margin-bottom:48px}
.testi-head h2{font-size:28px;font-weight:500;color:var(--green)}
.testi-head h3{font-size:40px;font-weight:500}
.testi-grid{display:grid;grid-template-columns:1fr 1fr;gap:32px}
.testi-card{background:var(--soft);border-radius:12px;padding:40px 56px}
.bubble{position:relative;background:#fff;border-radius:16px;padding:20px 24px;font-size:14px;box-shadow:0 4px 12px rgba(0,0,0,.06)}
.bubble::after{content:"";position:absolute;left:40px;bottom:-14px;border-left:14px solid transparent;border-right:14px solid transparent;border-top:16px solid #fff;transform:skewX(-20deg)}
.person{display:flex;align-items:center;gap:20px;margin:6px 0 0 60px}
.person .avatar{width:80px;height:80px;flex:none;border-radius:50%;overflow:hidden;border:4px solid #fff;box-shadow:0 4px 10px rgba(0,0,0,.15);background:#fff}
.person .avatar img{width:100%;height:100%;max-width:none;object-fit:cover;object-position:center;display:block;transform:scale(var(--zoom,1.5))}
.person h4{font-size:24px;font-weight:600;line-height:1.2}
.person small{display:block;font-size:11px}
.stars{color:var(--yellow);font-size:16px;letter-spacing:2px;margin-top:6px}

/* Kontak */
.contact{padding:60px 0 80px}
.contact .container{display:grid;grid-template-columns:1fr 1.2fr;gap:48px;align-items:center}
.contact h2{font-size:34px;font-weight:500;color:var(--green);line-height:1.3;margin-bottom:32px}
.contact-item{display:flex;align-items:center;gap:16px;margin-bottom:20px;font-size:15px}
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
  .intro .container,.contact .container,.visi-head,.visi-cards,.testi-grid{grid-template-columns:1fr}
  .testi-card{padding:26px 23px}
  .person{margin-left:24px}
  .footer-top{grid-template-columns:1fr 1fr}
  .navbar .container{flex-wrap:wrap;gap:16px}
  .nav-menu{order:3;width:100%;justify-content:space-between;gap:0;padding:8px}
  .nav-menu a{padding:8px 12px;white-space:nowrap}
  .intro h1{font-size:30px}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="container">
    <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="Alas Pitu"></a>
    <nav class="nav-menu">
      <a href="{{ url('/') }}">Beranda</a>
      <a href="{{ route('tentang') }}" class="active">Tentang Kami</a>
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

<!-- INTRO -->
<section class="intro">
  <div class="container">
    <div>
      <h1>Mengenal Lebih Dekat <span class="accent">Alas Pitu</span></h1>
      <p>Alas Pitu merupakan destinasi wisata di Baturraden yang menghadirkan pengalaman berkunjung dengan daya tarik alam dan sentuhan budaya yang khas. Melalui suasana yang menarik dan ornamen tradisional yang menghiasi kawasan wisata.</p>
    </div>
    <img src="{{ asset('images/tentang (2).jpg') }}" alt="Kawasan Alas Pitu">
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

<!-- TESTIMONI -->
<section class="testi">
  <div class="container">
    <div class="testi-head">
      <h2>Cerita Mereka</h2>
      <h3>Tentang Alas Pitu</h3>
    </div>
    <div class="testi-grid">
      <article class="testi-card">
        <div class="bubble">Alas Pitu jujur sangat baguss untuk wisata keluarga, karena di sana banyak hal hal yang bisa di explore.</div>
        <div class="person">
          <div class="avatar"><img src="{{ asset('images/testimoni-budi.jpg') }}" alt="Budi Santono"></div>
          <div>
            <h4>Budi Santono</h4>
            <small>Wisatawan</small>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </article>
      <article class="testi-card">
        <div class="bubble">Tempatnya menarik banget! Banyak spot unik buat foto dan suasananya nyaman untuk jalan-jalan bareng keluarga. Bakal pengin ke sini lagi!</div>
        <div class="person">
          <div class="avatar"><img src="{{ asset('images/testimoni-nadia.jpg') }}" alt="Nadia Putri"></div>
          <div>
            <h4>Nadia Putri</h4>
            <small>Wisatawan</small>
            <div class="stars">★★★★★</div>
          </div>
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
        <h5>Beranda</h5>
        <a href="{{ $linkEvent }}">Event</a>
        <a href="#kontak">Kontak</a>
      </div>
      <div class="footer-col">
        <h5>Tentang Kami</h5>
        <a href="{{ route('tentang') }}">Tentang Alas Pitu</a>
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
