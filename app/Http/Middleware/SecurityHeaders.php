<?php

namespace App\Http\Middleware;

use Closure;

class SecurityHeaders
{
    public function handle($request, Closure $next)
    {
        $r = $next($request);
        $r->headers->set('X-Frame-Options', 'DENY');
        $r->headers->set('X-Content-Type-Options', 'nosniff');
        $r->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $r->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        // 'unsafe-eval' para sa Alpine.js ng Breeze. Gumagana kapag naka-`npm run build` (hindi `npm run dev`).
        $r->headers->set('Content-Security-Policy',
            "default-src 'self'; img-src 'self' data:; script-src 'self' 'unsafe-eval'; " .
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net; font-src 'self' https://fonts.bunny.net; " .
            "frame-ancestors 'none'");
        return $r;
    }
}
