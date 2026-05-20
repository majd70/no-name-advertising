<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), camera=(), microphone=()');

        // HSTS only when the request is already HTTPS (so we don't lock localhost into HTTPS).
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Liberal CSP — the site loads Google reCAPTCHA, Google Fonts, picsum.photos, etc.
        // Tighten this list before going to production.
        if (! app()->environment('local')) {
            $csp = "default-src 'self'; "
                ."script-src 'self' 'unsafe-inline' https://www.google.com https://www.gstatic.com; "
                ."style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
                ."font-src 'self' https://fonts.gstatic.com data:; "
                ."img-src 'self' data: https: blob:; "
                ."frame-src https://www.google.com https://maps.google.com; "
                ."connect-src 'self' https://www.google.com;";
            $response->headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
