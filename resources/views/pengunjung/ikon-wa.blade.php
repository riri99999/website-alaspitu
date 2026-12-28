{{-- Ikon WhatsApp di footer. Nomornya diatur admin di Kelola Website → Beranda → Kontak & Peta --}}
@if ($wa = \App\Support\Teks::wa(\App\Models\BerandaKonten::kontak()['whatsapp'] ?? ''))
<a href="{{ $wa }}" target="_blank" rel="noopener"><img src="{{ asset('images/icon-whatsapp.svg') }}" alt="WhatsApp"></a>
@endif
