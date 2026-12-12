<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * OWASP baseline headers. The admin CSP allows only same-origin scripts/styles
 * (Vite-built assets) — no inline script, no third-party origins.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Frame-Options', 'DENY');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $headers->remove('X-Powered-By');

        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $headers->set('Content-Security-Policy', $this->csp($request));

        return $response;
    }

    private function csp(Request $request): string
    {
        // JSON API and downloads: nothing may execute or embed.
        if ($request->is('api/*') || $request->is('storage/*')) {
            return "default-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'";
        }

        $self = "'self'";
        $dev = '';
        if (Vite::isRunningHot()) {
            $hot = trim((string) @file_get_contents(public_path('hot')));
            $ws = preg_replace('#^http#', 'ws', $hot);
            $dev = " {$hot} {$ws}";
        }

        // Media thumbnails are served from the public disk URL (APP_URL or a CDN), which may
        // differ from the host the admin is opened on (www vs bare domain, 127.0.0.1 vs localhost).
        $media = $this->origin((string) config('filesystems.disks.'.config('hmx.media.disk').'.url'));

        return implode('; ', [
            "default-src {$self}",
            "script-src {$self}{$dev}",
            "style-src {$self}{$dev}",
            "img-src {$self} data: blob:".($media ? " {$media}" : ''),
            "font-src {$self}",
            "connect-src {$self}{$dev}",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "base-uri {$self}",
            "form-action {$self}",
        ]);
    }

    /** scheme://host[:port] of an absolute URL, or null. */
    private function origin(string $url): ?string
    {
        $parts = parse_url($url);
        if (! isset($parts['scheme'], $parts['host']) || ! in_array($parts['scheme'], ['http', 'https'], true)) {
            return null;
        }

        return $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
    }
}
