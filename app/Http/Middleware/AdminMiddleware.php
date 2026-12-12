<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }

        if (!auth()->user()->hasAnyRole(['super-admin', 'admin', 'editor', 'tour-manager', 'booking-manager', 'seo-manager'])) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
