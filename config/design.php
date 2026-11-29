<?php

/*
 * Réglages de design modifiables dans le BO (onglet « Charte graphique », DesignController).
 * Valeurs par défaut = charte graphique du Groupe MO (CharteGraphique.pdf, typographie « web » : Fira Sans).
 * Chaque réglage devient une variable CSS de resources/css/tokens.css (App\Support\Design::css()).
 * type : couleur (#rrggbb), taille (px entre min et max), police (clé de « polices »), graisse, oui_non.
 */
return [
    'polices' => [
        'fira'     => ['nom' => 'Fira Sans (charte web)', 'pile' => "'Fira Sans', 'Segoe UI', system-ui, sans-serif"],
        'jakarta'  => ['nom' => 'Plus Jakarta Sans', 'pile' => "'Plus Jakarta Sans Variable', 'Segoe UI', system-ui, sans-serif"],
        'trebuchet' => ['nom' => 'Trebuchet MS (charte fichiers)', 'pile' => "'Trebuchet MS', 'Segoe UI', sans-serif"],
        'systeme'  => ['nom' => 'Police du système', 'pile' => "system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"],
    ],

    'groupes' => [
        'Polices' => [
            'police_titres' => ['libelle' => 'Police des titres', 'type' => 'police', 'defaut' => 'fira'],
            'police_texte'  => ['libelle' => 'Police des textes', 'type' => 'police', 'defaut' => 'fira'],
        ],
        'Tailles des textes' => [
            'taille_h1'         => ['libelle' => 'Titre principal (H1)', 'type' => 'taille', 'defaut' => 96, 'min' => 32, 'max' => 120, 'aide' => 'Taille sur grand écran ; réduite automatiquement sur mobile.'],
            'taille_h2'         => ['libelle' => 'Titre de section (H2)', 'type' => 'taille', 'defaut' => 40, 'min' => 20, 'max' => 72, 'aide' => 'Réduite automatiquement sur mobile.'],
            'taille_h3'         => ['libelle' => 'Titre de bloc (H3)', 'type' => 'taille', 'defaut' => 24, 'min' => 16, 'max' => 40],
            'taille_sous_titre' => ['libelle' => 'Sous-titre, chapeau', 'type' => 'taille', 'defaut' => 16, 'min' => 12, 'max' => 28],
            'taille_texte'      => ['libelle' => 'Texte courant', 'type' => 'taille', 'defaut' => 18, 'min' => 14, 'max' => 22],
            'graisse_titres'    => ['libelle' => 'Épaisseur des titres', 'type' => 'graisse', 'defaut' => 700],
            'h2_majuscules'     => ['libelle' => 'Titres de section (H2) en majuscules', 'type' => 'oui_non', 'defaut' => true],
        ],
        'Couleurs' => [
            'couleur_titres'       => ['libelle' => 'Titres', 'type' => 'couleur', 'defaut' => '#079e39'],
            'couleur_texte'        => ['libelle' => 'Texte courant', 'type' => 'couleur', 'defaut' => '#373838', 'aide' => 'Charte : #050606 à 80 %.'],
            'couleur_texte_2'      => ['libelle' => 'Texte secondaire', 'type' => 'couleur', 'defaut' => '#757575'],
            'couleur_liens'        => ['libelle' => 'Liens, sur-titres, puces', 'type' => 'couleur', 'defaut' => '#079e39'],
            'couleur_fond_sombre'  => ['libelle' => 'Fond sombre (en-tête, bandeaux, pied de page)', 'type' => 'couleur', 'defaut' => '#093551'],
            'couleur_fond_alterne' => ['libelle' => 'Fond des sections alternées', 'type' => 'couleur', 'defaut' => '#eef1f1'],
            'couleur_accent_1'     => ['libelle' => 'Accent jaune (badges, survols sur fond sombre)', 'type' => 'couleur', 'defaut' => '#ffd51a'],
            'couleur_accent_2'     => ['libelle' => 'Accent rouge (alertes, décor)', 'type' => 'couleur', 'defaut' => '#e63b11'],
        ],
        'Boutons' => [
            'bouton_fond'       => ['libelle' => 'Fond des boutons', 'type' => 'couleur', 'defaut' => '#079e39'],
            'bouton_texte'      => ['libelle' => 'Texte des boutons', 'type' => 'couleur', 'defaut' => '#ffffff'],
            'bouton_arrondi'    => ['libelle' => 'Arrondi des angles', 'type' => 'taille', 'defaut' => 999, 'min' => 0, 'max' => 999, 'aide' => '0 = angles droits, 999 = pilule.'],
            'bouton_majuscules' => ['libelle' => 'Texte des boutons en majuscules', 'type' => 'oui_non', 'defaut' => false],
        ],
    ],
];
