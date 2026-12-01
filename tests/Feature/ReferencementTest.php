<?php

namespace Tests\Feature;

use App\Models\Agence;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Support\ControleSeo;
use App\Support\Reglages;
use App\Support\Visibility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Phase 4 (analyse.md §8) : robots.txt, vrai 404, données structurées, texte sans JavaScript, llms.txt, contrôle SEO.
class ReferencementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin'])); // site privé hors production
        config(['app.name' => 'Groupe MO']);
        \App\Models\Redirection::query()->delete();
        Agence::forceCreate(['name' => 'CMO', 'localisation' => 'Saint-Egrève', 'latitude' => 45.2, 'longitude' => 5.68, 'logo' => '/l.svg', 'alt' => 'a',
            'address' => '94 rue des Moutonnées', 'postal_code' => 38120, 'city' => 'Saint-Egrève', 'country' => 'France',
            'hours_week' => '07:00–12:00, 13:30–18:30', 'hours_end_week' => '07:00–12:00', 'hours_weekend' => '', 'phone' => '04 76 56 15 15', 'mail' => 'm@cmo.test']);
        Agence::forceCreate(['name' => 'MO Shop', 'localisation' => 'En ligne', 'latitude' => 0, 'longitude' => 0, 'logo' => '', 'alt' => '',
            'address' => '', 'postal_code' => 0, 'city' => '', 'country' => '', 'hours_week' => '', 'hours_end_week' => '', 'hours_weekend' => '', 'phone' => '', 'mail' => '']);
    }

    private function donnees(string $url): array
    {
        preg_match('#<script[^>]*type="application/ld\+json"[^>]*>(.*?)</script>#s', $this->get($url)->getContent(), $m);
        $this->assertNotEmpty($m, "JSON-LD présent sur $url");

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    }

    public function test_robots_txt_selon_l_environnement()
    {
        config(['groupemo.site_prive' => true]);
        auth()->logout();
        $this->get('/robots.txt')->assertOk()->assertSee("User-agent: *\nDisallow: /", false); // préprod : sans connexion

        config(['groupemo.site_prive' => false]);
        $texte = $this->get('/robots.txt')->getContent();
        $this->assertStringContainsString("Disallow: /bo-groupe-mo/\nDisallow: /data/", $texte);
        $this->assertStringNotContainsString('https://www', $texte); // chemins, pas d'adresses complètes
        $this->assertStringContainsString('Sitemap: http://localhost/sitemap.xml', $texte);
        $this->assertStringNotContainsString('GPTBot', $texte);

        config(['groupemo.robots_ia_entrainement_bloques' => true]);
        $this->assertStringContainsString("User-agent: GPTBot\nDisallow: /", $this->get('/robots.txt')->getContent());
    }

    // R7 : le blocage de l'entraînement se règle dans le BO ; « Non » saisi l'emporte sur un .env qui bloque
    public function test_robots_ia_regles_dans_le_bo()
    {
        config(['groupemo.site_prive' => false]);
        $this->actingAs(User::forceCreate(['name' => 'admin', 'email' => 'admin-r7@example.com', 'password' => bcrypt('secret-123'), 'role' => config('groupemo.roles.admin')]));
        $this->put('/bo-groupe-mo/reglages', ['groupemo__robots_ia_entrainement_bloques' => 'peut-etre'])->assertSessionHasErrors();

        $this->put('/bo-groupe-mo/reglages', ['groupemo__robots_ia_entrainement_bloques' => '1'])->assertRedirect();
        Reglages::appliquer(); // fait à chaque requête par AppServiceProvider
        $this->assertStringContainsString("User-agent: GPTBot
Disallow: /", $this->get('/robots.txt')->getContent());

        $this->put('/bo-groupe-mo/reglages', ['groupemo__robots_ia_entrainement_bloques' => '0'])->assertRedirect();
        config(['groupemo.robots_ia_entrainement_bloques' => true]);
        Reglages::appliquer();
        $this->assertStringNotContainsString('GPTBot', $this->get('/robots.txt')->getContent());
        $this->get('/bo-groupe-mo/reglages')->assertOk()->assertSee('<option value="0" selected>Non</option>', false);
    }

    public function test_adresse_inconnue_en_404_et_preprod_en_noindex()
    {
        Post::forceCreate(['visibility' => Visibility::OFF, 'name' => 'Brouillon', 'urlSEO' => 'brouillon', 'abstract' => 'x', 'content' => 'x', 'img' => '', 'alt' => '']);

        foreach (['/n-existe-pas', '/actualites/brouillon', '/nos-produits/inconnu', '/agences/x'] as $url) {
            $this->get($url)->assertNotFound()->assertSee('<meta name="robots" content="noindex">', false);
        }
        config(['groupemo.site_prive' => false]);
        $this->get('/agences')->assertOk()->assertDontSee('name="robots"', false);
        $this->get('/shop')->assertOk();
    }

    public function test_donnees_structurees_des_agences_et_des_fiches()
    {
        $types = array_column($this->donnees('/agences'), '@type');
        $this->assertSame(['Organization', 'WebSite', 'HardwareStore', 'WebPage', 'BreadcrumbList'], $types); // MO Shop (sans adresse) exclu
        $agence = $this->donnees('/agences')[2];
        $this->assertSame('38120', $agence['address']['postalCode']);
        $this->assertSame([[['Monday', 'Tuesday', 'Wednesday', 'Thursday'], '07:00', '12:00'], [['Monday', 'Tuesday', 'Wednesday', 'Thursday'], '13:30', '18:30'], [['Friday'], '07:00', '12:00']],
            array_map(fn ($h) => [$h['dayOfWeek'], $h['opens'], $h['closes']], $agence['openingHoursSpecification']));

        Product::forceCreate(['visibility' => Visibility::ON, 'name' => 'Gants', 'brand' => 'Singer', 'urlProduct' => 'gants', 'description' => '<p>Gants </script><script>alert(1)</script></p>', 'src' => '/g.jpg', 'alt' => 'a']);
        Brand::forceCreate(['visibility' => Visibility::ON, 'name' => 'Singer', 'urlBrand' => 'singer', 'description' => 'd', 'src' => '', 'alt' => '']);
        $html = $this->get('/nos-marques/singer/gants')->getContent();
        $this->assertStringNotContainsString('<script>alert(1)', $html); // ni dans le JSON-LD ni dans le texte
        $this->assertStringContainsString('<link rel="canonical" href="http://localhost/nos-produits/gants">', $html);
        $graphe = $this->donnees('/nos-marques/singer/gants');
        $produit = collect($graphe)->firstWhere('@type', 'Product');
        $this->assertSame('Singer', $produit['brand']['name']);
        $this->assertArrayNotHasKey('offers', $produit); // pas d'offre sans prix
        $this->assertSame(['Accueil', 'Nos marques', 'Marque Singer', 'Gants de la marque Singer'],
            array_column(collect($graphe)->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));

        Post::forceCreate(['visibility' => Visibility::ON, 'name' => 'Salon', 'urlSEO' => 'salon', 'abstract' => 'Résumé', 'content' => 'Texte', 'img' => '/s.jpg', 'alt' => 'a']);
        $this->assertSame('Salon', collect($this->donnees('/actualites/salon'))->firstWhere('@type', 'Article')['headline']);
        $this->get('/actualites/salon')->assertSee('<meta property="og:type" content="article">', false);
    }

    // R11 : chaque offre en ligne a sa page, avec un JobPosting ; une offre hors ligne n'en a pas
    public function test_page_et_jobposting_d_une_offre_d_emploi()
    {
        $offre = ['refoffer' => 'MO-280720233803', 'title' => 'Magasinier', 'agency' => 'Agence CMO', 'localisation' => 'Saint-Egrève (38)',
            'contract' => 'CDI', 'jobtype' => 'Temps plein', 'abstract' => '<p>Préparer les commandes</p>', 'description' => '<p>Cariste <b>CACES</b></p>'];
        \App\Models\Job::forceCreate($offre + ['visibility' => Visibility::ON, 'date_limite' => today()->addMonth(), 'salaire_min' => 2100, 'salaire_max' => 2400, 'salaire_periode' => 'MONTH']);
        \App\Models\Job::forceCreate(['refoffer' => 'MO-2', 'visibility' => Visibility::ON, 'date_limite' => today()->subDay()] + $offre); // expirée
        \App\Models\Job::forceCreate(['refoffer' => 'MO-1', 'visibility' => 'off'] + $offre);

        $this->get('/nous-rejoindre/mo-1')->assertNotFound();
        $this->get('/nous-rejoindre/mo-2')->assertNotFound();
        $this->get('/nous-rejoindre/mo-280720233803')->assertOk()
            ->assertSee('<title>Groupe MO - Magasinier</title>', false)
            ->assertSee('Cariste CACES'); // texte lisible sans JavaScript
        $poste = collect($this->donnees('/nous-rejoindre/mo-280720233803'))->firstWhere('@type', 'JobPosting');
        $this->assertSame(['Magasinier', ['FULL_TIME'], '38120', 'MO-280720233803', 'http://localhost/nous-rejoindre/mo-280720233803'],
            [$poste['title'], $poste['employmentType'], $poste['jobLocation']['address']['postalCode'], $poste['identifier']['value'], $poste['url']]);
        $this->assertSame('<p>Préparer les commandes</p><p>Cariste CACES</p>', $poste['description']);
        $this->assertStringStartsWith(today()->addMonth()->toDateString() . 'T23:59:59', $poste['validThrough']);
        $this->assertSame(['@type' => 'QuantitativeValue', 'unitText' => 'MONTH', 'minValue' => 2100, 'maxValue' => 2400], $poste['baseSalary']['value']);

        $this->assertStringContainsString('/nous-rejoindre/mo-280720233803', $this->get('/sitemap.xml')->getContent());
        $this->assertSame(['nous-rejoindre/mo-280720233803'], $this->getJson('/data/jobsOfferList')->json('*.adresse')); // ni hors ligne ni expirée
        $this->assertSame('2 100 – 2 400 € brut / mois', $this->getJson('/data/jobsOfferList')->json('0.salaire_chiffre'));
    }

    public function test_le_texte_de_la_page_est_dans_le_html_servi()
    {
        Post::forceCreate(['visibility' => Visibility::ON, 'name' => 'Salon du BTP', 'urlSEO' => 'salon', 'abstract' => '<p>Résumé</p>', 'content' => '<h2>Programme</h2><p>Venez <b>nombreux</b></p>', 'img' => '', 'alt' => '']);

        $html = $this->get('/actualites/salon')->getContent();
        $app = substr($html, strpos($html, '<div id="app">'));
        foreach (['<h1>Salon du BTP</h1>', '<p>Programme</p>', '<p>Venez nombreux</p>', 'href="http://localhost/actualites"'] as $attendu) {
            $this->assertStringContainsString($attendu, $app);
        }
        $this->assertStringContainsString('Lundi au jeudi : 07:00–12:00, 13:30–18:30', $this->get('/agences')->getContent());
    }

    public function test_llms_txt_et_controle_seo()
    {
        Post::forceCreate(['visibility' => Visibility::ON, 'name' => str_repeat('Très long titre ', 6), 'urlSEO' => 'long', 'abstract' => '', 'content' => '', 'img' => '', 'alt' => '']);

        $llms = $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->getContent();
        $this->assertStringStartsWith("# Groupe MO\n", $llms);
        $this->assertStringContainsString('**CMO** (Saint-Egrève) : 94 rue des Moutonnées, 38120 Saint-Egrève', $llms);

        $defauts = collect(ControleSeo::defauts())->where('url', 'actualites/long')->pluck('defaut')->join(' | ');
        $this->assertStringContainsString('titre trop long', $defauts);
        $this->assertStringContainsString('aucune description', $defauts);
        $this->assertStringContainsString('aucune image', $defauts);
        $this->get('/bo-groupe-mo/seo/controle')->assertOk()->assertSee('Très long titre');
    }
}
