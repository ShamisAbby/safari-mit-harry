<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One address per page for search engines.
 *
 * safarimitharry.com and www.safarimitharry.com both serve the site, so every
 * page existed twice and the two copies split their ranking signals. This
 * sends the bare domain to www with a permanent (301) redirect.
 *
 * Only the host is changed: http -> https is already handled by HSTS and the
 * Hostinger CDN, and redirecting on the scheme here could loop when the CDN
 * talks plain http to the origin. Other hosts (localhost, previews) are left
 * alone.
 */
class CanonicalHost
{
    public const HOST = 'www.safarimitharry.com';

    private const ALIASES = ['safarimitharry.com'];

    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        if (in_array($host, self::ALIASES, true) && in_array($request->method(), ['GET', 'HEAD'], true)) {
            return redirect()->to('https://'.self::HOST.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
