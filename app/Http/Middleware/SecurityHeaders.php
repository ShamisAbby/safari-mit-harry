<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Baseline security response headers.
 *
 * The site previously sent none of these. They are cheap, standard, and one of
 * them (HSTS) is a documented Google ranking-adjacent signal via HTTPS quality;
 * the rest protect against clickjacking and MIME sniffing.
 *
 * Deliberately NOT setting a strict Content-Security-Policy here: the site
 * loads CSS/JS from four external CDNs and uses inline styles throughout, so a
 * tight policy would break rendering. That needs a separate, tested pass.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only send HSTS over HTTPS — sending it on plain HTTP does nothing
        // and is ignored by browsers.
        if ($request->secure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'geolocation=(), microphone=(), camera=(), payment=()'
        );

        return $response;
    }
}
