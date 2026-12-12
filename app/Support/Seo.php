<?php

namespace App\Support;

/**
 * Small helpers for page metadata.
 *
 * `title()` exists because tour pages were rendering the brand twice
 * ("... | Safari Mit Harry | Safari Mit Harry", averaging 88 characters)
 * whenever a stored seo_title already ended with it. Appending through this
 * helper is idempotent, so that cannot come back however the stored value is
 * edited later in the admin panel.
 */
class Seo
{
    public const BRAND = 'Safari Mit Harry';

    /** Google truncates around 60 characters; keep the brand visible. */
    public const MAX_TITLE = 60;

    public static function title(?string $text): string
    {
        $text = trim((string) $text);

        if ($text === '' || $text === self::BRAND) {
            return self::BRAND.' | Safaris in Tansania & Sansibar';
        }

        // Already branded (in any position)? Leave it alone.
        if (stripos($text, self::BRAND) !== false) {
            return $text;
        }

        $full = $text.' | '.self::BRAND;

        // If adding the brand would overflow, keep the descriptive part:
        // Google frequently appends the site name itself anyway.
        return mb_strlen($full) <= self::MAX_TITLE ? $full : $text;
    }

    /** Trim a description to `$max` characters on a word boundary. */
    public static function description(?string $text, int $max = 158): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));

        if ($text === '' || mb_strlen($text) <= $max) {
            return $text;
        }

        $cut = mb_substr($text, 0, $max);
        $sp  = mb_strrpos($cut, ' ');

        return rtrim($sp ? mb_substr($cut, 0, $sp) : $cut, " ,;:–-").'.';
    }
}
