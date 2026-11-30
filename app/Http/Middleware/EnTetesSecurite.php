<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * S7 : en-têtes de sécurité sur toutes les réponses de Laravel (site public, BO, /data, fichiers servis par Laravel).
 * Les fichiers statiques servis directement par Apache gardent ceux de leurs .htaccess (images/import, videos).
 */
class EnTetesSecurite
{
    // F3 : CSP appliquée. Scripts : seuls ceux qui portent le nonce de la requête (balises des vues, @vite) et ceux
    // qu'ils chargent eux-mêmes ('strict-dynamic' : tarteaucitron → Matomo, Google…). Aucun script en ligne ni
    // attribut onclick ne s'exécute, même injecté dans un contenu. 'unsafe-inline' et https: ne servent qu'aux
    // navigateurs trop anciens pour les nonces ; les autres les ignorent.
    // Styles : 'unsafe-inline' gardé (attributs style="" du BO, Vuetify, TinyMCE) ; le risque d'un style injecté est faible.
    private static function csp(string $nonce): string
    {
        return "default-src 'self'; "
            . "script-src 'nonce-$nonce' 'strict-dynamic' 'unsafe-inline' https:; "
            . "style-src 'self' 'unsafe-inline' https:; "
            . "img-src 'self' data: blob: https:; "
            . "font-src 'self' data: https:; "
            . "connect-src 'self' https:; "
            . "frame-src 'self' https:; "
            . "media-src 'self' blob: https:; "
            . "worker-src 'self' blob:; "
            . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'";
    }

    public function handle(Request $request, Closure $next): Response
    {
        Vite::useCspNonce(); // nonce aléatoire de la requête, ajouté aussi aux balises de @vite
        $response = $next($request);

        $entetes = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
            'Content-Security-Policy' => self::csp(Vite::cspNonce()),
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
