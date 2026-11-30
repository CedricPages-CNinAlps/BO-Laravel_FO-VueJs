<?php

namespace App\Http\Controllers;

use App\Support\DonneesStructurees;
use App\Support\PagePublique;
use Illuminate\Http\Request;

/**
 * Sert la page unique du site Vue. P3 : le titre, la description et les balises og:* sont ceux de l'URL demandée
 * (article, produit, marque, page fixe), pour les aperçus de lien et les moteurs qui n'exécutent pas le JavaScript.
 * Phase 4 : adresse inconnue = vrai 404 (R2) ; données structurées (R11, R12) ; texte de la page dans le HTML (R6).
 */
class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $page = PagePublique::trouver($request->path());
        if (! $page) {
            // le site Vue affiche toujours l'accueil ; le statut et noindex disent aux moteurs que l'adresse n'existe pas
            return response()->view('home', ['meta' => ['noindex' => true] + $this->meta(PagePublique::trouver('')), 'page' => null], 404);
        }

        return view('home', ['meta' => $this->meta($page), 'page' => $page, 'donnees' => DonneesStructurees::pour($page)]);
    }

    private function meta(PagePublique $page): array
    {
        $image = $page->image ?: 'assets/logos/Groupe_MO.png'; // image de partage par défaut (R4)

        return [
            'title' => (config('app.name') === 'Preprod Groupe MO' ? 'Preprod ' : '') . 'Groupe MO - ' . $page->titre,
            'description' => $page->resume(),
            // Facebook, LinkedIn et les messageries n'affichent pas les SVG (logos des marques)
            'image' => str_ends_with(strtolower($image), '.svg') ? url('assets/logos/Groupe_MO.png') : url($image),
            'url' => url($page->canonique),
            'type' => $page->type === 'article' ? 'article' : 'website',
            'publie' => $page->element instanceof \App\Models\Post ? $page->element->created_at?->toIso8601String() : null,
            'noindex' => config('groupemo.site_prive'),
        ];
    }
}
