<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Agrega cabeceras de seguridad a todas las respuestas web.
 * No se agrega una CSP: si se agrega, tiene que permitir los tiles de
 * OpenStreetMap y el servidor de Vite, o se rompe el mapa.
 */
class CabecerasSeguridad
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // PAI-98: si la visita llegó por HTTPS, el navegador recuerda por un año
        // que este sitio se abre solo con HTTPS (HSTS). Por HTTP no se manda.
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        // No se informa la versión de PHP del servidor.
        header_remove('X-Powered-By');

        return $response;
    }
}
