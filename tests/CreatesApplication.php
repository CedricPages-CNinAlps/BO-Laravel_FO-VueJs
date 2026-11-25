<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Garde-fou : avec une configuration en cache (php artisan config:cache), Laravel ignore phpunit.xml
        // et RefreshDatabase viderait la vraie base (arrivé le 2026-11-25). Les tests ne tournent que sur SQLite en mémoire.
        $connexion = $app['config']->get('database.default');
        if ($connexion !== 'sqlite' || $app['config']->get("database.connections.$connexion.database") !== ':memory:') {
            throw new \RuntimeException('Tests arrêtés : la base visée n\'est pas SQLite en mémoire (configuration en cache ?). '
                . 'Lancer « php artisan config:clear » puis relancer les tests.');
        }

        return $app;
    }
}
