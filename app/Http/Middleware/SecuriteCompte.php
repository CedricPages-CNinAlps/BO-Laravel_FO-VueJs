<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Refonte-BO (B7) : sur toutes les pages du BO, après « auth ».
 * - compte désactivé : déconnexion immédiate (même si la session était ouverte avant la désactivation) ;
 * - S10 : double authentification demandée une fois par session ; obligatoire pour le super admin et l'admin
 *   (config groupemo.deux_facteurs_obligatoire), qui sont d'abord envoyés vers son activation.
 */
class SecuriteCompte
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user->actif === false) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Ce compte est désactivé. Contactez un administrateur.']);
        }

        if ($request->session()->get('deux_facteurs_ok') !== $user->id) {
            if ($user->totp_active_le) {
                return redirect()->guest(route('deux-facteurs'));
            }
            if ($user->doitAvoirDeuxFacteurs() && config('groupemo.deux_facteurs_obligatoire')) {
                return redirect()->guest(route('deux-facteurs-activer'));
            }
        }

        return $next($request);
    }
}
