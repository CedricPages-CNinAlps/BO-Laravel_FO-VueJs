<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * The URIs that should be reachable while maintenance mode is enabled.
     *
     * @var array<int, string>
     */
    // Refonte-BO (B9) : le mode maintenance ferme le site public, jamais le BO ni la connexion (pour pouvoir le rouvrir).
    protected $except = [
        'bo-groupe-mo', 'bo-groupe-mo/*', 'login', 'logout', 'build/*', 'assets/*', 'fonts/*',
    ];
}
