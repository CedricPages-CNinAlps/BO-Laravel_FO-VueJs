<?php

/*
 * Référencement des pages fixes (Refonte-BO, lot B4 : SeoController, App\Support\Seo).
 * Valeurs de départ : titres de HomeController::PAGES et descriptions que posaient les composants Vue.
 * Titre affiché : « Groupe MO - <titre> ». Le chemin '' est l'accueil ; sa description sert aussi par défaut.
 * Articles, marques et produits gardent leurs propres titre et description (saisis dans leur fiche).
 */
$d = "Bienvenue sur le site du Groupe MO, retrouvez nos produits d'outillage et matériel pour les professionnels du BTP, nos agences CMO DMO sur la région Auvergne-Rhône-Alpes, notre actualité, notre histoire,  et comment nous contacter pour venir prendre un café !";

return [
    'pages' => [
        '' => ['libelle' => 'Accueil', 'titre' => 'Accueil', 'description' => $d],
        'le-groupe' => ['libelle' => 'Le groupe', 'titre' => 'Le Groupe MO', 'description' => "Retrouvez l'histoire de la création du Groupe MO, avec ses activités, ses équipes et ses agences CMO DMO"],
        'actualites' => ['libelle' => 'Actualités', 'titre' => 'Notre actualité', 'description' => "Retrouvez l'actualité du Groupe MO et de ses agences CMO DMO sur cette page"],
        'agences' => ['libelle' => 'Agences', 'titre' => 'Nos agences', 'description' => "Retrouvez les agences commerciales CMO DMO du Groupe MO sur la région Auvergne-Rhône-Alpes, pour venir acheter les produits d'outillage et matériel pour les professionnels du BTP qu'il vous faut."],
        'nos-produits' => ['libelle' => 'Catalogue', 'titre' => 'Catalogue', 'description' => 'Retrouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences CMO DMO du Groupe MO'],
        'nos-marques' => ['libelle' => 'Nos marques', 'titre' => 'Nos marques', 'description' => 'Retrouvez nos marques de produits et promotions du moment dans notre catalogue de marques les plus demandées au sein des agences du Groupe MO'],
        'nous-rejoindre' => ['libelle' => 'Recrutement', 'titre' => 'Recrutement', 'description' => "Retrouvez nos offres d'emplois au sein des agences du Groupe MO"],
        'contact-prenons-un-cafe' => ['libelle' => 'Contact', 'titre' => 'Nous contacter', 'description' => "Contacter nous pour venir prendre un café dans l'une de nos agences CMO DMO et nous vous aiderons à répondre à vos besoins avec la force du Groupe MO"],
        'ouverture-compte-professionnel' => ['libelle' => 'Ouverture de compte pro', 'titre' => 'Ouverture de compte professionnel', 'description' => "Contacter nous pour venir prendre un café dans l'une de nos agences CMO DMO et nous vous aiderons à répondre à vos besoins avec la force du Groupe MO"],
        'conditions-generales-utilisation' => ['libelle' => 'CGU', 'titre' => 'CGU', 'description' => "Bienvenue sur le site du Groupe MO, retrouvez nos conditions générales d'utilisation du site."],
        'conditions-generales-ventes-professionnels' => ['libelle' => 'CGV professionnels', 'titre' => 'CGV aux Professionnels', 'description' => 'Bienvenue sur le site du Groupe MO, retrouvez nos conditions générales de ventes aux professionnnels au sein des agences CMO/DMO du Groupe MO.'],
        'conditions-generales-ventes-consommateurs' => ['libelle' => 'CGV consommateurs', 'titre' => 'CGV aux Consommateurs', 'description' => 'Bienvenue sur le site du Groupe MO, retrouvez nos conditions générales de ventes aux consommateurs non professionnels au sein des agences CMO/DMO du Groupe MO.'],
    ],
];
