<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request and attach essential security headers.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Protection contre le détournement de clics (Clickjacking)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Empêche le navigateur de deviner le type MIME d'un fichier (MIME-Sniffing)
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Active le filtre XSS intégré des navigateurs
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Politique de référencement stricte pour protéger les URLs sensibles
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Désactive les fonctionnalités matérielles non requises
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        return $response;
    }
}
