<?php

namespace App\Support;

use App\Models\DesignSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Réglages de design du BO (config/design.php) → variables CSS du site, en surcharge de resources/css/tokens.css.
 * Les teintes dérivées (survol, fonds pâles) sont calculées ici : color-mix() n'existe pas sur iOS 14-16.1.
 */
class Design
{
    public const CACHE = 'design.css';

    /** @return array<string, array> tous les réglages, à plat, clé => définition */
    public static function definitions(): array
    {
        return array_merge(...array_values(config('design.groupes')));
    }

    /** Valeurs en vigueur : celles de la base si elles sont valides, sinon celles de la charte. */
    public static function valeurs(): array
    {
        $enregistrees = Schema::hasTable('design_settings') ? DesignSetting::pluck('valeur', 'cle')->all() : [];
        $valeurs = [];
        foreach (self::definitions() as $cle => $def) {
            $valeur = $enregistrees[$cle] ?? null;
            // Relu à chaque fois : une valeur modifiée à la main en base ne doit jamais atteindre le CSS.
            $valeurs[$cle] = $valeur !== null && self::valide($def, $valeur) ? self::normalise($def, $valeur) : $def['defaut'];
        }

        return $valeurs;
    }

    public static function valide(array $def, $valeur): bool
    {
        return match ($def['type']) {
            'couleur' => is_string($valeur) && preg_match('/^#[0-9a-fA-F]{6}$/', $valeur) === 1,
            'taille'  => filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => $def['min'], 'max_range' => $def['max']]]) !== false,
            'police'  => is_string($valeur) && array_key_exists($valeur, config('design.polices')),
            'graisse' => in_array((int) $valeur, [400, 500, 600, 700, 800], true),
            'oui_non' => in_array($valeur, [true, false, 0, 1, '0', '1'], true),
            default   => false,
        };
    }

    public static function normalise(array $def, $valeur)
    {
        return match ($def['type']) {
            'couleur' => strtolower($valeur),
            'taille', 'graisse' => (int) $valeur,
            'oui_non' => (bool) $valeur,
            default => $valeur,
        };
    }

    /** Bloc CSS à poser dans le <head> du site et du BO (mis en cache, vidé à chaque enregistrement). */
    public static function css(): string
    {
        return Cache::rememberForever(self::CACHE, fn () => self::construire(self::valeurs()));
    }

    public static function construire(array $v): string
    {
        $polices = config('design.polices');
        $vars = [
            '--police' => $polices[$v['police_texte']]['pile'],
            '--police-titres' => $polices[$v['police_titres']]['pile'],
            '--t-display' => self::fluide($v['taille_h1']),
            '--t-h1' => self::fluide($v['taille_h1']),
            '--t-h2' => self::fluide($v['taille_h2']),
            '--t-h3' => $v['taille_h3'] . 'px',
            '--t-lead' => $v['taille_sous_titre'] . 'px',
            '--t-corps' => $v['taille_texte'] . 'px',
            '--graisse-titres' => $v['graisse_titres'],
            '--casse-h2' => $v['h2_majuscules'] ? 'uppercase' : 'none',
            '--titre' => $v['couleur_titres'],
            '--texte' => $v['couleur_texte'],
            '--texte-2' => $v['couleur_texte_2'],
            '--vert' => $v['couleur_liens'],
            '--vert-rgb' => implode(', ', self::rvb($v['couleur_liens'])),
            '--vert-fonce' => self::melange($v['couleur_liens'], '#000000', .22),
            '--vert-pale' => self::melange($v['couleur_liens'], '#ffffff', .88),
            '--succes' => $v['couleur_liens'],
            '--encre' => $v['couleur_fond_sombre'],
            '--encre-2' => self::melange($v['couleur_fond_sombre'], '#ffffff', .08),
            '--encre-3' => self::melange($v['couleur_fond_sombre'], '#ffffff', .16),
            '--encre-rgb' => implode(', ', self::rvb($v['couleur_fond_sombre'])),
            '--fond' => $v['couleur_fond_alterne'],
            '--jaune' => $v['couleur_accent_1'],
            '--orange' => $v['couleur_accent_2'],
            '--orange-texte' => self::melange($v['couleur_accent_2'], '#000000', .2),
            '--orange-pale' => self::melange($v['couleur_accent_2'], '#ffffff', .88),
            '--bouton-fond' => $v['bouton_fond'],
            '--bouton-survol' => self::melange($v['bouton_fond'], '#000000', .22),
            '--bouton-texte' => $v['bouton_texte'],
            '--r-bouton' => $v['bouton_arrondi'] . 'px',
            '--casse-bouton' => $v['bouton_majuscules'] ? 'uppercase' : 'none',
        ];

        $css = '';
        if (in_array('fira', [$v['police_texte'], $v['police_titres']], true)) {
            $css .= self::fira();
        }
        // html:root l'emporte sur le :root de tokens.css quel que soit l'ordre de chargement (Vite en dev injecte après).
        $css .= 'html:root{';
        foreach ($vars as $nom => $valeur) {
            $css .= $nom . ':' . $valeur . ';';
        }

        return $css . '}';
    }

    /** Grand écran = la taille choisie ; mobile ≈ 55 %. */
    private static function fluide(int $px): string
    {
        return sprintf('clamp(%dpx, calc(%dpx + %svw), %dpx)', round($px * .55), round($px * .35), round($px / 30, 2), $px);
    }

    /** Fira Sans auto-hébergée (public/fonts/Fira) : jamais chargée chez Google (RGPD). Téléchargée seulement si utilisée. */
    private static function fira(): string
    {
        $css = '';
        foreach ([400, 500, 600, 700, 800] as $graisse) {
            foreach (['latin' => 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+2000-206F,U+2074,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD', 'latin-ext' => 'U+0100-024F,U+0259,U+1E00-1EFF,U+2020,U+20A0-20AB,U+20AD-20CF,U+2113,U+2C60-2C7F,U+A720-A7FF'] as $jeu => $plage) {
                $url = asset("fonts/Fira/fira-sans-$jeu-$graisse-normal.woff2");
                $css .= "@font-face{font-family:'Fira Sans';font-style:normal;font-weight:$graisse;font-display:swap;src:url('$url') format('woff2');unicode-range:$plage}";
            }
        }

        return $css;
    }

    /** Mélange de $couleur vers $vers, dans la proportion $part (0 = $couleur, 1 = $vers). */
    public static function melange(string $couleur, string $vers, float $part): string
    {
        $a = self::rvb($couleur);
        $b = self::rvb($vers);

        return '#' . implode('', array_map(fn ($x, $y) => sprintf('%02x', round($x + ($y - $x) * $part)), $a, $b));
    }

    private static function rvb(string $hex): array
    {
        return array_map('hexdec', str_split(substr($hex, 1), 2));
    }
}
