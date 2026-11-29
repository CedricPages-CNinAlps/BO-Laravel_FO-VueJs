<?php

namespace App\Http\Middleware;

use App\Models\Redirection;
use App\Support\Redirections;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Refonte-BO (B5) : redirige les anciennes adresses saisies dans le BO (Site > Redirections), en 301. */
class Rediriger
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }
        $chemin = rawurldecode($request->getPathInfo());
        // jamais sur le BO, la connexion ni les données du site : une mauvaise règle ne doit pas fermer l'accès au BO
        if (preg_match('#^/(bo-groupe-mo|login|logout|data|forgot-password|reset-password)(/|$)#', $chemin)) {
            return $next($request);
        }
        if ($trouve = Redirections::trouver($chemin)) {
            Redirection::whereKey($trouve[0])->update(['utilisations' => DB::raw('utilisations + 1'), 'derniere_utilisation' => now()]);
            $cible = $trouve[1];
            if ($request->getQueryString() && ! str_contains($cible, '?')) {
                $cible .= '?' . $request->getQueryString();
            }

            return redirect()->away(str_starts_with($cible, '/') ? $request->getSchemeAndHttpHost() . $cible : $cible, 301);
        }

        return $next($request);
    }
}
