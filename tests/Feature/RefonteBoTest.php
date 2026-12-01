<?php

namespace Tests\Feature;

use App\Models\ContactSave;
use App\Models\PageLegale;
use App\Models\Redirection;
use App\Models\Texte;
use App\Models\User;
use App\Support\Purge;
use App\Support\Redirections;
use App\Support\Reglages;
use App\Support\Seo;
use App\Support\Textes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;
use Spatie\Activitylog\ActivityLogStatus;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

// Refonte-BO : lots B0 à B9 (Analyse/REFONTE-BO.md), sur la base complète (toutes les migrations, données de départ comprises).
class RefonteBoTest extends TestCase
{
    use RefreshDatabase;

    private function compte(string $role, array $en_plus = []): User
    {
        return User::forceCreate(['name' => $role, 'email' => uniqid($role) . '@example.com', 'password' => bcrypt('secret-123'),
            'role' => config('groupemo.roles.' . $role)] + $en_plus);
    }

    private function en(string $role): User
    {
        $this->actingAs($user = $this->compte($role));

        return $user;
    }

    // ---------- B0 : menu tiré des droits, tableau de bord (B1) ----------

    public function test_le_menu_et_le_tableau_de_bord_suivent_le_role()
    {
        $this->en('editor');
        $this->get('/bo-groupe-mo/dashboard')->assertOk()
            ->assertSee('Textes des pages')->assertSee('Nouvelle actualité')
            ->assertDontSee('Redirections')->assertDontSee('Utilisateurs')->assertDontSee('datastudio.google.com');

        $this->en('reader');
        $this->get('/bo-groupe-mo/dashboard')->assertOk()->assertDontSee('Textes des pages')->assertDontSee('Actualités');

        $this->en('admin');
        $this->get('/bo-groupe-mo/dashboard')->assertOk()->assertSee('Redirections')->assertSee('Historique')->assertSee('id="user"', false)
            ->assertSee('datastudio.google.com/embed/reporting/6a29f87a', false); // rapport Google gardé de l'ancien tableau de bord
    }

    public function test_chaque_entree_du_menu_s_ouvre_pour_chaque_role()
    {
        foreach (['super', 'admin', 'editor', 'commerce', 'reader', 'rh'] as $role) {
            $user = $this->en($role);
            foreach (\App\Support\Droits::menu($user) as $entrees) {
                foreach ($entrees as $e) {
                    $this->withSession(['auth.password_confirmed_at' => time()])->get(route($e['route']))->assertOk();
                }
            }
        }
        $this->en('admin');
        foreach (['textes-edit', 'seo-edit', 'destinataires-edit', 'reglages-edit', 'redirections-manage', 'legales-manage', 'historique', 'users-manage'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('legales-edit', PageLegale::first()->id))->assertOk()->assertSee('id="editor"', false);
    }

    // ---------- B2 : textes des pages ----------

    public function test_un_texte_modifie_part_sur_le_site_et_un_champ_vide_revient_a_l_origine()
    {
        $this->en('editor');
        $champ = 'accueil__chiffres__titre';
        $this->put('/bo-groupe-mo/textes', [$champ => 'Titre </script><script>alert(1)</script>'])->assertRedirect();
        $this->assertSame('Titre </script><script>alert(1)</script>', Textes::tous()['accueil.chiffres.titre']);

        $page = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('<script>alert(1)', $page); // @json échappe < et > : rien ne sort de la balise

        $this->put('/bo-groupe-mo/textes', [$champ => ''])->assertRedirect();
        $this->assertSame(0, Texte::count());
        $this->assertSame('Une maison de bâtisseurs, à taille humaine', Textes::tous()['accueil.chiffres.titre']);

        $this->put('/bo-groupe-mo/textes', ['accueil__chiffres__1__valeur' => 'abc'])->assertSessionHasErrors('accueil__chiffres__1__valeur');
    }

    // ---------- B3 : pages légales ----------

    public function test_les_pages_legales_sont_en_base_et_modifiables_par_un_admin()
    {
        $this->assertSame(3, PageLegale::count()); // reprises des anciens composants Vue
        $this->en('editor');
        $this->getJson('/data/pageLegale/conditions-generales-utilisation')->assertOk()->assertJsonPath('titre', "Conditions générales d'utilisation");

        $cgu = PageLegale::where('slug', 'conditions-generales-utilisation')->first();
        $this->put("/bo-groupe-mo/legales/update/{$cgu->id}", ['titre' => 'X', 'en_vigueur' => 'demain', 'contenu' => '<h2>A</h2>'])->assertForbidden();

        $this->en('admin');
        $this->put("/bo-groupe-mo/legales/update/{$cgu->id}", ['titre' => 'CGU 2027', 'en_vigueur' => '1er janvier 2027', 'contenu' => '<h2>Article 1</h2><p>Texte</p>'])
            ->assertRedirect(route('legales-manage'));
        $this->assertSame('CGU 2027', $cgu->fresh()->titre);
    }

    // ---------- B4 : référencement ----------

    public function test_le_titre_google_d_une_page_fixe_se_regle_dans_le_bo()
    {
        $this->en('admin');
        $i = array_search('agences', array_keys(config('seo.pages')), true);
        $this->put('/bo-groupe-mo/seo', ['pages' => [$i => ['titre' => 'Nos 3 magasins', 'description' => 'Trois magasins en Isère et Savoie.']]])->assertRedirect();

        $this->get('/agences')->assertSee('<title>Groupe MO - Nos 3 magasins</title>', false)->assertSee('Trois magasins en Isère et Savoie.');
        $this->assertSame('Le Groupe MO', Seo::pages()['le-groupe']['titre']); // pages non touchées : valeur d'origine
    }

    // ---------- B5 : redirections ----------

    public function test_les_redirections_reprennent_le_htaccess_et_fonctionnent_par_prefixe()
    {
        $this->assertSame(240, Redirection::count());
        $this->en('editor'); // site privé hors production

        $this->get('/nos-produits')->assertOk(); // le catalogue n'est plus envoyé vers la boutique
        $this->get('/nos-produits/produit/jelt-graisse-bio+/x')->assertStatus(301)->assertRedirect('http://localhost/nos-produits/produit/jelt-graisse-bio-plus/x'); // par préfixe
        $this->get('/nos-produits/sika-sikaseal-145')->assertRedirect('https://shop.groupe-mo.fr/mortier/2158-sikaseal-145-gris-sac-de-25-kg-7612895112602.html');
        $this->get('/nos-marques/mandelli?x=1')->assertRedirect('http://localhost/nos-marques?x=1');
        $this->assertSame(1, Redirection::where('source', '/nos-marques/mandelli')->value('utilisations'));

        // le BO n'est jamais redirigé, même par une règle qui le viserait
        Redirection::forceCreate(['source' => '/bo-groupe-mo', 'cible' => '/']);
        Cache::forget(Redirections::CACHE);
        $this->get('/bo-groupe-mo/dashboard')->assertOk();

        $this->en('admin');
        $this->post('/bo-groupe-mo/redirections/add', ['source' => '/a', 'cible' => '/a/b'])->assertSessionHasErrors('cible'); // boucle
        $this->post('/bo-groupe-mo/redirections/add', ['source' => '/login', 'cible' => '/'])->assertSessionHasErrors('source');
        $this->post('/bo-groupe-mo/redirections/add', ['source' => '/promo-2025', 'cible' => '/actualites'])->assertRedirect();
        $this->get('/promo-2025')->assertRedirect('http://localhost/actualites');

        // élément supprimé sans adresse : « /actualites/ » redirigerait tous les articles, donc refusé
        Redirections::ajouter('/actualites/', '/actualites');
        $this->assertFalse(Redirection::where('source', '/actualites/')->exists());
    }

    // ---------- B6 : destinataires, purge, messages par service (S9), export ----------

    public function test_un_destinataire_saisi_dans_le_bo_remplace_le_env_et_previent_le_super_admin()
    {
        config(['mail.default' => 'array']);
        $super = $this->compte('super');
        $this->en('admin');
        $this->put('/bo-groupe-mo/destinataires', ['groupemo__mails__sav_grenoble' => 'pas-un-email'])->assertSessionHasErrors();
        $this->put('/bo-groupe-mo/destinataires', ['groupemo__mails__sav_grenoble' => 'sav-38@example.com'])->assertRedirect();

        config(['groupemo.mails.sav_grenoble' => 'ancien@example.com']);
        Reglages::appliquer(); // fait à chaque requête par AppServiceProvider
        $this->assertSame('sav-38@example.com', config('groupemo.mails.sav_grenoble'));

        $alertes = app('mailer')->getSymfonyTransport()->messages()->filter(fn ($m) => array_key_exists($super->email, array_flip(array_map(fn ($a) => $a->getAddress(), $m->getOriginalMessage()->getTo()))));
        $this->assertCount(1, $alertes);
    }

    public function test_les_messages_sont_filtres_par_service_et_purges_apres_la_duree_de_conservation()
    {
        $commun = ['company' => 'Sté', 'gender' => 'M', 'lastname' => 'X', 'mobilePhone' => '06', 'agences' => 'Grenoble', 'subject' => 's'];
        $cv = ContactSave::forceCreate($commun + ['service' => 'Recrutement', 'firstname' => 'Cand', 'email' => 'c@example.com', 'message' => 'CV']);
        $devis = ContactSave::forceCreate($commun + ['service' => 'Commercial', 'firstname' => 'Client', 'email' => 'd@example.com', 'message' => '=HYPERLINK("http://x")']);

        $this->en('commerce');
        $this->get("/bo-groupe-mo/contactsaved/show/{$cv->id}")->assertNotFound();
        $this->get("/bo-groupe-mo/contactsaved/show/{$devis->id}")->assertOk();
        $csv = $this->get('/bo-groupe-mo/contactsaved/export')->assertOk()->streamedContent();
        $this->assertStringNotContainsString('Cand', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv); // formule neutralisée pour Excel

        $this->en('rh');
        $this->get("/bo-groupe-mo/contactsaved/show/{$cv->id}")->assertOk();
        $this->get("/bo-groupe-mo/contactsaved/show/{$devis->id}")->assertNotFound();

        config(['groupemo.conservation_mois' => 12]);
        $cv->forceFill(['created_at' => now()->subMonths(13)])->save();
        $this->assertSame(1, Purge::lancer()['messages']);
        $this->assertFalse(ContactSave::whereKey($cv->id)->exists());
        $this->assertTrue(ContactSave::whereKey($devis->id)->exists());
    }

    public function test_au_dela_de_3_accuses_par_jour_vers_une_adresse_le_message_passe_sans_accuse()
    {
        config(['mail.default' => 'array']);
        $this->en('editor');
        $champs = ['company' => 'T', 'firstname' => 'A', 'lastname' => 'B', 'gender' => 'M', 'email' => 'cible@example.com',
            'mobilePhone' => '06', 'agences' => 'Service Web', 'subject' => 'x', 'message' => 'y', 'debut' => encrypt(now()->subMinute()->timestamp)];
        foreach (range(1, 4) as $i) {
            $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.$i"])->postJson('/submit', $champs)->assertOk();
        }
        $accuses = app('mailer')->getSymfonyTransport()->messages()->filter(fn ($m) => $m->getOriginalMessage()->getSubject() === 'Groupe MO : message bien reçu');
        $this->assertCount(3, $accuses);
        $this->assertSame(4, ContactSave::count());

        $this->postJson('/submit', ['message' => str_repeat('a', 5001)] + $champs)->assertJsonValidationErrors('message'); // S1
    }

    // ---------- B7 : comptes, double authentification (S10) ----------

    public function test_invitation_desactivation_et_validation_des_fiches()
    {
        Notification::fake();
        $this->en('admin');
        $this->post('/bo-groupe-mo/user/add', ['name' => 'Léa', 'email' => 'lea@example.com', 'role' => config('groupemo.roles.admin')])->assertSessionHasErrors('role');
        $this->post('/bo-groupe-mo/user/add', ['name' => 'Léa', 'email' => 'lea@example.com', 'role' => config('groupemo.roles.rh')])->assertRedirect();
        $lea = User::where('email', 'lea@example.com')->first();
        Notification::assertSentTo($lea, ResetPassword::class); // elle choisit son mot de passe

        $this->post("/bo-groupe-mo/user/actif/{$lea->id}")->assertRedirect();
        $this->assertFalse($lea->fresh()->actif);
        auth()->logout();
        $lea->forceFill(['password' => bcrypt('secret-123')])->save();
        $this->post('/login', ['email' => 'lea@example.com', 'password' => 'secret-123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        // S5 : email en double refusé (était une erreur 500)
        $this->en('admin');
        $this->withSession(['auth.password_confirmed_at' => time()])
            ->put("/bo-groupe-mo/user/update/{$lea->id}", ['name' => 'Léa', 'email' => User::where('role', config('groupemo.roles.admin'))->value('email')])
            ->assertSessionHasErrors('email');
    }

    public function test_un_admin_doit_activer_la_double_authentification_puis_saisir_un_code()
    {
        config(['groupemo.deux_facteurs_obligatoire' => true]);
        $admin = $this->en('admin');
        $this->get('/bo-groupe-mo/dashboard')->assertRedirect(route('deux-facteurs-activer'));

        $this->get('/deux-facteurs/activer')->assertOk()->assertSee('clé de configuration');
        $secret = session('totp_en_attente');
        $this->post('/deux-facteurs/activer', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->post('/deux-facteurs/activer', ['code' => \App\Support\Totp::code($secret)])->assertRedirect();
        $this->assertNotNull($admin->fresh()->totp_active_le);
        $this->get('/bo-groupe-mo/dashboard')->assertOk();

        // nouvelle session : code demandé ; un code déjà utilisé est refusé
        $this->flushSession();
        $this->get('/bo-groupe-mo/dashboard')->assertRedirect(route('deux-facteurs'));
        $this->post('/deux-facteurs', ['code' => \App\Support\Totp::code($secret)])->assertSessionHasErrors('code');

        // un éditeur n'y est pas obligé
        $this->en('editor');
        $this->get('/bo-groupe-mo/dashboard')->assertOk();
    }

    public function test_la_double_authentification_est_au_choix_par_qr_code_et_se_desactive()
    {
        $admin = $this->en('admin'); // config par défaut : rien d'imposé
        $this->get('/bo-groupe-mo/dashboard')->assertOk()->assertSee('Double authentification');

        $this->get('/deux-facteurs/activer')->assertOk()->assertSee('id="qr-totp"', false)->assertSee('otpauth://', false)->assertSee('Plus tard');
        $secret = session('totp_en_attente');
        $this->post('/deux-facteurs/activer', ['code' => \App\Support\Totp::code($secret)]);
        $this->assertNotNull($admin->fresh()->totp_active_le);

        $this->get('/deux-facteurs/activer')->assertOk()->assertSee('Désactiver');
        $this->post('/deux-facteurs/desactiver', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->post('/deux-facteurs/desactiver', ['code' => \App\Support\Totp::code($secret, time() + 30)])->assertRedirect(route('dashboard'));
        $this->assertNull($admin->fresh()->totp_active_le);
    }

    public function test_totp_selon_les_vecteurs_de_la_rfc_6238()
    {
        $secret = \App\Support\Totp::base32('12345678901234567890');
        $this->assertSame('287082', \App\Support\Totp::code($secret, 59));
        $this->assertSame('081804', \App\Support\Totp::code($secret, 1111111109));
        $this->assertNotNull(\App\Support\Totp::verifier($secret, '287 082', 59 + 30)); // 30 s de décalage toléré
        $this->assertNull(\App\Support\Totp::verifier($secret, '287082', 59 + 90));
    }

    // ---------- B8 : historique et restauration ----------

    public function test_une_modification_et_une_suppression_se_restaurent_depuis_l_historique()
    {
        app(ActivityLogStatus::class)->enable();
        $this->en('admin');
        $this->put('/bo-groupe-mo/textes', ['appel__titre' => 'Version 1']);
        $this->put('/bo-groupe-mo/textes', ['appel__titre' => 'Version 2']);
        $modif = Activity::where('event', 'updated')->latest('id')->first();
        $this->get('/bo-groupe-mo/historique')->assertOk()->assertSee('Version 2');

        $this->post("/bo-groupe-mo/historique/restaurer/{$modif->id}")->assertRedirect();
        $this->assertSame('Version 1', Textes::tous()['appel.titre']);

        $this->put('/bo-groupe-mo/textes', ['appel__titre' => '']); // supprime la ligne (texte d'origine)
        $suppression = Activity::where('event', 'deleted')->latest('id')->first();
        $this->post("/bo-groupe-mo/historique/restaurer/{$suppression->id}")->assertRedirect();
        $this->assertSame('Version 1', Texte::where('cle', 'appel.titre')->value('valeur'));

        $this->en('editor');
        $this->get('/bo-groupe-mo/historique')->assertForbidden();
    }

    // ---------- B9 : réglages généraux ----------

    // R11 : date limite et salaire chiffré d'une offre, saisis dans le BO
    public function test_offre_date_limite_et_salaire_chiffre()
    {
        $this->en('admin');
        $champs = ['title' => 'Magasinier', 'agency' => 'Agence CMO', 'localisation' => 'Saint-Egrève (38)', 'abstract' => 'r', 'description' => 'd'];
        $this->post('/bo-groupe-mo/job-offer/add', $champs + ['salaire_min' => 2400, 'salaire_max' => 2100, 'salaire_periode' => 'MONTH'])
            ->assertSessionHasErrors('salaire_max');
        $this->post('/bo-groupe-mo/job-offer/add', $champs + ['date_limite' => '2027-01-31', 'salaire_min' => 2100, 'salaire_max' => '', 'salaire_periode' => 'MONTH'])
            ->assertRedirect();

        $offre = \App\Models\Job::firstOrFail();
        $this->assertSame(['2027-01-31', 2100, null, '2 100 € brut / mois'], [$offre->date_limite->toDateString(), $offre->salaire_min, $offre->salaire_max, $offre->salaire_chiffre]);
        $this->get("/bo-groupe-mo/job-offer/edit/{$offre->id}")->assertOk()->assertSee('value="2027-01-31"', false);
        $this->get("/bo-groupe-mo/job-offer/show/{$offre->id}")->assertOk()->assertSee('31 janvier 2027');
        $this->get('/bo-groupe-mo/job-offer/add')->assertOk()->assertSee('Date limite de candidature');
        $this->get('/bo-groupe-mo/job-offer/manage')->assertOk()->assertSee('2 100 € brut / mois');
    }

    public function test_maintenance_ferme_le_site_mais_pas_le_bo()
    {
        $this->en('admin');
        $this->post('/bo-groupe-mo/reglages/maintenance', ['activer' => 1])->assertRedirect();
        try {
            $this->get('/agences')->assertStatus(503)->assertSee('nous serons bientôt de retour', false);
            $this->get('/bo-groupe-mo/reglages')->assertOk()->assertSee('Rouvrir le site');
        } finally {
            $this->post('/bo-groupe-mo/reglages/maintenance', ['activer' => 0]);
        }
        $this->get('/agences')->assertOk();
    }

    // ---------- Troisième audit : derniers points (S2, S7, S10, S11) ----------

    public function test_le_formulaire_exige_le_jeton_de_la_page_et_un_delai_minimal()
    {
        config(['mail.default' => 'array']);
        $this->en('editor');
        $champs = ['company' => 'T', 'firstname' => 'A', 'lastname' => 'B', 'gender' => 'M', 'email' => 'v@example.com',
            'mobilePhone' => '06', 'agences' => 'Service Web', 'subject' => 'x', 'message' => 'y'];

        $this->assertStringContainsString('name="jeton-formulaire"', $this->get('/agences')->getContent());
        $this->postJson('/submit', $champs)->assertStatus(422);                                         // sans jeton
        $this->postJson('/submit', ['debut' => 'falsifie'] + $champs)->assertStatus(422);               // jeton forgé
        $this->postJson('/submit', ['debut' => encrypt(now()->timestamp)] + $champs)->assertOk();      // aussitôt : ignoré
        $this->assertSame(0, ContactSave::count());
        $this->postJson('/submit', ['debut' => encrypt(now()->subSeconds(5)->timestamp)] + $champs)->assertOk();
        $this->assertSame(1, ContactSave::count());
    }

    public function test_en_tetes_de_securite_session_chiffree_et_anciennes_routes_retirees()
    {
        $reponse = $this->get('/login');
        foreach (['X-Frame-Options' => 'SAMEORIGIN', 'X-Content-Type-Options' => 'nosniff', 'Referrer-Policy' => 'strict-origin-when-cross-origin'] as $nom => $valeur) {
            $reponse->assertHeader($nom, $valeur);
        }
        // F3 : CSP appliquée ; chaque <script> de la page porte le nonce de l'en-tête, aucun attribut on…= ne reste
        $csp = $reponse->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertMatchesRegularExpression("/script-src 'nonce-([A-Za-z0-9]+)' 'strict-dynamic'/", $csp);
        preg_match("/'nonce-([A-Za-z0-9]+)'/", $csp, $nonce);
        $this->en('editor'); // site privé hors production
        $page = $this->get('/agences')->getContent();
        preg_match("/'nonce-([A-Za-z0-9]+)'/", $this->get('/agences')->headers->get('Content-Security-Policy'), $autre);
        $this->assertNotSame($nonce[1], $autre[1]); // un nonce par requête
        preg_match_all('/<script\b[^>]*>/', $page, $balises);
        $this->assertNotEmpty($balises[0]);
        foreach ($balises[0] as $balise) {
            $this->assertMatchesRegularExpression('/\bnonce="[A-Za-z0-9]+"/', $balise);
        }
        $this->assertDoesNotMatchRegularExpression('/\son(click|submit|change|load|error)="/', $page);
        $reponse->assertHeaderMissing('Strict-Transport-Security'); // http en test
        $this->get('https://localhost/login')->assertHeader('Strict-Transport-Security', 'max-age=31536000');

        $this->assertTrue(config('session.encrypt'));
        $this->assertFileDoesNotExist(base_path('routes/admin-bo.php'));
    }
}
