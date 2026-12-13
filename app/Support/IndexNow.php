<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * IndexNow: tells Bing, Yandex, Seznam and others straight away that a page
 * was added or changed, instead of waiting for the next crawl. The key file
 * public/{KEY}.txt proves we own the site. Google does not use IndexNow; it
 * follows the sitemap submitted in Search Console.
 */
class IndexNow
{
    public const KEY  = '26f7e36c6f66fae220d8428a9856230c';
    public const HOST = 'www.safarimitharry.com';

    /** @param string[] $urls */
    public static function submit(array $urls): void
    {
        $urls = array_values(array_filter($urls, fn ($u) => str_starts_with($u, 'https://'.self::HOST.'/')));
        if (! $urls || ! app()->isProduction()) {
            return;
        }

        try {
            Http::timeout(4)->post('https://api.indexnow.org/indexnow', [
                'host'        => self::HOST,
                'key'         => self::KEY,
                'keyLocation' => 'https://'.self::HOST.'/'.self::KEY.'.txt',
                'urlList'     => $urls,
            ]);
        } catch (\Throwable $e) {
            Log::info('IndexNow ping failed: '.$e->getMessage());
        }
    }
}
