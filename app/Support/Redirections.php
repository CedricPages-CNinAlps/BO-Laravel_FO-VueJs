<?php

namespace App\Support;

use App\Models\Redirection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Redirections du BO, avec la règle de « RedirectPermanent » d'Apache qu'elles remplacent : la source vaut pour
 * l'adresse exacte et pour tout ce qui est dessous (/nos-produits/x → cible + /x). La source la plus longue l'emporte.
 */
class Redirections
{
    public const CACHE = 'redirections';

    /** Ajoute une redirection si l'adresse n'en a pas déjà une (suppression d'un article, d'une marque, d'un produit). */
    public static function ajouter(string $source, string $cible): void
    {
        // « /actualites/ » (élément sans adresse) redirigerait, par préfixe, tous les articles : refusé
        if (! str_ends_with($source, '/') && $source !== $cible && ! str_starts_with($cible, rtrim($source, '/') . '/')) {
            Redirection::firstOrCreate(['source' => $source], ['cible' => $cible]);
            Cache::forget(self::CACHE);
        }
    }

    /** @return array{0: int, 1: string}|null [id, adresse de destination] */
    public static function trouver(string $chemin): ?array
    {
        foreach (self::regles() as [$id, $source, $cible]) {
            if ($chemin === $source) {
                return [$id, $cible];
            }
            if (str_starts_with($chemin, rtrim($source, '/') . '/')) {
                return [$id, rtrim($cible, '/') . substr($chemin, strlen(rtrim($source, '/')))];
            }
        }

        return null;
    }

    /** @return array<int, array{0: int, 1: string, 2: string}> triées de la plus longue source à la plus courte */
    private static function regles(): array
    {
        return Cache::rememberForever(self::CACHE, function () {
            if (! Schema::hasTable('redirections')) {
                return [];
            }

            return Redirection::all(['id', 'source', 'cible'])
                ->sortByDesc(fn ($r) => strlen($r->source))
                ->map(fn ($r) => [$r->id, $r->source, $r->cible])
                ->values()->all();
        });
    }
}
