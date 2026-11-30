<?php

/*
 * Menu latéral du BO (Refonte-BO, lot B0), affiché par layouts/app.blade.php via App\Support\Droits::menu().
 * Chaque entrée n'est visible que si le rôle a le droit « action » (read par défaut) sur « module » dans
 * config('groupemo.permissions') : le menu et les routes suivent la même matrice.
 * Les contenus demandent « write », comme l'ancien menu : un compte en lecture seule ne voit pas les écrans d'édition.
 */
$e = fn (string $libelle, string $route, string $module, string $icone, string $action = 'read') => compact('libelle', 'route', 'module', 'icone', 'action');

return [
    'menu' => [
        '' => [
            $e('Tableau de bord', 'dashboard', 'dashboard', 'maison'),
        ],
        'Contenus' => [
            $e("Page d'accueil", 'homepage-manage', 'home-page', 'maison', 'write'),
            $e('Textes des pages', 'textes-edit', 'textes', 'texte', 'write'),
            $e('Actualités', 'posts-manage', 'posts', 'doc', 'write'),
            $e('Activités', 'activity-manage', 'activity', 'doc', 'write'),
            $e('Piliers', 'pillars-manage', 'pillar', 'doc', 'write'),
            $e('Contenus', 'contents-manage', 'content', 'doc', 'write'),
            $e('Bandeaux de page', 'jumbotrons-manage', 'jumbotron', 'image', 'write'),
        ],
        'Catalogue' => [
            $e('Marques', 'brands-manage', 'brand', 'etiquette', 'write'),
            $e('Produits', 'products-manage', 'product', 'etiquette', 'write'),
        ],
        'Agences' => [
            $e('Agences et horaires', 'agence-manage', 'agence', 'lieu', 'write'),
            $e('Chantiers', 'chantiers-manage', 'chantier', 'lieu', 'write'),
        ],
        'Médiathèque' => [
            $e('Images', 'pictures.index', 'pictures', 'image', 'write'),
            $e('Vidéos', 'videos.index', 'videos', 'video', 'write'),
        ],
        'Recrutement' => [
            $e("Offres d'emploi", 'jobs-manage', 'job-offer', 'mallette', 'write'),
            $e('Équipes', 'teams-manage', 'team', 'gens', 'write'),
            $e('Employés', 'employees-manage', 'employee', 'gens', 'write'),
        ],
        'Messages' => [
            $e('Messages reçus', 'archives-manage', 'contactsaved', 'courrier'),
            $e('Motifs de contact', 'servicescontacts-manage', 'servicescontacts', 'liste'),
        ],
        'Site' => [
            $e('Menu', 'header-manage', 'header', 'liste'),
            $e('Pied de page', 'footer-manage', 'footer', 'liste'),
            $e('Pages légales', 'legales-manage', 'legales', 'doc'),
            $e('Référencement', 'seo-edit', 'seo', 'loupe'),
            $e('Contrôle SEO', 'seo-controle', 'seo', 'loupe'),
            $e('Redirections', 'redirections-manage', 'redirections', 'fleche'),
            $e('Formulaires et destinataires', 'destinataires-edit', 'destinataires', 'courrier'),
            $e('Charte graphique', 'design-edit', 'design', 'palette'),
            $e('Réglages généraux', 'reglages-edit', 'reglages', 'reglage'),
        ],
        'Comptes' => [
            $e('Utilisateurs', 'users-manage', 'user', 'gens'),
            $e('Historique', 'historique', 'historique', 'horloge'),
        ],
    ],

    // Liens externes de l'en-tête, réservés au super admin et à l'admin (repris de l'ancien en-tête).
    'liens' => [
        'production' => [
            'MO-Shop' => 'https://shop.groupe-mo.fr/',
            'MO-Shop BO' => 'https://shop.groupe-mo.fr/ruuhaimyzvyjg7iz/index.php',
            'Statistiques (Matomo)' => 'https://matomo.groupe-mo.fr/',
            'QR codes' => 'https://login.qr-code-generator.com/?lang=fr',
        ],
        'preprod' => [
            'MO-Shop préprod' => 'https://preprod-shop.groupe-mo.fr/fr/',
            'MO-Shop BO préprod' => 'https://www.preprod-shop.groupe-mo.fr/wuhkymuyuu023cye',
            'Statistiques (Matomo)' => 'https://matomo.groupe-mo.fr/',
            'QR codes' => 'https://login.qr-code-generator.com/?lang=fr',
        ],
    ],
];
