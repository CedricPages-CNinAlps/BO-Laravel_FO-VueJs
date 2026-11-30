<?php

namespace App\Support;

use App\Models\Agence;
use App\Models\Brand;
use App\Models\FooterNetwork;
use App\Models\Post;
use App\Models\Product;

/**
 * R11, R12 : données structurées schema.org en JSON-LD, écrites par Laravel dans la page servie (home.blade.php),
 * donc lues par tous les robots, même sans JavaScript. Remplacent les microdonnées des composants Vue (R10).
 * Pas de JobPosting : Google l'exige sur une page par offre, et les offres sont toutes sur /nous-rejoindre.
 */
class DonneesStructurees
{
    public static function pour(PagePublique $page): array
    {
        $organisation = url('/') . '#organisation';
        $graphe = [
            [
                '@type' => 'Organization',
                '@id' => $organisation,
                'name' => 'Groupe MO',
                'url' => url('/'),
                'logo' => url('assets/logos/Groupe_MO.png'),
                'description' => Seo::descriptionParDefaut(),
                'sameAs' => FooterNetwork::pluck('urlNetwork')->filter(fn ($u) => str_starts_with((string) $u, 'http'))->unique()->values()->all(),
            ],
            ['@type' => 'WebSite', '@id' => url('/') . '#site', 'name' => 'Groupe MO', 'url' => url('/'), 'inLanguage' => 'fr-FR', 'publisher' => ['@id' => $organisation]],
        ];

        // R12 : fiches des agences sur les pages qui les présentent
        if ($page->type === 'fixe' && in_array($page->chemin, ['', 'le-groupe', 'agences', 'contact-prenons-un-cafe'], true)) {
            foreach (PagePublique::agences() as $agence) {
                $graphe[] = self::agence($agence, $organisation);
            }
        }

        $element = $page->element;
        $image = $page->image ? url($page->image) : null;
        $graphe[] = match (true) {
            $element instanceof Post => array_filter([
                '@type' => 'Article', 'headline' => $element->name, 'description' => $page->resume(), 'image' => $image,
                'datePublished' => $element->created_at?->toIso8601String(), 'dateModified' => $element->updated_at?->toIso8601String(),
                'author' => ['@id' => $organisation], 'publisher' => ['@id' => $organisation], 'mainEntityOfPage' => url($page->canonique),
            ]),
            // Sans prix en base : pas d'offre (une offre sans prix est une erreur pour Google)
            $element instanceof Product => array_filter([
                '@type' => 'Product', 'name' => $element->name, 'brand' => ['@type' => 'Brand', 'name' => $element->brand],
                'description' => $page->resume(), 'image' => $image, 'category' => $element->category ?: null, 'url' => url($page->canonique),
            ]),
            $element instanceof Brand => array_filter(['@type' => 'Brand', 'name' => $element->name, 'description' => $page->resume(), 'logo' => $image, 'url' => url($page->canonique)]),
            default => ['@type' => 'WebPage', 'name' => $page->titre, 'url' => url($page->canonique), 'isPartOf' => ['@id' => url('/') . '#site']],
        };

        if ($page->ariane) {
            $etapes = [...$page->ariane, [$page->titre, $page->canonique]];
            $graphe[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($etape, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $etape[0], 'item' => url($etape[1]),
            ], $etapes, array_keys($etapes))];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graphe];
    }

    private static function agence(Agence $agence, string $organisation): array
    {
        return array_filter([
            '@type' => 'HardwareStore',
            '@id' => url('agences') . '#agence-' . $agence->id,
            'name' => $agence->name,
            'description' => trim("Agence du Groupe MO à {$agence->city}"),
            'parentOrganization' => ['@id' => $organisation],
            'url' => url('agences'),
            'image' => $agence->logo ? url($agence->logo) : null,
            'telephone' => $agence->phone ?: null,
            'email' => $agence->mail ?: null,
            'address' => [
                '@type' => 'PostalAddress', 'streetAddress' => $agence->address, 'postalCode' => str_pad((string) $agence->postal_code, 5, '0', STR_PAD_LEFT),
                'addressLocality' => $agence->city, 'addressCountry' => 'FR',
            ],
            'geo' => $agence->latitude ? ['@type' => 'GeoCoordinates', 'latitude' => round($agence->latitude, 6), 'longitude' => round($agence->longitude, 6)] : null,
            'openingHoursSpecification' => array_map(fn ($p) => [
                '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $p[0], 'opens' => $p[1], 'closes' => $p[2],
            ], PagePublique::horaires($agence)) ?: null,
        ]);
    }
}
