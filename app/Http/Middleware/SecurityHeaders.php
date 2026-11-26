<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(self), camera=(), microphone=()');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Content-Security-Policy',
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://app.sandbox.midtrans.com https://app.midtrans.com; " .
            "style-src 'self' 'unsafe-inline'; " .
            "img-src 'self' data: blob: https://img.youtube.com; " .
            "font-src 'self' data:; " .
            "connect-src 'self' https://www.emsifa.com; " .
            "frame-src https://www.youtube.com https://app.sandbox.midtrans.com https://app.midtrans.com; " .
            "object-src 'none'; " .
            "base-uri 'self';"
        );

        return $response;
    }
}
