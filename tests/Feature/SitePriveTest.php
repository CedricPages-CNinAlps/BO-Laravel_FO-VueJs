<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * D5 : un seul routes/web.php. Le site public est fermé (connexion obligatoire) partout sauf en production.
 */
class SitePriveTest extends TestCase
{
    private array $saved = [];

    /** Relance l'application avec des variables d'environnement données (les routes sont lues au démarrage). */
    private function bootWith(array $vars): void
    {
        foreach ($vars as $k => $v) {
            $this->saved[$k] = $_SERVER[$k] ?? null;
            $_SERVER[$k] = $_ENV[$k] = $v;
            putenv("$k=$v");
        }
        $this->refreshApplication();
        Schema::create('pillars', function ($t) {
            $t->id();
            $t->string('visibility')->nullable();
            $t->timestamps();
        });
    }

    protected function tearDown(): void
    {
        foreach ($this->saved as $k => $v) {
            if ($v === null) {
                unset($_SERVER[$k], $_ENV[$k]);
                putenv($k);
            } else {
                $_SERVER[$k] = $_ENV[$k] = $v;
                putenv("$k=$v");
            }
        }
        parent::tearDown();
    }

    public function test_hors_production_le_site_public_demande_une_connexion()
    {
        $this->bootWith(['APP_ENV' => 'local']);

        $this->assertTrue(config('groupemo.site_prive'));
        $this->getJson('/data/pillarsList')->assertUnauthorized();
    }

    public function test_en_production_le_site_public_est_ouvert()
    {
        $this->bootWith(['APP_ENV' => 'production']);

        $this->assertFalse(config('groupemo.site_prive'));
        $this->getJson('/data/pillarsList')->assertOk();
    }

    public function test_site_prive_force_la_fermeture_meme_en_production()
    {
        $this->bootWith(['APP_ENV' => 'production', 'SITE_PRIVE' => 'true']);

        $this->getJson('/data/pillarsList')->assertUnauthorized();
    }
}
