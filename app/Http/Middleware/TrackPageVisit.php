<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisit
{
    // Known bot user-agent fragments
    private const BOT_PATTERNS = [
        'bot', 'crawl', 'spider', 'slurp', 'mediapartners',
        'facebookexternalhit', 'whatsapp', 'curl', 'wget',
        'python-requests', 'go-http', 'httpclient', 'lighthouse',
    ];

    // Pages to exclude from tracking
    private const EXCLUDED_PREFIXES = [
        '/admin', '/_debugbar', '/telescope', '/horizon',
        '/livewire', '/_ignition',
    ];

    private const EXCLUDED_EXTENSIONS = [
        '.css', '.js', '.png', '.jpg', '.jpeg', '.gif',
        '.ico', '.svg', '.woff', '.woff2', '.ttf', '.map',
        '.xml', '.txt',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track GET requests that return HTML
        if ($request->method() !== 'GET') {
            return $response;
        }

        $path = $request->path();

        // Skip admin and asset paths
        foreach (self::EXCLUDED_PREFIXES as $prefix) {
            if (str_starts_with('/' . $path, $prefix)) {
                return $response;
            }
        }

        $url = $request->path();
        foreach (self::EXCLUDED_EXTENSIONS as $ext) {
            if (str_ends_with($url, $ext)) {
                return $response;
            }
        }

        // Skip non-200/301/302 responses
        if (!in_array($response->getStatusCode(), [200, 301, 302])) {
            return $response;
        }

        // Detect bots
        $userAgent = strtolower($request->userAgent() ?? '');
        $isBot = false;
        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains($userAgent, $pattern)) {
                $isBot = true;
                break;
            }
        }

        // Detect device type
        $device = $this->detectDevice($userAgent);
        $browser = $this->detectBrowser($userAgent);
        $pageName = $this->resolvePageName($request);

        // Check if this session already visited this URL (unique visit tracking)
        $sessionKey = 'visited_' . md5($request->path());
        $isUnique = !session()->has($sessionKey);
        if ($isUnique && !$isBot) {
            session()->put($sessionKey, true);
        }

        // Fire and forget  don't slow down the response
        try {
            PageVisit::create([
                'url'        => '/' . ltrim($request->path(), '/'),
                'page_name'  => $pageName,
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 500),
                'referer'    => substr($request->headers->get('referer', ''), 0, 500),
                'session_id' => session()->getId(),
                'device'     => $device,
                'browser'    => $browser,
                'is_unique'  => $isUnique,
                'is_bot'     => $isBot,
                'visited_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Silently fail  never break the user's request
        }

        return $response;
    }

    private function detectDevice(string $ua): string
    {
        if (preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) {
            return 'mobile';
        }
        return 'desktop';
    }

    private function detectBrowser(string $ua): string
    {
        $browsers = [
            'Edge'    => '/edg\//i',
            'Chrome'  => '/chrome/i',
            'Firefox' => '/firefox/i',
            'Safari'  => '/safari/i',
            'Opera'   => '/opera|opr/i',
            'IE'      => '/msie|trident/i',
        ];
        foreach ($browsers as $name => $pattern) {
            if (preg_match($pattern, $ua)) {
                return $name;
            }
        }
        return 'Other';
    }

    private function resolvePageName(Request $request): string
    {
        $routeName = $request->route()?->getName() ?? '';
        $path = '/' . ltrim($request->path(), '/');

        $names = [
            'home'             => 'Startseite',
            'about'            => 'Über Uns',
            'zanzibar'         => 'Sansibar Touren',
            'safaris'          => 'Tansania Safaris',
            'safaris.daytrips' => 'Tagesausflüge',
            'safaris.multiday' => 'Mehrtägige Safaris',
            'contact'          => 'Kontakt',
            'wishlist'         => 'Wunschliste',
            'search'           => 'Suche',
        ];

        if (isset($names[$routeName])) {
            return $names[$routeName];
        }

        if ($routeName === 'tour.show') {
            $slug = $request->route('slug') ?? '';
            return 'Tour: ' . str_replace('-', ' ', ucwords($slug, '-'));
        }

        if ($routeName === 'booking.create') {
            return 'Buchung: ' . str_replace('-', ' ', ucwords($request->route('slug') ?? '', '-'));
        }

        if ($routeName === 'booking.confirmation') {
            return 'Buchungsbestätigung';
        }

        // Fallback: use path
        return $path ?: '/';
    }
}
