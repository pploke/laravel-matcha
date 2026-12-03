<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Satu resolver gambar menu untuk seluruh aplikasi.
 *
 * Urutan prioritas:
 * 1. Path lokal yang benar-benar ada di public/ atau public/storage/.
 * 2. URL eksternal asli (bukan placeholder example.com).
 * 3. Foto di public/images/menu yang namanya cocok dengan nama produk.
 * 4. null → komponen x-drink-image menampilkan ilustrasi gelas.
 */
class MenuImage
{
    /** @var array<string, string>|null slug nama file => nama file */
    private static ?array $menuFiles = null;

    public static function resolve(?string $source, ?string $name = null): ?string
    {
        $source = is_string($source) ? trim($source) : '';

        if ($source !== '') {
            $resolved = self::fromSource($source);

            if ($resolved !== null) {
                return $resolved;
            }
        }

        return self::fromMenu($name);
    }

    /** Cari foto asli berdasarkan nama produk. */
    public static function fromMenu(?string $name): ?string
    {
        if (! $name) {
            return null;
        }

        $slug = Str::slug($name);
        $files = self::menuFiles();

        if (isset($files[$slug])) {
            return asset('images/menu/' . $files[$slug]);
        }

        $matches = array_keys(array_filter(
            $files,
            fn(string $file) => str_contains($slug, $file),
            ARRAY_FILTER_USE_KEY
        ));

        usort($matches, fn(string $a, string $b) => strlen($b) <=> strlen($a));

        return $matches ? asset('images/menu/' . $files[$matches[0]]) : null;
    }

    private static function fromSource(string $source): ?string
    {
        if (str_starts_with($source, 'data:')) {
            return $source;
        }

        if (preg_match('#^(https?:)?//#', $source)) {
            $url = str_starts_with($source, '//') ? 'https:' . $source : $source;
            $host = (string) parse_url($url, PHP_URL_HOST);

            if ($host === '' || preg_match('/(^|\.)example\.(com|org|net)$/i', $host)) {
                return null;
            }

            return $source;
        }

        $clean = ltrim($source, '/');

        foreach ([$clean, 'public/' . $clean, 'storage/' . $clean] as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        return null;
    }

    /** @return array<string, string> */
    private static function menuFiles(): array
    {
        if (self::$menuFiles !== null) {
            return self::$menuFiles;
        }

        $files = [];
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $paths = glob(public_path('images/menu/*')) ?: [];

        foreach ($paths as $path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            if (! is_file($path) || ! in_array($ext, $allowed, true)) {
                continue;
            }

            $files[Str::slug(pathinfo($path, PATHINFO_FILENAME))] = basename($path);
        }

        return self::$menuFiles = $files;
    }
}
