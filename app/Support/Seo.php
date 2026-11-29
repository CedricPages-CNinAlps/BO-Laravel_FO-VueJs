<?php

namespace App\Support;

use App\Models\SeoPage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/** Titre et description Google des pages fixes (config/seo.php), modifiables dans le BO. */
class Seo
{
    public const CACHE = 'seo.pages';

    /** @return array<string, array{titre: string, description: string}> chemin => valeurs en vigueur */
    public static function pages(): array
    {
        return Cache::rememberForever(self::CACHE, function () {
            $pages = array_map(fn ($p) => ['titre' => $p['titre'], 'description' => $p['description']], config('seo.pages'));
            $saisies = Schema::hasTable('seo_pages') ? SeoPage::all(['chemin', 'titre', 'description']) : [];
            foreach ($saisies as $s) {
                if (isset($pages[$s->chemin])) {
                    $pages[$s->chemin] = ['titre' => $s->titre ?: $pages[$s->chemin]['titre'], 'description' => $s->description ?: $pages[$s->chemin]['description']];
                }
            }

            return $pages;
        });
    }

    public static function descriptionParDefaut(): string
    {
        return self::pages()['']['description'];
    }
}
