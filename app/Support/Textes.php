<?php

namespace App\Support;

use App\Models\Texte;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/** Textes des pages (config/textes.php) : valeur saisie dans le BO, sinon texte d'origine. */
class Textes
{
    public const CACHE = 'textes.site';

    /** @return array<string, array> cle => définition, à plat */
    public static function definitions(): array
    {
        $tout = [];
        foreach (config('textes') as $blocs) {
            foreach ($blocs as $champs) {
                $tout += $champs;
            }
        }

        return $tout;
    }

    /** @return array<string, string> cle => texte affiché sur le site ({duree} remplacé) */
    public static function tous(): array
    {
        return Cache::rememberForever(self::CACHE, fn () => array_map(
            // la durée de conservation vient des réglages (Formulaires et destinataires) ; le cache est vidé à leur enregistrement
            fn ($t) => str_replace('{duree}', (string) config('groupemo.conservation_mois'), $t),
            self::bruts()
        ));
    }

    /** @return array<string, string> cle => texte tel que saisi (écran du BO) */
    public static function bruts(): array
    {
        $textes = array_map(fn ($def) => $def['defaut'], self::definitions());
        $saisis = Schema::hasTable('textes') ? Texte::pluck('valeur', 'cle')->all() : [];
        foreach ($saisis as $cle => $valeur) {
            // seules les clés connues : une ligne orpheline en base n'atteint jamais le site
            if (isset($textes[$cle]) && $valeur !== '') {
                $textes[$cle] = $valeur;
            }
        }

        return $textes;
    }
}
