<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Alamat foto untuk ditampilkan. Ada dua tempat foto:
 *   images/...  → bawaan project, di folder public
 *   lainnya     → unggahan admin, di storage/app/public
 */
class Foto
{
    public static function ada(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        return str_starts_with($path, 'images/')
            ? is_file(public_path($path))
            : Storage::disk('public')->exists($path);
    }

    /** Kalau fotonya tidak ada, pakai foto cadangan. */
    public static function url(?string $path, string $cadangan = ''): string
    {
        if ($path && preg_match('#^https?://#i', $path)) {
            return $path;
        }

        if (self::ada($path)) {
            return asset(str_starts_with($path, 'images/') ? $path : "storage/{$path}");
        }

        return $cadangan ? asset($cadangan) : '';
    }
}
