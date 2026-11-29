<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Matrice des droits du BO (config('groupemo.permissions')) : utilisée par le middleware bo.role et par le menu.
 * Action : read, write, delete, self. Module inconnu ou action absente = refus.
 */
class Droits
{
    public static function peut(?User $user, string $module, string $action = 'read'): bool
    {
        $regles = config('groupemo.permissions.' . $module);
        if (! is_array($regles)) {
            return false;
        }
        $autorises = $regles[$action] ?? [];
        if ($autorises === '*') {
            return true;
        }
        $roles = array_map(fn ($cle) => config('groupemo.roles.' . $cle), $autorises);

        return $user !== null && in_array($user->role, $roles, true);
    }

    /** Menu latéral (config/bo.php) réduit à ce que l'utilisateur peut ouvrir ; groupes vides retirés. */
    public static function menu(?User $user): array
    {
        $menu = [];
        foreach (config('bo.menu') as $groupe => $entrees) {
            $visibles = array_values(array_filter($entrees, fn ($e) => Route::has($e['route']) && self::peut($user, $e['module'], $e['action'])));
            if ($visibles) {
                $menu[$groupe] = $visibles;
            }
        }

        return $menu;
    }
}
