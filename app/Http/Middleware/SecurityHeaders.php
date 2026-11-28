<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Browser-side defences for every HTML page.
 *
 * The Content-Security-Policy only allows resources from this origin (plus
 * Google Fonts, imported by AdminLTE's stylesheet). Inline scripts are still
 * needed by the AdminLTE-era views, but the policy stops injected code from
 * loading external scripts, sending data to other hosts (connect-src,
 * form-action) or framing the app. Non-HTML responses (e.g. the PDF manual)
 * are left alone so the browser's viewer keeps working.
 */
class SecurityHeaders
{
    private const CSP = [
        "default-src 'self'",
        "script-src 'self' 'unsafe-inline'",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
        "font-src 'self' data: https://fonts.gstatic.com",
        "img-src 'self' data:",
        "connect-src 'self'",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');

        if (str_contains((string) $headers->get('Content-Type'), 'text/html')) {
            $headers->set('Content-Security-Policy', implode('; ', self::CSP));
            $headers->set('X-Frame-Options', 'SAMEORIGIN');
        }

        // Pages behind the login must not be stored by shared caches or
        // shown again from the back button after logging out.
        if ($request->user()) {
            $headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
