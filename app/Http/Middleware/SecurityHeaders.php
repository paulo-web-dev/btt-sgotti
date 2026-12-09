<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeçalhos de segurança, CSP básica e noindex (homologação e painel).
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        if (config('site.force_https')) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Em desenvolvimento o servidor do Vite roda em outra origem: CSP só fora do ambiente local.
        if (! app()->environment('local', 'testing')) {
            $headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        }

        if (config('site.noindex') || $request->is('painel', 'painel/*')) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        // Alpine/Livewire exigem 'unsafe-eval'; terceiros só são chamados após consentimento.
        $directives = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://challenges.cloudflare.com https://www.googletagmanager.com https://cdn.trustindex.io https://*.trustindex.io",
            "style-src 'self' 'unsafe-inline' https://cdn.trustindex.io https://*.trustindex.io",
            "img-src 'self' data: blob: https:",
            "font-src 'self' data: https://cdn.trustindex.io",
            "connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://www.googletagmanager.com https://challenges.cloudflare.com https://*.trustindex.io",
            'frame-src https://www.google.com https://maps.google.com https://challenges.cloudflare.com https://*.trustindex.io',
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "object-src 'none'",
        ];

        return implode('; ', $directives);
    }
}
