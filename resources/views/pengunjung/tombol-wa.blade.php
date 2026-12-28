{{-- Tombol WhatsApp admin yang melayang di pojok kanan bawah semua halaman pengunjung --}}
@if ($wa = \App\Support\Teks::wa(\App\Models\BerandaKonten::kontak()['whatsapp'] ?? '', 'Halo Admin Alas Pitu, saya mau bertanya.'))
<style>
.tombol-wa{position:fixed;right:24px;bottom:24px;z-index:60;display:flex;align-items:center;justify-content:center;width:58px;height:58px;border-radius:50%;background:#25d366;box-shadow:0 6px 18px rgba(0,0,0,.25);transition:transform .2s}
.tombol-wa:hover,.tombol-wa:focus-visible{transform:scale(1.08)}
.tombol-wa img{width:32px;height:32px}
@media(max-width:600px){.tombol-wa{right:16px;bottom:16px;width:52px;height:52px}}
@media print{.tombol-wa{display:none}}
</style>
<a class="tombol-wa" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat admin lewat WhatsApp"><img src="{{ asset('images/icon-whatsapp.svg') }}" alt=""></a>
@endif
