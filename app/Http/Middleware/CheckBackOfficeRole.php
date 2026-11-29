<?php

namespace App\Http\Middleware;

use Closure;
use App\Support\Droits;
use Illuminate\Http\Request;

/**
 * C4 : vérifie le rôle de l'utilisateur pour chaque route du BO, d'après config('groupemo.permissions').
 */
class CheckBackOfficeRole
{
    private const FORM_SEGMENTS = ['add', 'edit', 'create', 'register'];
    private const SELF_SEGMENTS = ['edit-my-information', 'update-my-information'];

    public function handle(Request $request, Closure $next)
    {
        $segments = array_slice($request->segments(), 1); // sans « bo-groupe-mo »
        $module = $segments[0] ?? '';

        // Module inconnu = refus : une nouvelle route doit être ajoutée explicitement à la matrice.
        abort_unless(Droits::peut($request->user(), $module, $this->action($request, array_slice($segments, 1))), 403);

        return $next($request);
    }

    private function action(Request $request, array $rest): string
    {
        if (array_intersect($rest, self::SELF_SEGMENTS)) {
            return 'self';
        }
        if ($request->isMethod('DELETE')) {
            return 'delete';
        }
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return array_intersect($rest, self::FORM_SEGMENTS) ? 'write' : 'read';
        }

        return 'write';
    }
}
