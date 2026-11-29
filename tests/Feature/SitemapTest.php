<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Picture;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Models\Video;
use App\Support\Visibility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// N5 : une <url> par page publique, images et vidéos rattachées à leur page, rien de hors ligne ni du BO.
class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_au_format_et_sans_contenu_hors_ligne()
    {
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin'])); // site privé hors production
        config(['app.url' => 'https://site.test']);

        $on = ['visibility' => Visibility::ON];
        $off = ['visibility' => Visibility::OFF];
        Post::forceCreate($on + ['name' => 'Article', 'urlSEO' => 'article', 'abstract' => 'a', 'content' => '<video src="/videos/film.mp4"></video>', 'img' => '', 'alt' => '']);
        Post::forceCreate($off + ['name' => 'Brouillon', 'urlSEO' => 'brouillon', 'abstract' => 'a', 'content' => 'x', 'img' => '', 'alt' => '']);
        Brand::forceCreate($on + ['name' => 'Bosch', 'urlBrand' => 'bosch', 'description' => 'd', 'src' => '', 'alt' => 'a']);
        Brand::forceCreate($off + ['name' => 'Cachee', 'urlBrand' => 'cachee', 'description' => 'd', 'src' => '', 'alt' => 'a']);
        Picture::forceCreate($on + ['name' => 'p', 'image' => 'p.png', 'path' => '/images/import/agencies/p.png']);
        Picture::forceCreate($on + ['name' => 'p bis', 'image' => 'p.png', 'path' => '/images/import/agencies/p.png']); // même fichier
        Picture::forceCreate($off + ['name' => 'q', 'image' => 'q.png', 'path' => '/images/import/agencies/q.png']);
        Picture::forceCreate($on + ['name' => 'r', 'image' => 'r.png', 'path' => '/images/import/products/r.png']);
        Product::forceCreate($on + ['name' => 'Gemme', 'brand' => 'Bosch', 'urlProduct' => 'gemme', 'description' => 'd', 'src' => '', 'alt' => 'a']);
        \App\Models\Redirection::forceCreate(['source' => '/nos-produits/gemme', 'cible' => 'https://shop.groupe-mo.fr/gemme']);
        Product::forceCreate($on + ['name' => 'Gants', 'brand' => 'Bosch', 'urlProduct' => 'gants', 'description' => 'd', 'src' => '', 'alt' => 'a']);
        \App\Models\HeaderOnglet::forceCreate(['onglet' => 'Nos produits', 'route' => '/nos-produits', 'icon' => '']);
        \App\Models\HeaderOnglet::forceCreate(['onglet' => 'Agences', 'route' => '/agences', 'icon' => '']);
        Video::forceCreate($on + ['name' => 'Film', 'detail' => 'd', 'video' => 'film.mp4', 'path' => '/videos/film.mp4', 'pathimage' => '/videos/film.png']);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'text/xml; charset=utf-8');
        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'XML valide');

        $urls = [];
        foreach ($xml->url as $url) {
            $urls[(string) $url->loc] = [
                'images' => array_map(fn ($i) => (string) $i->loc, iterator_to_array($url->children('image', true)->image, false)),
                'videos' => array_map(fn ($v) => (string) $v->content_loc, iterator_to_array($url->children('video', true)->video, false)),
            ];
        }

        $this->assertArrayHasKey('https://site.test/actualites/article', $urls);
        $this->assertArrayHasKey('https://site.test/nos-marques/bosch', $urls);
        $this->assertSame(['https://site.test/images/import/agencies/p.png'], $urls['https://site.test/agences']['images']);
        $this->assertSame(['https://site.test/videos/film.mp4'], $urls['https://site.test/actualites/article']['videos']);

        $xmlText = $response->getContent();
        $this->assertSame(['https://site.test/images/import/products/r.png'], $urls['https://site.test/nos-produits']['images']);
        $this->assertArrayHasKey('https://site.test/nos-produits/gants', $urls);
        // une adresse qui redirige (Site → Redirections) n'est pas listée
        foreach (['brouillon', 'cachee', 'q.png', 'bo-groupe-mo', 'gemme'] as $absent) {
            $this->assertStringNotContainsString($absent, $xmlText);
        }
        foreach (array_keys($urls) as $loc) {
            $this->assertDoesNotMatchRegularExpression('#\.(png|jpe?g|svg|webp|mp4|webm)$#', $loc, 'une <loc> est une page, pas un fichier');
        }
    }
}
