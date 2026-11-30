<?php

namespace App\Support;

use App\Models\Brand;
use App\Models\Post;
use App\Models\Product;

/**
 * R3 : défauts de référencement des pages en ligne, listés dans le BO (Référencement → Contrôle SEO) et comptés
 * sur le tableau de bord. Repères Google : titre affiché ≈ 60 caractères, description ≈ 70 à 160.
 */
class ControleSeo
{
    public const TITRE_MAX = 60;
    public const DESCRIPTION_MIN = 70;
    public const DESCRIPTION_MAX = 160;

    /** @return array<int, array{page: string, url: string, edition: ?string, defaut: string}> */
    public static function defauts(): array
    {
        $pages = [];
        foreach (Seo::pages() as $chemin => $p) {
            $pages[] = ['page' => config("seo.pages.$chemin.libelle"), 'url' => $chemin, 'edition' => route('seo-edit'),
                'titre' => $p['titre'], 'description' => $p['description'], 'image' => 'fixe', 'alt' => 'fixe'];
        }
        foreach (Post::visible()->get(['id', 'name', 'urlSEO', 'abstract', 'content', 'img', 'alt']) as $a) {
            $pages[] = ['page' => 'Actualité « ' . $a->name . ' »', 'url' => 'actualites/' . $a->urlSEO, 'edition' => route('edit-post', $a->id),
                'titre' => $a->name, 'description' => $a->abstract ?: $a->content, 'image' => $a->img, 'alt' => $a->alt];
        }
        foreach (Product::visible()->get(['id', 'name', 'brand', 'urlProduct', 'description', 'src', 'alt']) as $p) {
            $pages[] = ['page' => 'Produit « ' . $p->name . ' »', 'url' => 'nos-produits/' . $p->urlProduct, 'edition' => route('edit-product', $p->id),
                'titre' => PagePublique::titreProduit($p->name, (string) $p->brand), 'description' => $p->description, 'image' => $p->src, 'alt' => $p->alt];
        }
        foreach (Brand::visible()->get(['id', 'name', 'urlBrand', 'description', 'src', 'alt']) as $b) {
            $pages[] = ['page' => 'Marque « ' . $b->name . ' »', 'url' => 'nos-marques/' . $b->urlBrand, 'edition' => route('edit-brand', $b->id),
                'titre' => 'Marque ' . $b->name, 'description' => $b->description, 'image' => $b->src, 'alt' => $b->alt];
        }

        $titres = array_count_values(array_map(fn ($p) => mb_strtolower($p['titre']), $pages));
        $defauts = [];
        foreach ($pages as $p) {
            $description = implode(' ', PagePublique::paragraphes($p['description']));
            $longueurTitre = mb_strlen('Groupe MO - ' . $p['titre']);
            $longueur = mb_strlen($description);
            $constats = array_filter([
                $longueurTitre > self::TITRE_MAX ? "titre trop long ($longueurTitre caractères avec « Groupe MO - »), Google le coupera" : null,
                $titres[mb_strtolower($p['titre'])] > 1 ? 'même titre qu\'une autre page' : null,
                $longueur === 0 ? 'aucune description : Google en inventera une' : null,
                $longueur > 0 && $longueur < self::DESCRIPTION_MIN ? "description courte ($longueur caractères)" : null,
                // les fiches gardent tout leur texte sur la page ; seules les pages fixes ont une description dédiée
                $p['image'] === 'fixe' && $longueur > self::DESCRIPTION_MAX ? "description longue ($longueur caractères), Google la coupera" : null,
                blank($p['image']) ? 'aucune image : pas d\'aperçu dans les partages' : null,
                $p['image'] !== 'fixe' && $p['image'] && trim((string) $p['alt']) === '' ? 'image sans texte alternatif' : null,
            ]);
            foreach ($constats as $constat) {
                $defauts[] = ['page' => $p['page'], 'url' => $p['url'], 'edition' => $p['edition'], 'defaut' => $constat];
            }
        }

        return $defauts;
    }
}
