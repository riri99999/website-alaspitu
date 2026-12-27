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

    /** "@alaspitu" atau alamat lengkap → alamat lengkap. */
    public static function sosmed(?string $akun, string $situs): string
    {
        $akun = trim((string) $akun);

        return preg_match('#^https?://#i', $akun) ? $akun : $situs . rawurlencode(ltrim($akun, '@'));
    }
}
