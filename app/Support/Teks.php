<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/** Merapikan isian admin di Kelola Website sebelum ditampilkan ke pengunjung. */
class Teks
{
    /** "Mengenal *Alas Pitu*" → kata di antara tanda bintang jadi kuning. */
    public static function judul(?string $teks): HtmlString
    {
        return new HtmlString(preg_replace('/\*([^*]+)\*/', '<span class="accent">$1</span>', e($teks)));
    }

    /** Isian link: alamat lengkap (https://...) atau halaman sendiri (/pesan). Selain itu ke Beranda. */
    public static function link(?string $link): string
    {
        $link = trim((string) $link);

        return match (true) {
            (bool) preg_match('#^https?://#i', $link) => $link,
            str_starts_with($link, '/')               => url($link),
            default                                   => url('/'),
        };
    }

    /** "0822..." → alamat chat WhatsApp (62822...). Kosong kalau nomornya belum diisi. */
    public static function wa(?string $nomor, string $pesan = ''): string
    {
        $nomor = preg_replace(['/\D+/', '/^0/'], ['', '62'], (string) $nomor);

        return $nomor === '' ? '' : "https://wa.me/{$nomor}" . ($pesan === '' ? '' : '?text=' . rawurlencode($pesan));
    }

    /** "@alaspitu" atau alamat lengkap → alamat lengkap. */
    public static function sosmed(?string $akun, string $situs): string
    {
        $akun = trim((string) $akun);

        return preg_match('#^https?://#i', $akun) ? $akun : $situs . rawurlencode(ltrim($akun, '@'));
    }
}
