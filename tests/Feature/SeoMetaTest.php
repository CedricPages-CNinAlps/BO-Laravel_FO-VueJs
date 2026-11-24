<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Support\Visibility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// P3 : le HTML servi porte le titre, la description et les og:* de l'URL demandée.
class SeoMetaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin'])); // site privé hors production
        config(['app.name' => 'Groupe Démo']);
    }

    public function test_un_article_a_son_titre_sa_description_et_son_image()
    {
        Post::forceCreate(['visibility' => Visibility::ON, 'name' => 'MOlympiades & co', 'urlSEO' => 'molympiades',
            'abstract' => "<p>Le lundi 6 juin   ont eu lieu</p>\r\n<p>les &laquo; MOlympiades &raquo;.</p>", 'content' => 'x', 'img' => '/images/import/post-articles/a.png', 'alt' => 'a']);

        $this->get('/actualites/molympiades')->assertOk()
            ->assertSee('<title>Groupe Démo - MOlympiades &amp; co</title>', false)
            ->assertSee('<meta name="description" content="Le lundi 6 juin ont eu lieu les « MOlympiades ».">', false)
            ->assertSee('<meta property="og:image" content="' . url('/images/import/post-articles/a.png') . '">', false)
            ->assertSee('<link rel="canonical" href="' . url('/actualites/molympiades') . '">', false);
    }

    public function test_produit_par_les_deux_urls_et_marque_sans_image_svg()
    {
        Product::forceCreate(['visibility' => Visibility::ON, 'name' => 'Gants', 'brand' => 'Martin', 'urlProduct' => 'martin-gants', 'description' => 'Gants nitrile', 'src' => '/images/import/products/g.jpg', 'alt' => 'a']);
        Brand::forceCreate(['visibility' => Visibility::ON, 'name' => 'Durand', 'urlBrand' => 'durand', 'description' => '<b>Outillage</b>', 'src' => '/images/import/brands/b.svg', 'alt' => 'a']);

        $this->get('/nos-produits/martin-gants')->assertSee('<title>Groupe Démo - Gants de la marque Martin</title>', false);
        $this->get('/nos-marques/durand/martin-gants')->assertSee('<title>Groupe Démo - Gants de la marque Martin</title>', false);
        $this->get('/nos-marques/durand')->assertSee('<title>Groupe Démo - Marque Durand</title>', false)
            ->assertSee('content="Outillage"', false)
            ->assertDontSee('og:image', false);
    }

    public function test_pages_fixes_element_hors_ligne_et_preprod()
    {
        Post::forceCreate(['visibility' => Visibility::OFF, 'name' => 'Brouillon secret', 'urlSEO' => 'brouillon', 'abstract' => 'x', 'content' => 'x', 'img' => '', 'alt' => '']);

        $this->get('/nous-rejoindre')->assertSee('<title>Groupe Démo - Recrutement</title>', false);
        $this->get('/')->assertSee('<title>Groupe Démo - Accueil</title>', false)
            ->assertSee('content="' . e(HomeController::DESCRIPTION) . '"', false);
        $this->get('/actualites/brouillon')->assertSee('<title>Groupe Démo - Accueil</title>', false)->assertDontSee('Brouillon secret');

        config(['app.name' => 'Preprod Groupe Démo']);
        $this->get('/agences')->assertSee('<title>Preprod Groupe Démo - Nos agences</title>', false);
    }
}
