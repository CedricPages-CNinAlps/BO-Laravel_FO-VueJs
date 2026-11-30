<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use App\Support\PagePublique;
use App\Support\Seo;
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
        config(['app.name' => 'Groupe MO']);
        // B5 : certaines fiches produit importées redirigent vers la boutique ; ici on teste les balises des fiches
        \App\Models\Redirection::query()->delete();
    }

    public function test_un_article_a_son_titre_sa_description_et_son_image()
    {
        Post::forceCreate(['visibility' => Visibility::ON, 'name' => 'MOlympiades & co', 'urlSEO' => 'molympiades',
            'abstract' => "<p>Le lundi 6 juin   ont eu lieu</p>\r\n<p>les &laquo; MOlympiades &raquo;.</p>", 'content' => 'x', 'img' => '/images/import/post-articles/a.png', 'alt' => 'a']);

        $this->get('/actualites/molympiades')->assertOk()
            ->assertSee('<title>Groupe MO - MOlympiades &amp; co</title>', false)
            ->assertSee('<meta name="description" content="Le lundi 6 juin ont eu lieu les « MOlympiades ».">', false)
            ->assertSee('<meta property="og:image" content="' . url('/images/import/post-articles/a.png') . '">', false)
            ->assertSee('<link rel="canonical" href="' . url('/actualites/molympiades') . '">', false);
    }

    // R3 : la marque reste dans le titre tant qu'il tient dans les 60 caractères affichés par Google
    public function test_titre_produit_raccourci_selon_la_place()
    {
        $this->assertSame('Gants de la marque Singer', PagePublique::titreProduit('Gants', 'Singer'));
        $this->assertSame('Sika Sikagard-850 Primer', PagePublique::titreProduit('Sika Sikagard-850 Primer', 'Sika'));
        $long = 'Gilet doublure hydrofuge isolant chaud'; // 38 caractères + 12 de préfixe
        $this->assertSame("$long - Mascot", PagePublique::titreProduit($long, 'Mascot'));
        $this->assertSame("$long et capuche", PagePublique::titreProduit("$long et capuche", 'Mascot'));
    }

    public function test_produit_par_les_deux_urls_et_marque_sans_image_svg()
    {
        Product::forceCreate(['visibility' => Visibility::ON, 'name' => 'Gants', 'brand' => 'Singer', 'urlProduct' => 'singer-gants', 'description' => 'Gants nitrile', 'src' => '/images/import/products/g.jpg', 'alt' => 'a']);
        Brand::forceCreate(['visibility' => Visibility::ON, 'name' => 'Bosch', 'urlBrand' => 'bosch', 'description' => '<b>Outillage</b>', 'src' => '/images/import/brands/b.svg', 'alt' => 'a']);

        $this->get('/nos-produits/singer-gants')->assertSee('<title>Groupe MO - Gants de la marque Singer</title>', false);
        $this->get('/nos-marques/bosch/singer-gants')->assertSee('<title>Groupe MO - Gants de la marque Singer</title>', false);
        $this->get('/nos-marques/bosch')->assertSee('<title>Groupe MO - Marque Bosch</title>', false)
            ->assertSee('content="Outillage"', false)
            ->assertDontSee('content="http://localhost/images/import/brands/b.svg">', false) // les réseaux n'affichent pas les SVG : logo du groupe à la place (R4)
            ->assertSee('<meta property="og:image" content="http://localhost/assets/logos/Groupe_MO.png">', false);
    }

    public function test_pages_fixes_element_hors_ligne_et_preprod()
    {
        Post::forceCreate(['visibility' => Visibility::OFF, 'name' => 'Brouillon secret', 'urlSEO' => 'brouillon', 'abstract' => 'x', 'content' => 'x', 'img' => '', 'alt' => '']);

        $this->get('/nous-rejoindre')->assertSee('<title>Groupe MO - Recrutement</title>', false);
        $this->get('/')->assertSee('<title>Groupe MO - Accueil</title>', false)
            ->assertSee('content="' . e(Seo::descriptionParDefaut()) . '"', false);
        $this->get('/actualites/brouillon')->assertSee('<title>Groupe MO - Accueil</title>', false)->assertDontSee('Brouillon secret');

        config(['app.name' => 'Preprod Groupe MO']);
        $this->get('/agences')->assertSee('<title>Preprod Groupe MO - Nos agences</title>', false);
    }
}
