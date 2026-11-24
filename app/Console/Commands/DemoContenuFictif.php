<?php

namespace App\Console\Commands;

use Faker\Factory as Faker;
use Faker\Generator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Branche Demo-Contenu-Fictif : remplace tout le contenu réel (base et images) par du contenu fictif.
 * Textes : faux texte français ; noms propres (groupe, agences, villes, domaines) : dictionnaire ci-dessous,
 * appliqué aussi au code. Images : mêmes noms et dimensions, pour que la base reste cohérente.
 * Ne tourne jamais en production ; sauvegarde la base avant (storage/app/demo/).
 */
class DemoContenuFictif extends Command
{
    protected $signature = 'demo:contenu-fictif {--sans-images : ne régénère pas les images} {--force : sans confirmation}
        {--csv= : réécrit les CSV de database/seeders/data/ depuis la base fictive, dans ce dossier (arborescence du projet) ou « . » pour sur place}';

    protected $description = 'Remplace tout le contenu (base, images, logos) par du contenu fictif (démo)';

    /** Noms réels → fictifs. Ordre important : les plus longs d'abord. Appliqué à la base et au code. */
    public const DICTIONARY = [
        'https://www.preprod.groupe-mo.fr' => 'https://www.preprod.groupe-demo.example',
        'preprod-shop.groupe-mo.fr' => 'preprod-boutique.groupe-demo.example',
        'shop.groupe-mo.fr' => 'boutique.groupe-demo.example',
        'matomo.groupe-mo.fr' => 'matomo.groupe-demo.example',
        'www.groupe-mo.fr' => 'www.groupe-demo.example',
        'groupe-mo.fr' => 'groupe-demo.example',
        'groupe-mo.com' => 'groupe-demo.example',
        'linkedin.com/company/groupe-mo' => 'linkedin.com/company/groupe-demo-exemple',
        'facebook.com/cmo38' => 'facebook.com/exemple-agence-nord',
        'facebook.com/DistributionMaterielOutillage73' => 'facebook.com/exemple-agence-sud',
        'reseau-entreprendre.org/isere/' => 'example.org/prix-demo/',
        'Réseau Entreprendre' => 'Réseau Démo',
        'réseau entreprendre' => 'réseau démo',
        'Agence CMO - Grenoble' => 'Agence AMN - Villenord',
        'Agence DMO - Chambéry' => 'Agence AMS - Montsud',
        'Agence EMO - Nord Isère' => 'Agence AME - Valest',
        'GROUPE MO' => 'GROUPE DÉMO',
        'Groupe MO' => 'Groupe Démo',
        'groupe MO' => 'groupe Démo',
        'Groupe-MO' => 'Groupe-Démo',
        'GroupeMO' => 'GroupeDemo',
        'MO Shop' => 'Démo Shop',
        'MOShop' => 'DémoShop',
        'cmo38' => 'agence-nord',
        'dmo73' => 'agence-sud',
        'emo38' => 'agence-est',
        'Emo38' => 'agence-est',
        'Saint-Egrève' => 'Saint-Exemple',
        'Saint-Egreve' => 'Saint-Exemple',
        'St-Egrève' => 'Saint-Exemple',
        'SAINT-EGREVE' => 'SAINT-EXEMPLE',
        'Saint Egrève' => 'Saint-Exemple',
        'Auvergne-Rhône-Alpes' => 'Région Démo',
        'RHÔNE-ALPES' => 'RÉGION DÉMO',
        'Rhône-Alpes' => 'Région Démo',
        'Nord Isère' => 'Valest',
        'Sud Isère' => 'Valnord',
        'Isère' => 'Valdémo',
        'Savoie' => 'Montdémo',
        'Grenoble' => 'Villenord',
        'GRENOBLE' => 'VILLENORD',
        'Chambéry' => 'Montsud',
        'Chambery' => 'Montsud',
        'CHAMBERY' => 'MONTSUD',
        'CHAMBÉRY' => 'MONTSUD',
        'logo-laureat-entreprendre.png' => 'logo-prix-demo.png',
        '/assets/logos/Groupe_MO.svg' => '/assets/logos/logo-groupe.svg',
        '/assets/logos/Groupe_MO.png' => '/assets/logos/logo-groupe.png',
        '/assets/logos/CMO.jpg' => '/assets/logos/logo-agence-nord.jpg',
        '/assets/logos/DMO.jpg' => '/assets/logos/logo-agence-sud.jpg',
        '/assets/logos/EMO.jpg' => '/assets/logos/logo-agence-est.jpg',
        'instagram.com/groupe_mo' => 'instagram.com/groupe_demo_exemple',
        'qrco.de/CMO38' => 'www.example.org/qr-agence-nord',
        'qrco.de/DMO73' => 'www.example.org/qr-agence-sud',
        'jimo-2022-cmo' => 'evenement-demo-2022-amn',
        'index-groupe-mo.html' => 'index-groupe-demo.html',
        'post-le-saviez-vous-1-groupe-mo-mp4' => 'video-demo-saviez-vous',
        'post-groupe-mo-combiwood-mp4' => 'video-demo-partenaire',
        'Groupe_MO' => 'Groupe_Demo',
        'Screenshot-MO-Shop.jpg' => 'apercu-boutique-demo.jpg',
        'MO-SHOP' => 'DÉMO-SHOP',
        'MO-Shop' => 'Démo-Shop',
        "l'équipe MO" => "l'équipe Démo",
        "L'ÉQUIPE MO" => "L'ÉQUIPE DÉMO",
        'équipe MO' => 'équipe Démo',
        'solutions MO' => 'solutions Démo',
        'CMO38' => 'AMN',
        'DMO73' => 'AMS',
        'CHambéry' => 'Montsud',
        'Sainte-Blandine' => 'Sainte-Exemple',
        'Sainte Blandine' => 'Sainte-Exemple',
        'St-Blandine' => 'Sainte-Exemple',
        'Les Savoies' => 'Les Montdémos',
        'Savoies' => 'Montdémos',
        ' 38)' => ')',
        ' 73)' => ')',
        '(38)' => '',
        '(73)' => '',
        '38120' => '99120',
        '73000' => '99730',
        '04 76 56 15 15' => '01 23 45 67 89',
        '878 304 831' => '000 000 000',
        '2 702 900' => '10 000',
    ];

    /** Restes en minuscules ou en casse mixte (textes alternatifs, mots-clés), remplacés sans tenir compte de la casse. */
    public const CASELESS = [
        'bourgoin-jallieu' => 'valest-ville', 'bourgoin' => 'valest-ville', 'saint-egrève' => 'saint-exemple', 'saint-egreve' => 'saint-exemple',
        'nord isère' => 'valest', 'nord-isère' => 'valest', 'groupe mo' => 'groupe démo', 'grenoble' => 'villenord',
        'chambéry' => 'montsud', 'chambery' => 'montsud', 'isère' => 'valdémo', 'isere' => 'valdémo', 'savoie' => 'montdémo',
    ];

    /** Codes d'agence, remplacés en mot entier seulement (pas dans colorCMO). */
    public const AGENCY_CODES = ['CMO' => 'AMN', 'DMO' => 'AMS', 'EMO' => 'AME'];

    // Coordonnées décalées : la carte garde sa forme, mais plus aucun point n'est un vrai chantier ou une vraie agence.
    private const SHIFT = ['lat' => -1.2, 'lng' => -1.6];

    private Generator $faker;

    private array $brandNames = [];

    private array $slugs = [];

    /** Anciens chemins de fichiers → nouveaux (vidéos dont le nom citait le groupe ou une agence). */
    private array $paths = [];

    /** Vrais noms de marques (minuscules), connus avant de générer les faux. */
    private array $realKeys = [];

    /** Anciennes adresses → nom fictif de la cible, pour les libellés des liens internes. */
    private array $linkNames = [];

    /** Valeurs fictives calculées au 1er passage, par table et par id. */
    private array $fake = [];

    /** Anciennes adresses (brand, product, post) → nouvelles, pour les liens internes des contenus. */
    private array $slugMap = [];

    /** Noms réels de marques (minuscules) → fictifs, remplacés dans les contenus et cherchés par la vérification. */
    public static array $realBrands = [];

    public static function rename(?string $text): ?string
    {
        if ($text === null || $text === '') {
            return $text;
        }
        $text = strtr($text, self::DICTIONARY);
        foreach (self::AGENCY_CODES as $real => $fake) {
            $text = preg_replace('/\b'.$real.'\b/u', $fake, $text);
        }
        $words = implode('|', array_map(fn ($w) => preg_quote($w, '/'), array_keys(self::CASELESS)));

        return preg_replace_callback('/\b('.$words.')\b/iu', fn ($m) => self::CASELESS[mb_strtolower($m[1])], $text);
    }

    public function handle(): int
    {
        if (app()->environment('production')) {
            $this->error('Interdit en production.');

            return self::FAILURE;
        }
        if (! $this->option('force') && ! $this->confirm('Remplacer TOUT le contenu de la base '.DB::getDatabaseName().' et les images par du contenu fictif ?')) {
            return self::FAILURE;
        }

        $this->faker = Faker::create('fr_FR');
        $this->faker->seed(2026); // même résultat à chaque exécution

        $this->backup();
        DB::transaction(fn () => $this->database());
        if (! $this->option('sans-images')) {
            $this->call(DemoImagesFictives::class);
        }

        if ($this->option('csv')) {
            $this->seedCsv(rtrim($this->option('csv'), '/\\'));
        }

        return $this->verify() ? self::SUCCESS : self::FAILURE;
    }

    /** CSV des seeders : mêmes colonnes et mêmes id, valeurs de la base fictive (users.csv, non versionné, n'est pas touché). */
    private function seedCsv(string $dir): void
    {
        foreach (glob(database_path('seeders/data/*.csv')) as $file) {
            $table = basename($file, '.csv');
            if ($table === 'users') {
                continue;
            }
            $in = fopen($file, 'r');
            $header = fgetcsv($in, escape: '\\');
            $rows = [];
            while (($row = fgetcsv($in, escape: '\\')) !== false) {
                if ($row !== [null]) {
                    $rows[] = array_combine($header, array_pad($row, count($header), null));
                }
            }
            fclose($in);
            $db = DB::table($table)->whereIn('id', array_column($rows, 'id'))->get()->keyBy('id');
            $target = $dir === '.' ? $file : $dir.'/database/seeders/data/'.basename($file);
            @mkdir(dirname($target), 0775, true);
            $out = fopen($target, 'w');
            fputcsv($out, $header, escape: '\\');
            foreach ($rows as $row) {
                if ($fake = $db[$row['id']] ?? null) {
                    fputcsv($out, array_map(fn ($col) => property_exists($fake, $col) ? $fake->$col : self::rename($row[$col]), $header), escape: '\\');
                }
            }
            fclose($out);
        }
        $this->info('CSV des seeders réécrits : '.($dir === '.' ? 'sur place' : $dir));
    }

    private function backup(): void
    {
        $dir = storage_path('app/demo');
        @mkdir($dir, 0775, true);
        $file = $dir.'/sauvegarde-'.now()->format('Ymd-His').'.json';
        $tables = collect(DB::select('SHOW TABLES'))->map(fn ($r) => array_values((array) $r)[0]);
        file_put_contents($file, json_encode($tables->mapWithKeys(fn ($t) => [$t => DB::table($t)->get()])->all()));
        $this->info("Sauvegarde de la base : $file");
    }

    private function database(): void
    {
        $f = $this->faker;

        // Vidéos d'abord : leurs fichiers sont cités dans les articles
        foreach (DB::table('videos')->get() as $v) {
            $this->paths[$v->path] = '/videos/video-demo-'.$v->id.'.'.pathinfo($v->path, PATHINFO_EXTENSION);
            if ($v->pathimage && str_starts_with($v->pathimage, '/videos/')) {
                $this->paths[$v->pathimage] = '/videos/apercu-demo-'.$v->id.'.'.pathinfo($v->pathimage, PATHINFO_EXTENSION);
            }
        }
        $this->each('videos', fn ($r) => ['name' => $this->words(4), 'detail' => $this->sentence(12),
            'video' => basename($this->paths[$r->path]), 'path' => $this->paths[$r->path], 'pathimage' => $this->path($r->pathimage)]);

        $this->realKeys = DB::table('brands')->pluck('name')->merge(DB::table('products')->pluck('brand'))
            ->filter()->mapWithKeys(fn ($n) => [mb_strtolower(trim($n)) => true])->all();

        // 1er passage : nouveaux noms et adresses des marques, produits et articles, auxquels les contenus renvoient
        // (liens /nos-marques/<adresse>, noms de marques cités dans les textes)
        foreach (DB::table('brands')->orderBy('id')->get() as $b) {
            $name = $this->brandName($b->name);
            $this->fake['brands'][$b->id] = [$name, $slug = $this->slug('brand', $name)];
            $this->slugMap['brand'][mb_strtolower((string) $b->urlBrand)] = $slug;
            $this->linkNames['brand'][mb_strtolower((string) $b->urlBrand)] = $name;
        }
        foreach (DB::table('products')->orderBy('id')->get() as $p) {
            $brand = $this->brandName($p->brand);
            $name = $f->randomElement(['Perceuse', 'Visseuse', 'Meuleuse', 'Scie', 'Perforateur', 'Gants', 'Casque', 'Chaussures de sécurité',
                'Mortier', 'Mastic', 'Échafaudage', 'Niveau laser', 'Marteau', 'Bétonnière', 'Disque diamant', 'Compacteur', 'Benne',
                'Pelle', 'Brouette', 'Cheville', 'Ruban de signalisation', 'Aspirateur de chantier', 'Groupe électrogène', 'Escabeau'])
                .' '.$f->randomElement(['pro', 'compact', 'renforcé', 'sans fil', 'haute résistance', 'ergonomique', 'XL', 'léger', 'chantier'])
                .' '.strtoupper($f->bothify('??-###'));
            $this->fake['products'][$p->id] = [$name, $brand, $slug = $this->slug('product', "$brand $name")];
            $this->slugMap['product'][mb_strtolower((string) $p->urlProduct)] = $slug;
            $this->linkNames['product'][mb_strtolower((string) $p->urlProduct)] = $name;
        }
        foreach (DB::table('posts')->orderBy('id')->get() as $p) {
            $name = $this->words(6);
            $this->fake['posts'][$p->id] = [$name, $slug = $this->slug('post', $name)];
            $this->slugMap['post'][mb_strtolower((string) $p->urlSEO)] = $slug;
            $this->linkNames['post'][mb_strtolower((string) $p->urlSEO)] = $name;
        }
        // Noms réels de marques → fictifs (≥ 4 lettres, pour ne pas toucher aux mots courants)
        self::$realBrands = array_filter($this->brandNames, fn ($fake, $real) => mb_strlen($real) >= 4, ARRAY_FILTER_USE_BOTH);

        $this->each('brands', function ($r) {
            [$name, $slug] = $this->fake['brands'][$r->id];

            return [
                'name' => $name, 'urlBrand' => $slug, 'description' => $this->html($r->description),
                'alt' => "Logo $name", 'linkshop' => $this->url($r->linkshop),
            ];
        });
        $this->each('products', function ($r) {
            [$name, $brand, $slug] = $this->fake['products'][$r->id];

            return [
                'name' => $name, 'brand' => $brand, 'urlProduct' => $slug,
                'description' => $this->html($r->description), 'detail' => $this->html($r->detail),
                'certification' => $this->html($r->certification), 'pdf' => null, // fiches techniques réelles : retirées
                'alt' => $name, 'alt1' => $r->alt1 ? $name : null, 'alt2' => $r->alt2 ? $name : null,
                'alt3' => $r->alt3 ? $name : null, 'alt4' => $r->alt4 ? $name : null,
            ];
        });
        $this->each('posts', function ($r) {
            [$name, $slug] = $this->fake['posts'][$r->id];

            return ['name' => $name, 'urlSEO' => $slug, 'abstract' => $this->html($r->abstract),
                'content' => $this->html($r->content), 'alt' => $name, 'img' => $this->path($r->img)];
        });
        $this->each('agences', fn ($r) => [
            'name' => self::rename($r->name), 'localisation' => self::rename($r->localisation), 'alt' => self::rename($r->alt),
            'address' => $f->streetAddress(), 'postal_code' => (int) self::rename((string) $r->postal_code), 'city' => self::rename($r->city),
            'phone' => $f->phoneNumber(), 'mail' => $f->unique()->safeEmail(),
            'latitude' => $r->latitude + self::SHIFT['lat'], 'longitude' => $r->longitude + self::SHIFT['lng'],
        ]);
        $this->each('constructions', fn ($r) => [
            'agence' => self::rename($r->agence), 'localisation' => mb_strtoupper($this->brands($f->city())),
            'latitude' => $r->latitude + self::SHIFT['lat'] + $f->randomFloat(3, -0.02, 0.02),
            'longitude' => $r->longitude + self::SHIFT['lng'] + $f->randomFloat(3, -0.02, 0.02),
        ]);
        $this->each('activities', fn ($r) => ['name' => self::rename($r->name), 'description' => $this->html($r->description),
            'alt' => self::rename($r->alt), 'homeName' => self::rename($r->homeName), 'homeAlt' => self::rename($r->homeAlt)]);
        $this->each('pillars', fn ($r) => ['name' => self::rename($r->name), 'description' => $this->html($r->description), 'alt' => self::rename($r->alt)]);
        $this->each('contents', fn ($r) => ['titre_h2' => self::rename($r->titre_h2), 'content' => $this->html($r->content)]);
        $this->each('jumbotrons', fn ($r) => ['title' => self::rename($r->title), 'content' => $this->html($r->content),
            'alt' => $r->alt ? Str::limit(strip_tags((string) self::rename($r->title)), 120) : $r->alt]);
        $this->each('teams', fn ($r) => ['name' => self::rename($r->name), 'alt' => self::rename($r->alt)]);
        $this->each('employees', function ($r) use ($f) {
            [$first, $last] = [$f->firstName(), $f->lastName()];

            return ['first_name' => $first, 'last_name' => $last, 'function' => self::rename($r->function), 'alt' => "$first $last"];
        });
        $this->each('jobs', fn ($r) => [
            'title' => self::rename($r->title), 'refoffer' => preg_replace('/^MO-/', 'DEMO-', (string) $r->refoffer), 'agency' => self::rename($r->agency), 'localisation' => self::rename($r->localisation),
            'abstract' => $this->html($r->abstract), 'description' => $this->html($r->description),
            'qualifications' => $this->html($r->qualifications), 'advantage' => $this->html($r->advantage),
        ]);
        $this->each('header_onglets', fn ($r) => ['onglet' => self::rename($r->onglet)]);
        $this->each('footers', function ($r) {
            $fields = ['item' => self::rename($r->item), 'content' => $this->html($r->content)];
            foreach (range(1, 12) as $i) {
                $fields["champs_$i"] = $this->shortText($r->{"champs_$i"});
            }

            return $fields;
        });
        $this->each('footer_logos', fn ($r) => ['agence' => self::rename($r->agence), 'srcLogo' => self::rename($r->srcLogo), 'nameLogo' => self::rename($r->nameLogo),
            'altLogo' => self::rename($r->altLogo), 'urlLogo' => $this->url($r->urlLogo)]);
        $this->each('footer_networks', fn ($r) => ['nameNetwork' => self::rename($r->nameNetwork), 'altNetwork' => self::rename($r->altNetwork),
            'urlNetwork' => $this->url($r->urlNetwork)]);
        $this->each('limits', fn ($r) => ['alt' => $r->alt ? $this->sentence(10) : $r->alt, 'linkshop' => $this->url($r->linkshop)]);
        $this->each('services_contacts', fn ($r) => ['affirmation' => $this->html($r->affirmation)]);
        $this->each('contact_saves', fn ($r) => [
            'company' => $f->company(), 'firstname' => $f->firstName(), 'lastname' => $f->lastName(), 'email' => $f->safeEmail(),
            'mobilePhone' => $f->phoneNumber(), 'agences' => self::rename($r->agences), 'affirmation' => $this->html($r->affirmation),
            'subject' => $this->words(6), 'message' => self::rename($f->realText(400)), 'filename' => null,
        ]);
        $this->each('pictures', fn ($r) => ['name' => $this->words(3), 'detail' => $this->sentence(10)]);
        $this->each('deleted_urls', fn ($r) => ['pageOrigine' => self::rename($r->pageOrigine),
            'urlDeleted' => '/nos-marques/'.Str::slug($this->words(3)), 'urlRedirect' => self::rename($r->urlRedirect)]);
        $this->each('users', fn ($r) => ['name' => $f->name(), 'email' => "utilisateur{$r->id}@demo.example",
            'password' => Hash::make('demo-cedevium'), 'remember_token' => null]);
        DB::table('activity_log')->delete();
        DB::table('password_resets')->delete();
    }

    /** Applique $change à chaque ligne de $table (seules les colonnes renvoyées sont modifiées). */
    private function each(string $table, callable $change): void
    {
        $rows = DB::table($table)->get();
        foreach ($rows as $row) {
            // Noms de marques réels restés dans un texte (alt, libellé) ou produits par hasard par Faker (nom de famille) → fictifs
            $values = array_map(fn ($v) => is_string($v) && ! preg_match('#^(/|https?:|mailto:|\$2y\$)|@#', $v) ? $this->brands($v) : $v, $change($row));
            DB::table($table)->where('id', $row->id)->update($values);
        }
        $this->line(sprintf('  %-18s %4d lignes', $table, $rows->count()));
    }

    private function brandName(?string $real): ?string
    {
        if ($real === null || trim($real) === '') {
            return $real;
        }
        $key = mb_strtolower(trim($real));

        if (! isset($this->brandNames[$key])) {
            do { // un nom de famille Faker peut être celui d'une vraie marque (« Lebreton ») : on en tire un autre
                $last = $this->faker->unique()->lastName();
            } while (isset($this->realKeys[mb_strtolower($last)]));
            $this->brandNames[$key] = Str::ucfirst($last).' '.$this->faker->randomElement(['Pro', 'Tools', 'Industrie', 'Équipement', 'Systèmes', 'Matériaux', 'Outillage', 'Bâti']);
        }

        return $this->brandNames[$key];
    }

    private function slug(string $kind, string $text): string
    {
        $base = Str::slug($text);
        $slug = $base;
        for ($i = 2; isset($this->slugs[$kind][$slug]); $i++) {
            $slug = "$base-$i";
        }
        $this->slugs[$kind][$slug] = true;

        return $slug;
    }

    /** Remplace le texte d'un contenu HTML en gardant ses balises (gras, listes, liens, images). */
    private function html(?string $html): ?string
    {
        if ($html === null || trim(strip_tags($html)) === '') {
            return $html;
        }
        if ($html === strip_tags($html)) {
            return $this->text(mb_strlen($html));
        }
        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="demo-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        foreach (iterator_to_array((new \DOMXPath($doc))->query('//text()')) as $node) {
            $len = mb_strlen(trim($node->nodeValue));
            // Libellé court d'un lien vers une page du site (plan du site, menus) : gardé, il sert à naviguer
            $link = $node->parentNode?->nodeName === 'a' ? (string) $node->parentNode->getAttribute('href') : '';
            if ($len <= 30 && str_starts_with($link, '/')) {
                // Lien vers une marque, un produit ou un article : libellé = nom fictif de la cible (le texte d'origine
                // écrivait souvent la marque autrement qu'en base : « Spit » pour « SPIT Paslode ») ; autres liens gardés
                $target = $this->linkLabel($link);
                if ($target !== null) {
                    $node->nodeValue = $target;
                }
                continue;
            }
            if ($len > 1) {
                $node->nodeValue = $this->text($len);
            }
        }
        foreach ((new \DOMXPath($doc))->query('//*[@href] | //*[@src]') as $el) {
            if ($el instanceof \DOMElement) {
                $el->hasAttribute('href') && $el->setAttribute('href', $this->url($this->path($el->getAttribute('href'))));
                $el->hasAttribute('src') && $el->setAttribute('src', $this->path($el->getAttribute('src')));
            }
        }
        $root = $doc->getElementById('demo-root');
        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $this->brands(self::rename($out));
    }

    /** Chemin d'un fichier du site : relatif (sans le domaine réel), vidéos renommées. */
    private function path(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return $path;
        }
        $path = preg_replace('#^https?://(www\.)?(preprod\.)?groupe-mo\.fr#', '', $path);
        if (isset($this->paths[$path])) {
            return $this->paths[$path];
        }
        // Liens internes vers une marque, un produit ou un article : nouvelle adresse (une adresse inconnue citait un nom réel)
        $new = fn (string $kind, string $slug) => $this->slugMap[$kind][mb_strtolower(urldecode($slug))] ?? 'page-retiree';
        $path = preg_replace_callback('#^/nos-marques/([^/?\#]+)(?:/([^/?\#]+))?#', fn ($m) => '/nos-marques/'.$new('brand', $m[1]).(isset($m[2]) ? '/'.$new('product', $m[2]) : ''), $path);
        $path = preg_replace_callback('#^/nos-produits/([^/?\#]+)#', fn ($m) => '/nos-produits/'.$new('product', $m[1]), $path);
        $path = preg_replace_callback('#^/actualites/([^/?\#]+)#', fn ($m) => '/actualites/'.$new('post', $m[1]), $path);

        return self::rename($path);
    }

    /** Nom fictif de la page visée par un lien interne vers une marque, un produit ou un article ; null pour les autres. */
    private function linkLabel(string $href): ?string
    {
        $key = fn (string $s) => mb_strtolower(urldecode($s));
        if (preg_match('#^/nos-marques/([^/?\#]+)(?:/([^/?\#]+))?#', $href, $m)) {
            return isset($m[2]) ? ($this->linkNames['product'][$key($m[2])] ?? $this->words(3)) : ($this->linkNames['brand'][$key($m[1])] ?? $this->words(2));
        }
        if (preg_match('#^/nos-produits/([^/?\#]+)#', $href, $m)) {
            return $this->linkNames['product'][$key($m[1])] ?? $this->words(3);
        }
        if (preg_match('#^/actualites/([^/?\#]+)#', $href, $m)) {
            return $this->linkNames['post'][$key($m[1])] ?? $this->words(4);
        }

        return null;
    }

    /** Noms réels de marques cités dans un texte → noms fictifs. */
    private function brands(?string $text): ?string
    {
        if (! $text || ! self::$realBrands) {
            return $text;
        }
        $names = implode('|', array_map(fn ($n) => preg_quote($n, '/'), array_keys(self::$realBrands)));

        return preg_replace_callback('/(?<![\p{L}\d])('.$names.')(?![\p{L}\d])/iu', fn ($m) => self::$realBrands[mb_strtolower($m[1])], $text);
    }

    /** $n mots français (le générateur words() de Faker ne fait que du latin), première lettre en majuscule. */
    private function words(int $n): string
    {
        preg_match_all("/[\\p{L}'-]{3,}/u", $this->faker->realText(200), $m);

        return Str::ucfirst(mb_strtolower(implode(' ', array_slice($m[0], 0, $n))));
    }

    private function sentence(int $n): string
    {
        return $this->words($n).'.';
    }

    private function text(int $length): string
    {
        if ($length < 12) {
            return $this->words(max(1, intdiv($length, 6)));
        }

        return self::rename($this->faker->realText(min(max($length, 15), 2000)));
    }

    /** Champs courts libres (pied de page) : adresses, téléphones, horaires → fictifs. */
    private function shortText(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return $value;
        }
        if (str_contains($value, '@')) {
            return $this->faker->safeEmail();
        }
        if (preg_match('/^[\d\s.+()-]{8,}$/', $value)) {
            return $this->faker->phoneNumber();
        }

        return $this->brands(self::rename($value));
    }

    /** Liens : vers nos propres pages, gardés (noms renommés) ; vers l'extérieur, un domaine fictif. */
    private function url(?string $url): ?string
    {
        if ($url === null || $url === '' || str_starts_with($url, '/') || str_starts_with($url, '#') || str_starts_with($url, 'mailto:demo')) {
            return self::rename($url);
        }
        $renamed = self::rename($url);
        if ($renamed !== $url && str_contains($renamed, '.example')) { // domaine réel renommé ; le chemin citait une marque ou un produit
            return preg_replace('#^(https?://[^/]+).*$#', '$1', $renamed).'/'.Str::slug($this->words(2));
        }
        if (str_starts_with($url, 'mailto:')) {
            return 'mailto:'.$this->faker->safeEmail();
        }

        return 'https://www.example.org/'.Str::slug($this->words(2));
    }

    /** Aucun nom réel ne doit rester dans les colonnes texte. Codes d'agence : en majuscules et en mot entier (pas « emoji »). */
    public static function realNames(string $text): array
    {
        preg_match_all('/\b(?:groupe[ -]?mo|grenoble|chamb[ée]ry|saint[- ]egr[èe]ve|bourgoin|blandine|is[èe]re|savoies?|cmo38|dmo73|laureat-entreprendre)\b|groupe-mo\.|groupe_mo|878 304/iu', $text, $names);
        preg_match_all('/\b(?:CMO|DMO|EMO)\b|(?<!\p{L})MO-(?:SHOP|Shop)|(?<![\p{L}\d-])MO(?![\p{L}\d-])|^MO-\d/u', $text, $codes);

        $brands = [[]];
        if (self::$realBrands) { // vrais noms de marques (renseignés pendant l'exécution de la commande)
            preg_match_all('/(?<![\p{L}\d])(?:'.implode('|', array_map(fn ($n) => preg_quote($n, '/'), array_keys(self::$realBrands))).')(?![\p{L}\d])/iu', $text, $brands);
        }

        return array_merge($names[0], $codes[0], $brands[0]);
    }

    private function verify(): bool
    {
        $left = 0;
        foreach (collect(DB::select('SHOW TABLES'))->map(fn ($r) => array_values((array) $r)[0]) as $table) {
            if (in_array($table, ['migrations', 'activity_log', 'failed_jobs', 'cache', 'sessions'], true)) {
                continue;
            }
            $columns = collect(DB::select("SHOW COLUMNS FROM `$table`"))->filter(fn ($c) => preg_match('/char|text/i', $c->Type))->pluck('Field');
            foreach ($columns->isEmpty() ? [] : DB::table($table)->get($columns->all()) as $row) {
                foreach ($columns as $column) {
                    if ($found = self::realNames((string) $row->$column)) {
                        $this->warn("  reste : $table.$column : ".implode(', ', array_unique($found)));
                        $left++;
                    }
                }
            }
        }
        $left ? $this->error("$left valeurs contiennent encore un nom réel.") : $this->info('Vérification : aucun nom réel dans la base.');

        return $left === 0;
    }
}
