<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $embedPreviewEnabled = filter_var(env('CEP_AI_STUDIO_EMBED_PREVIEW', false), FILTER_VALIDATE_BOOLEAN);

        if (! $embedPreviewEnabled) {
            $response->headers->set('X-Frame-Options', 'DENY');
            $frameAncestors = "'none'";
        } else {
            $frameAncestors = env('CEP_AI_STUDIO_EMBED_ORIGINS', 'https://aistudio.google.com https://ai.google.dev https://aistudio.google');
        }

        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('Content-Security-Policy', "default-src 'self'; base-uri 'none'; frame-ancestors {$frameAncestors}; form-action 'self'; object-src 'none'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'; connect-src 'self'");

        return $response;
    }
}
