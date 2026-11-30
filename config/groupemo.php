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

    // D5 : site public réservé aux comptes connectés (preprod, local). Fermé partout sauf en production,
    // pour qu'une preprod mal configurée ne s'ouvre pas aux moteurs de recherche. SITE_PRIVE force l'un ou l'autre.
    'site_prive' => (bool) env('SITE_PRIVE', env('APP_ENV') !== 'production'),

    // R7 : true ajoute « Disallow: / » pour les robots d'entraînement des IA (GPTBot, ClaudeBot, Google-Extended…) ;
    // les robots de recherche (OAI-SearchBot, Claude-SearchBot, PerplexityBot) et Google Search ne sont pas concernés.
    'robots_ia_entrainement_bloques' => (bool) env('ROBOTS_IA_ENTRAINEMENT_BLOQUES', false),

    // C5 : lus ici et non par env() dans le code, sinon ils valent null dès que la prod lance config:cache.
    'agences' => [
        'groupe'     => env('VAR_GLOB_GROUPE'),
        'grenoble'   => env('VAR_GLOB_GRENOBLE'),
        'chambery'   => env('VAR_GLOB_CHAMBERY'),
        'nord_isere' => env('VAR_GLOB_NORD_ISERE'),
        'web'        => env('VAR_GLOB_WEB'),
    ],

    'mails' => [
        'web'                        => env('VAR_MAIL_WEB'),
        'rh'                         => env('VAR_MAIL_RH'),
        'commerce_grenoble'          => env('VAR_MAIL_COMMERCE_GRENOBLE'),
        'sav_grenoble'               => env('VAR_MAIL_SAV_GRENOBLE'),
        'administratif_grenoble'     => env('VAR_MAIL_ADMINISTRATIF_GRENOBLE'),
        'commerce_chambery'          => env('VAR_MAIL_COMMERCE_CHAMBERY'),
        'sav_chambery'               => env('VAR_MAIL_SAV_CHAMBERY'),
        'administratif_chambery'     => env('VAR_MAIL_ADMINISTRATIF_CHAMBERY'),
        'commerce_nord_isere'        => env('VAR_MAIL_COMMERCE_NORD_ISERE'),
        'administratif_nord_isere'   => env('VAR_MAIL_ADMINISTRATIF_NORD_ISERE'),
    ],

    // Refonte-BO (B6, B9) : valeurs par défaut, modifiables dans le BO (App\Support\Reglages, config/reglages.php).
    'deux_facteurs_obligatoire' => (bool) env('DEUX_FACTEURS_OBLIGATOIRE', false), // S10 : au choix de chacun ; true l'impose au super admin et à l'admin
    'conservation_mois' => 24, // messages reçus et pièces jointes supprimés après ce délai (S4, RGPD)
    'matomo' => ['id' => 3, 'id_preprod' => 5],
    'google_analytics' => 'G-DVYWJZ1TY5',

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
        'textes'     => $contenu, // textes des pages (Refonte-BO, B2)
        'jumbotron'  => $contenu,
        'limits'     => $contenu,
        'pillar'     => $contenu,
        'posts'      => $contenu,
        'product'    => $contenu,
        'videos'     => $contenu,
        'pictures'   => ['read' => $all, 'write' => $saeh, 'delete' => $sah],
        // Envoi d'images dans l'éditeur des contenus (articles, produits, marques, activités, piliers, contenus).
        'attachments' => ['write' => $sae],

        // Recrutement
        'team'       => ['read' => $all, 'write' => $saeh, 'delete' => $sah],
        'employee'   => ['read' => $all, 'write' => $saeh, 'delete' => $sah],
        'job-offer'  => ['read' => $all, 'write' => $saeh, 'delete' => $sah],

        // Structure du site
        'header'         => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'footer'         => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'footer-logo'    => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'footer-network' => ['read' => $sa, 'write' => $sa, 'delete' => $sa],
        'historique'     => ['read' => $sa, 'write' => $sa],                    // historique et restauration (B8)
        'destinataires'  => ['read' => $sa, 'write' => $sa],                    // destinataires des formulaires (B6)
        'reglages'       => ['read' => $sa, 'write' => $sa],                    // réglages généraux (B9)
        'redirections'   => ['read' => $sa, 'write' => $sa, 'delete' => $sa],  // redirections 301 (Refonte-BO, B5)
        'seo'            => ['read' => $sa, 'write' => $sa],                    // référencement (Refonte-BO, B4)
        'legales'        => ['read' => $sa, 'write' => $sa],                    // pages légales (Refonte-BO, B3)
        'design'         => ['read' => $sa, 'write' => $sa, 'delete' => $sa], // charte graphique (delete = retour à la charte)

        // Contacts
        'servicescontacts' => ['read' => ['super', 'admin', 'commerce'], 'write' => $sa, 'delete' => $sa],
        // write = save-form, appelé par le formulaire public ; il n'enregistre rien (code commenté).
        'contactsaved'     => ['read' => ['super', 'admin', 'commerce', 'rh'], 'write' => $all, 'delete' => $sa],

        // Utilisateurs. self = « mes informations » : ouvert à tous, le contrôleur vérifie qu'il s'agit bien de soi.
        'user'       => ['read' => $sa, 'write' => $sa, 'delete' => $sa, 'self' => $all],
    ],
];
