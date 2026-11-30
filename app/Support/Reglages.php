<?php

namespace App\Support;

use App\Models\Reglage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** Réglages du BO (config/reglages.php) appliqués par-dessus la configuration, à chaque requête (depuis le cache). */
class Reglages
{
    public const CACHE = 'reglages';

    /** @return array<string, array> cle => définition, pour une page (destinataires, generaux) ou toutes */
    public static function definitions(?string $page = null): array
    {
        $tout = [];
        foreach ($page ? [config("reglages.$page")] : config('reglages') as $blocs) {
            foreach ($blocs as $champs) {
                $tout += $champs;
            }
        }

        return $tout;
    }

    /** @return array<string, string> valeurs saisies dans le BO (sans celles du .env) */
    public static function saisis(): array
    {
        return Cache::rememberForever(self::CACHE, fn () => Schema::hasTable('reglages') ? Reglage::pluck('valeur', 'cle')->all() : []);
    }

    public static function appliquer(): void
    {
        try {
            $valeurs = self::saisis();
        } catch (Throwable) {
            return; // base injoignable (installation, commandes artisan) : la configuration du .env reste en place
        }
        $connues = self::definitions();
        foreach ($valeurs as $cle => $valeur) {
            if (isset($connues[$cle]) && self::valide($connues[$cle], $valeur)) {
                config([$cle => match ($connues[$cle]['type']) { 'nombre' => (int) $valeur, 'oui_non' => $valeur === '1', default => $valeur }]);
            }
        }
    }

    public static function valide(array $def, $valeur): bool
    {
        return match ($def['type']) {
            'email' => filter_var($valeur, FILTER_VALIDATE_EMAIL) !== false,
            'nombre' => filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => $def['min'], 'max_range' => $def['max']]]) !== false,
            'id' => is_string($valeur) && preg_match('/^[A-Za-z0-9-]{1,40}$/', $valeur) === 1,
            'oui_non' => in_array($valeur, ['0', '1'], true),
            default => false,
        };
    }

    /** Règles de validation Laravel d'un réglage (champ vide accepté : rend la main au .env). */
    public static function regles(array $def): array
    {
        return match ($def['type']) {
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'nombre' => ['nullable', 'integer', 'min:' . $def['min'], 'max:' . $def['max']],
            'id' => ['nullable', 'regex:/^[A-Za-z0-9-]{1,40}$/'],
            'oui_non' => ['nullable', 'in:0,1'],
            default => ['nullable', 'string', 'max:255'],
        };
    }
}
