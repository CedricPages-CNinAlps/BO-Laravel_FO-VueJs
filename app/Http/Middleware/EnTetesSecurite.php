<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * S7 : en-têtes de sécurité sur toutes les réponses de Laravel (site public, BO, /data, fichiers servis par Laravel).
 * Les fichiers statiques servis directement par Apache gardent ceux de leurs .htaccess (images/import, videos).
 */
class EnTetesSecurite
{
    // Report-Only : rien n'est bloqué, les écarts s'affichent dans la console du navigateur. À durcir puis passer en
    // Content-Security-Policy une fois la console propre sur toutes les pages (TinyMCE, Matomo, tarteaucitron, Looker Studio).
    private const CSP = "default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; "
        . "style-src 'self' 'unsafe-inline' https:; "
        . "img-src 'self' data: blob: https:; "
        . "font-src 'self' data: https:; "
        . "connect-src 'self' https:; "
        . "frame-src 'self' https:; "
        . "media-src 'self' blob: https:; "
        . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $entetes = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
            'Content-Security-Policy-Report-Only' => self::CSP,
        ];
        // HSTS seulement en HTTPS (prod, préprod) : en local (http), le navigateur l'ignorerait de toute façon.
        if ($request->isSecure()) {
            $entetes['Strict-Transport-Security'] = 'max-age=31536000';
        }

        foreach ($entetes as $nom => $valeur) {
            if (! $response->headers->has($nom)) { // une réponse qui pose déjà le sien le garde (ex. SVG servis avec leur CSP)
                $response->headers->set($nom, $valeur);
            }
        }

        return $response;
    }
}
