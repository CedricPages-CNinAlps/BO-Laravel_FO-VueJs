<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\PagePublique;
use App\Support\Seo;
use Illuminate\Http\Response;

/** Phase 4 : robots.txt (R1, R7) et llms.txt (R8), générés selon l'environnement et le contenu en base. */
class ReferencementController extends Controller
{
    // R7 : robots qui collectent pour entraîner des modèles ; les robots de recherche des IA restent autorisés.
    private const ROBOTS_ENTRAINEMENT = ['GPTBot', 'ClaudeBot', 'Google-Extended', 'CCBot', 'Applebot-Extended', 'meta-externalagent'];

    /** Remplace les fichiers robots*.txt copiés à la main : chemins relatifs, sitemap sur le bon domaine. */
    public function robots(): Response
    {
        // préprod et local : tout est fermé (avant : « Disallow: * », règle invalide)
        if (config('groupemo.site_prive')) {
            return $this->texte("User-agent: *\nDisallow: /\n");
        }

        $lignes = ['User-agent: *', 'Disallow: /bo-groupe-mo/', 'Disallow: /data/', 'Disallow: /login', 'Disallow: /store_file', 'Disallow: /submit', ''];
        if (config('groupemo.robots_ia_entrainement_bloques')) {
            foreach (self::ROBOTS_ENTRAINEMENT as $robot) {
                array_push($lignes, "User-agent: $robot", 'Disallow: /', '');
            }
        }
        $lignes[] = 'Sitemap: ' . url('sitemap.xml');

        return $this->texte(implode("\n", $lignes) . "\n");
    }

    /** Présentation du site pour les assistants IA (convention llms.txt), tirée de la base pour rester à jour. */
    public function llms(): Response
    {
        $pages = Seo::pages();
        $md = ["# Groupe MO", '', '> ' . Seo::descriptionParDefaut(), '', '## Pages principales', ''];
        foreach (['le-groupe', 'agences', 'nos-produits', 'nos-marques', 'actualites', 'nous-rejoindre', 'contact-prenons-un-cafe', 'ouverture-compte-professionnel'] as $chemin) {
            $md[] = '- [' . config("seo.pages.$chemin.libelle") . '](' . url($chemin) . '): ' . $pages[$chemin]['description'];
        }

        $md = [...$md, '', '## Agences', ''];
        foreach (PagePublique::agences() as $a) {
            $md[] = "- **{$a->name}** ({$a->localisation}) : {$a->address}, " . str_pad((string) $a->postal_code, 5, '0', STR_PAD_LEFT)
                . " {$a->city}. Tél. {$a->phone}. Lundi au jeudi {$a->hours_week} ; vendredi {$a->hours_end_week} ; samedi {$a->hours_weekend} ; dimanche fermé.";
        }

        $md = [...$md, '', '## Dernières actualités', ''];
        foreach (Post::visible()->latest()->take(10)->get(['name', 'urlSEO']) as $p) {
            $md[] = "- [{$p->name}](" . url('actualites/' . $p->urlSEO) . ')';
        }

        $md = [...$md, '', '## Informations légales', ''];
        foreach (['conditions-generales-utilisation', 'conditions-generales-ventes-professionnels', 'conditions-generales-ventes-consommateurs'] as $chemin) {
            $md[] = '- [' . config("seo.pages.$chemin.titre") . '](' . url($chemin) . ')';
        }

        return $this->texte(implode("\n", $md) . "\n");
    }

    private function texte(string $contenu): Response
    {
        return response($contenu, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
