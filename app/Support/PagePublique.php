<?php

namespace App\Support;

use App\Models\Agence;
use App\Models\Brand;
use App\Models\Job;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Phase 4 (R2, R6, R11) : la page publique que désigne une adresse, telle que le site Vue l'affichera.
 * null = adresse inconnue (vrai 404). Sert aux méta, aux données structurées et au texte lisible sans JavaScript.
 */
class PagePublique
{
    // Pages qui existent côté Vue sans entrée SEO (lien vers la boutique externe)
    private const AUTRES = ['shop'];

    private const JOURS = [
        'hours_week' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'],
        'hours_end_week' => ['Friday'],
        'hours_weekend' => ['Saturday'],
    ];

    /**
     * @param  string  $type  fixe | article | produit | marque | offre
     * @param  array<int, array{0: string, 1: string}>  $ariane  [libellé, chemin] des pages parentes, accueil compris
     */
    private function __construct(
        public readonly string $chemin,
        public readonly string $type,
        public readonly ?Model $element,
        public readonly string $titre,
        public readonly ?string $description, // HTML accepté
        public readonly ?string $image,
        public readonly string $canonique,
        public readonly array $ariane,
    ) {
    }

    public static function trouver(string $chemin): ?self
    {
        $chemin = trim($chemin, '/');
        [$section, $slug, $sous] = array_pad(explode('/', $chemin, 3), 3, null);
        $libelle = fn (string $s) => [config("seo.pages.$s.libelle", $s), $s];
        $accueil = ['Accueil', ''];

        if ($section === 'actualites' && $slug !== null && $sous === null) {
            $post = Post::visible()->firstWhere('urlSEO', $slug);

            return $post ? new self($chemin, 'article', $post, $post->name, $post->abstract ?: $post->content, $post->img,
                $chemin, [$accueil, $libelle('actualites')]) : null;
        }

        // R11 : une page par offre d'emploi (la fenêtre de l'offre, ouverte sur /nous-rejoindre)
        if ($section === 'nous-rejoindre' && $slug !== null && $sous === null) {
            $offre = Job::visible()->enCours()->get()->firstWhere('adresse', $chemin); // quelques offres : filtrées ici plutôt qu'en SQL

            return $offre ? new self($chemin, 'offre', $offre, $offre->title, $offre->abstract, null, $offre->adresse,
                [$accueil, $libelle('nous-rejoindre')]) : null;
        }

        if (($section === 'nos-produits' && $slug !== null && $sous === null) || ($section === 'nos-marques' && $sous !== null)) {
            $produit = Product::visible()->firstWhere('urlProduct', $sous ?? $slug);
            if (! $produit || str_contains((string) $sous, '/')) {
                return null;
            }
            $ariane = $sous === null ? [$accueil, $libelle('nos-produits')]
                : [$accueil, $libelle('nos-marques'), ['Marque ' . $produit->brand, "nos-marques/$slug"]];

            // une fiche vue depuis sa marque est la même page : l'adresse de référence est celle du catalogue
            return new self($chemin, 'produit', $produit, self::titreProduit($produit->name, (string) $produit->brand), $produit->description,
                $produit->src, 'nos-produits/' . $produit->urlProduct, $ariane);
        }

        if ($section === 'nos-marques' && $slug !== null) {
            $marque = Brand::visible()->firstWhere('urlBrand', $slug);

            return $marque ? new self($chemin, 'marque', $marque, 'Marque ' . $marque->name, $marque->description, $marque->src,
                $chemin, [$accueil, $libelle('nos-marques')]) : null;
        }

        $pages = Seo::pages();
        if (isset($pages[$chemin]) || in_array($chemin, self::AUTRES, true)) {
            return new self($chemin, 'fixe', null, $pages[$chemin]['titre'] ?? $pages['']['titre'], null, null, $chemin,
                $chemin === '' ? [] : [$accueil]);
        }

        return null;
    }

    /**
     * R3 : titre d'une fiche produit. La marque est gardée tant que le titre tient dans ce que Google affiche.
     * Même règle côté Vue : resources/js/seo.js (titreProduit).
     */
    public static function titreProduit(string $nom, string $marque): string
    {
        if ($marque === '' || mb_stripos($nom, $marque) !== false) {
            return $nom;
        }
        foreach (["$nom de la marque $marque", "$nom - $marque"] as $titre) {
            if (mb_strlen('Groupe MO - ' . $titre) <= ControleSeo::TITRE_MAX) {
                return $titre;
            }
        }

        return $nom;
    }

    /** Description en texte brut, 200 caractères ; à défaut, celle de la page fixe ou de l'accueil. */
    public function resume(): string
    {
        $texte = Str::limit(implode(' ', self::paragraphes($this->description)), 200);

        return $texte !== '' ? $texte : (Seo::pages()[$this->chemin]['description'] ?? Seo::descriptionParDefaut());
    }

    /** HTML saisi dans le BO → paragraphes de texte brut (rien n'est rendu tel quel : pas de risque XSS). */
    public static function paragraphes(?string $html): array
    {
        $texte = preg_replace('#<(/?(p|div|li|ul|ol|h[1-6]|tr|table|section|article|blockquote)\b[^>]*|br\s*/?)>#i', "\n", (string) $html);
        $texte = html_entity_decode(strip_tags($texte), ENT_QUOTES | ENT_HTML5);

        return array_values(array_filter(array_map(fn ($l) => trim(preg_replace('/\s+/u', ' ', $l)), explode("\n", $texte)), fn ($l) => $l !== ''));
    }

    /** Agences physiques (le MO Shop n'a pas d'adresse). */
    public static function agences(): Collection
    {
        return Agence::where('address', '!=', '')->orderBy('id')->get();
    }

    /** Horaires saisis (« 07:00–12:00, 13:30–18:30 ») → [[jours, ouverture, fermeture]…] ; plage illisible ignorée. */
    public static function horaires(Agence $agence): array
    {
        $plages = [];
        foreach (self::JOURS as $champ => $jours) {
            foreach (explode(',', (string) $agence->$champ) as $plage) {
                if (preg_match('/^\s*(\d{1,2})[:h](\d{2})?\s*[–—-]\s*(\d{1,2})[:h](\d{2})?\s*$/u', $plage, $m)) {
                    $plages[] = [$jours, sprintf('%02d:%02d', $m[1], $m[2] ?: 0), sprintf('%02d:%02d', $m[3], $m[4] ?? 0)];
                }
            }
        }

        return $plages;
    }
}
