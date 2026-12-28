<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    /**
     * Menghasilkan URL gambar untuk path aset bawaan (images/...), berkas unggahan di disk default
     * (FILESYSTEM_DISK), maupun URL absolut, dengan gambar fallback bila kolom kosong.
     */
    public static function url(?string $path, string $fallback = 'images/hero_kampus_teknik.jpg'): string
    {
        if (! is_string($path) || trim($path) === '') {
            return asset(ltrim($fallback, '/'));
        }

        $path = trim($path);

        if (str_contains($path, '://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        return Storage::url($path);
    }
}
