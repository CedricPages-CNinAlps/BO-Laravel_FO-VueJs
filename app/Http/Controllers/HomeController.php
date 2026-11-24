<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Sert la page unique du site Vue. P3 : le titre, la description et les balises og:* sont ceux de l'URL demandée
 * (article, produit, marque, page fixe), pour les aperçus de lien et les moteurs qui n'exécutent pas le JavaScript.
 */
class HomeController extends Controller
{
    // Mêmes titres que ceux posés par les composants Vue (document.title)
    private const PAGES = [
        '' => 'Accueil',
        'le-groupe' => 'Le Groupe MO',
        'actualites' => 'Notre actualité',
        'agences' => 'Nos agences',
        'contact-prenons-un-cafe' => 'Nous contacter',
        'ouverture-compte-professionnel' => 'Ouverture de compte professionnel',
        'conditions-generales-utilisation' => 'CGU',
        'conditions-generales-ventes-professionnels' => 'CGV aux Professionnels',
        'conditions-generales-ventes-consommateurs' => 'CGV aux Consommateurs',
        'nos-produits' => 'Catalogue',
        'nos-marques' => 'Nos marques',
        'nous-rejoindre' => 'Recrutement',
    ];

    public const DESCRIPTION = "Bienvenue sur le site du Groupe MO, retrouvez nos produits d'outillage et matériel pour les professionnels du BTP, nos agences CMO DMO sur la région Auvergne-Rhône-Alpes, notre actualité, notre histoire,  et comment nous contacter pour venir prendre un café !";

    public function __invoke(Request $request)
    {
        return view('home', ['meta' => $this->meta(trim($request->path(), '/'))]);
    }

    private function meta(string $path): array
    {
        [$section, $slug, $sub] = array_pad(explode('/', $path, 3), 3, null);

        // [titre, description (HTML accepté), image]
        [$title, $description, $image] = match (true) {
            $section === 'actualites' && $slug !== null => $this->item(Post::visible()->firstWhere('urlSEO', $slug),
                fn (Post $p) => [$p->name, $p->abstract ?: $p->content, $p->img]),
            $section === 'nos-produits' && $slug !== null, $section === 'nos-marques' && $sub !== null => $this->item(Product::visible()->firstWhere('urlProduct', $sub ?? $slug),
                fn (Product $p) => ["{$p->name} de la marque {$p->brand}", $p->description, $p->src]),
            $section === 'nos-marques' && $slug !== null => $this->item(Brand::visible()->firstWhere('urlBrand', $slug),
                fn (Brand $b) => ["Marque {$b->name}", $b->description, $b->src]),
            default => [self::PAGES[$path] ?? 'Accueil', null, null],
        };

        // balises de bloc → espace, sinon deux paragraphes se collent (« protectionOEKO-TEX »)
        $text = strip_tags(preg_replace('#<(/?(p|div|li|ul|ol|h[1-6]|tr|td|th|table)\b[^>]*|br\s*/?)>#i', ' ', (string) $description));
        $description = Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5))), 200);

        return [
            'title' => (config('app.name') === 'Preprod Groupe MO' ? 'Preprod ' : '') . 'Groupe MO - ' . $title,
            'description' => $description !== '' ? $description : self::DESCRIPTION,
            // Facebook, LinkedIn et les messageries n'affichent pas les SVG (logos des marques)
            'image' => $image && ! str_ends_with(strtolower($image), '.svg') ? url($image) : null,
            'url' => url($path),
        ];
    }

    // Élément absent ou hors ligne : métadonnées de l'accueil (le site Vue redirige lui-même)
    private function item(?object $model, callable $fields): array
    {
        return $model ? $fields($model) : ['Accueil', null, null];
    }
}
