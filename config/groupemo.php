<?php

// Les valeurs par défaut reprennent celles des .env : USER_RH manquait dans tous les .env existants.
$roles = [
    'super'    => env('USER_SUPER', 'superAdmin'),
    'admin'    => env('USER_ADMIN', 'admin'),
    'editor'   => env('USER_EDITOR', 'editor'),
    'commerce' => env('USER_COMMERCE', 'commerce'),
    'reader'   => env('USER_READER', 'reader'),
    'rh'       => env('USER_RH', 'rh'),
];

// Raccourcis pour la matrice ci-dessous.
$all = '*';
$sa = ['super', 'admin'];
$sae = ['super', 'admin', 'editor'];
$saeh = ['super', 'admin', 'editor', 'rh'];
$sah = ['super', 'admin', 'rh'];

$contenu = ['read' => $all, 'write' => $sae, 'delete' => $sa];

return [

    'roles' => $roles,

    /*
     * C4 : droits du back-office, appliqués par le middleware CheckBackOfficeRole.
     * Clé = 1er segment après /bo-groupe-mo/. Une route dont le module est absent ici est refusée (403).
     * read = GET (hors formulaires), write = formulaires, ajouts, modifications, delete = DELETE.
     * Matrice tirée des vues et du menu (layouts/app.blade.php) au 2026-11-23.
     */
    'permissions' => [
        ''           => ['read' => $all],
        'dashboard'  => ['read' => $all],

        // Contenus du site
        'activity'   => $contenu,
        'agence'     => $contenu,
        'brand'      => $contenu,
        'chantier'   => $contenu,
        'content'    => $contenu,
        'home-page'  => $contenu,
        'jumbotron'  => $contenu,
        'limits'     => $contenu,
        'pillar'     => $contenu,
        'posts'      => $contenu,
        'product'    => $contenu,
        'videos'     => $contenu,
        'pictures'   => ['read' => $all, 'write' => $saeh, 'delete' => $sah],

        // Recrutement
        'team'       => ['read' => $all, 'write' => $saeh, 'delete' => $sah],
        'employee'   => ['read' => $all, 'write' => $saeh, 'delete' => $sah],
        'job-offer'  => ['read' => $all, 'write' => $saeh, 'delete' => $sah],

        // Structure du site
        'header'         => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'footer'         => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'footer-logo'    => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'footer-network' => ['read' => $sa, 'write' => $sa, 'delete' => $sa],

        // Contacts
        'servicescontacts' => ['read' => ['super', 'admin', 'commerce'], 'write' => $sa, 'delete' => $sa],
        // write = save-form, appelé par le formulaire public ; il n'enregistre rien (code commenté).
        'contactsaved'     => ['read' => ['super', 'admin', 'commerce', 'rh'], 'write' => $all, 'delete' => $sa],

        // Utilisateurs. self = « mes informations » : ouvert à tous, le contrôleur vérifie qu'il s'agit bien de soi.
        'user'       => ['read' => $sa, 'write' => $sa, 'delete' => $sa, 'self' => $all],
    ],
];
