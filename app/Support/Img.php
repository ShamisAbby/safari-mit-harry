<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Responsive image attributes.
 *
 * The site previously shipped ~5 MB of full-size JPEGs on the homepage with no
 * srcset and no width/height, which meant phones downloaded desktop-sized files
 * and every image shifted the layout as it loaded (a direct Core Web Vitals
 * penalty). A build step writes WebP variants at 480/960/1600px plus a manifest;
 * this class turns a stored path into the matching attributes.
 *
 * It degrades safely: if the manifest or a variant is missing, callers still get
 * the original src and simply lose the optimisation.
 */
class Img
{
    private static ?array $manifest = null;

    private static function manifest(): array
    {
        if (self::$manifest !== null) {
            return self::$manifest;
        }

        $file = storage_path('app/public/image-manifest.json');

        self::$manifest = is_file($file)
            ? (json_decode((string) file_get_contents($file), true) ?: [])
            : [];

        return self::$manifest;
    }

    /**
     * Build the attribute string for an <img>.
     *
     * @param  string  $path   path relative to storage/app/public
     * @param  string  $sizes  the CSS `sizes` hint for the browser
     */
    public static function attrs(string $path, string $sizes = '100vw'): string
    {
        $path = ltrim(str_replace('storage/', '', $path), '/');
        $entry = self::manifest()[$path] ?? null;

        if (! $entry) {
            // Unknown file: emit the original and skip the optimisation.
            return 'src="'.e(asset('storage/'.$path)).'" loading="lazy" decoding="async"';
        }

        $srcset = [];
        foreach (($entry['srcset'] ?? []) as $w => $rel) {
            $srcset[] = asset('storage/'.$rel).' '.$w.'w';
        }

        $out = 'src="'.e(asset('storage/'.($entry['webp'] ?? $path))).'"';

        if ($srcset) {
            $out .= ' srcset="'.e(implode(', ', $srcset)).'"';
            $out .= ' sizes="'.e($sizes).'"';
        }

        // Intrinsic dimensions let the browser reserve space before the bytes
        // arrive. This is what removes the layout shift.
        if (! empty($entry['w']) && ! empty($entry['h'])) {
            $out .= ' width="'.(int) $entry['w'].'" height="'.(int) $entry['h'].'"';
        }

        return $out.' decoding="async"';
    }

    /** Same, but for an above-the-fold image that must not be lazy-loaded. */
    public static function hero(string $path, string $sizes = '100vw'): string
    {
        return self::attrs($path, $sizes).' fetchpriority="high"';
    }

    /**
     * For images chosen in the admin panel, where the stored value may be either
     * a storage-relative path or an absolute external URL. External URLs cannot
     * be optimised, so they are emitted unchanged.
     */
    public static function fromSetting(string $key, string $fallback, string $sizes = '100vw'): string
    {
        $value = trim((string) \App\Models\Setting::get($key, ''));

        $use = $value !== '' ? $value : $fallback;

        // Absolute URLs (e.g. an external stock photo) cannot be optimised.
        if (str_starts_with($use, 'http')) {
            return 'src="'.e($use).'" loading="lazy" decoding="async"';
        }

        return self::attrs($use, $sizes);
    }
}
