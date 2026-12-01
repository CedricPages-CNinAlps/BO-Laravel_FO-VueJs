<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\HeaderOnglet;
use App\Models\Job;
use App\Models\Picture;
use App\Models\Post;
use App\Models\Product;
use App\Models\Video;
use App\Support\Redirections;

/**
 * N5 : sitemap au format attendu par Google. Une entrée = une page du site public ; ses images et vidéos y sont
 * rattachées (avant : chaque image et chaque vidéo était déclarée comme une page, avec l'adresse du fichier).
 * Seuls les éléments en ligne. Les pages du menu restent toutes listées : masquer un onglet ne supprime pas la page.
 */
class SitemapsController extends Controller
{
    // Dossier d'import → page du site qui affiche ses images
    private const IMAGE_PAGES = [
        'activities' => '/le-groupe', 'agencies' => '/agences', 'brands' => '/nos-marques', 'employees' => '/le-groupe',
        'networks' => '/agences', 'other' => '/', 'pillars' => '/le-groupe', 'post-articles' => '/actualites',
        'products' => '/nos-produits', 'teams' => '/le-groupe',
    ];

    private const PRIORITIES = [
        '/' => 1, '/le-groupe' => 1, '/agences' => 0.9, '/nos-produits' => 0.8,
        '/nos-marques' => 0.7, '/actualites' => 0.6, '/contact-prenons-un-cafe' => 0.5,
    ];

    public function index()
    {
        $pages = [];
        $page = function (string $path, $model) use (&$pages) {
            return $pages[$path] ??= ['lastmod' => $this->lastmod($model), 'priority' => self::PRIORITIES[$path] ?? null, 'images' => [], 'videos' => [], 'news' => null];
        };

        foreach (HeaderOnglet::all() as $header) {
            $page($header->route, $header);
        }

        $posts = Post::visible()->get();
        foreach ($posts as $post) {
            $page("/actualites/{$post->urlSEO}", $post);
            $pages["/actualites/{$post->urlSEO}"]['news'] = $post;
        }
        foreach (Brand::visible()->get() as $brand) {
            $page("/nos-marques/{$brand->urlBrand}", $brand);
        }
        foreach (Product::visible()->get() as $product) {
            $page("/nos-produits/{$product->urlProduct}", $product);
        }
        foreach (Job::visible()->enCours()->get() as $offre) {
            $page('/' . $offre->adresse, $offre); // R11
        }

        foreach (Picture::visible()->get() as $picture) {
            $folder = explode('/', (string) $picture->path)[3] ?? null; // /images/import/<dossier>/fichier
            if ($path = self::IMAGE_PAGES[$folder] ?? null) {
                $page($path, $picture);
                $pages[$path]['images'][$picture->path] = true; // un fichier partagé par deux lignes n'est listé qu'une fois
            }
        }

        // Une vidéo n'a pas de page à elle : elle est montrée dans un article, qu'on retrouve par son chemin
        foreach (Video::visible()->whereNotNull('pathimage')->get() as $video) {
            $post = $posts->first(fn ($p) => str_contains((string) $p->content, $video->path));
            if ($post) {
                $pages["/actualites/{$post->urlSEO}"]['videos'][] = $video;
            }
        }

        // Un sitemap ne liste que des adresses finales : Google ignore et signale celles qui redirigent (Site → Redirections)
        $pages = array_filter($pages, fn ($path) => Redirections::trouver($path) === null, ARRAY_FILTER_USE_KEY);

        return response()->view('contents.autoSiteMap.index', ['pages' => $pages])->header('Content-Type', 'text/xml');
    }

    private function lastmod($model): string
    {
        return ($model->updated_at ?? $model->created_at ?? now())->format('Y-m-d');
    }
}
