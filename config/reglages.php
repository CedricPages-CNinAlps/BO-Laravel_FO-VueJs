<?php

/*
 * Réglages modifiables dans le BO (Refonte-BO, B6 et B9 : ReglageController, App\Support\Reglages).
 * La clé de chaque réglage est la clé de configuration qu'il remplace : une valeur saisie prend le pas sur le .env,
 * un champ vidé rend la main au .env (ou à config/groupemo.php).
 * type : email, nombre (min, max), id (lettres, chiffres, tirets).
 */
$m = fn (string $libelle) => ['libelle' => $libelle, 'type' => 'email'];

return [
    // Site > Formulaires et destinataires (module « destinataires »)
    'destinataires' => [
        'Tous les messages' => [
            'groupemo.mails.web' => $m('Service web (reçoit tous les messages)'),
        ],
        'Agence de Grenoble' => [
            'groupemo.mails.commerce_grenoble' => $m('Commercial'),
            'groupemo.mails.sav_grenoble' => $m('SAV'),
            'groupemo.mails.administratif_grenoble' => $m('Administration'),
        ],
        'Agence de Chambéry' => [
            'groupemo.mails.commerce_chambery' => $m('Commercial'),
            'groupemo.mails.sav_chambery' => $m('SAV'),
            'groupemo.mails.administratif_chambery' => $m('Administration'),
        ],
        'Recrutement' => [
            'groupemo.mails.rh' => $m('Candidatures (toutes agences)'),
        ],
        'Messages reçus' => [
            'groupemo.conservation_mois' => ['libelle' => 'Durée de conservation des messages et pièces jointes (mois)', 'type' => 'nombre', 'min' => 1, 'max' => 120,
                'aide' => 'Au-delà, ils sont supprimés automatiquement (RGPD). La durée est citée dans la mention des formulaires.'],
        ],
    ],

    // Site > Réglages généraux (module « reglages »)
    'generaux' => [
        'Statistiques de visite' => [
            'groupemo.matomo.id' => ['libelle' => 'Identifiant Matomo du site', 'type' => 'nombre', 'min' => 1, 'max' => 9999],
            'groupemo.matomo.id_preprod' => ['libelle' => 'Identifiant Matomo de la préproduction', 'type' => 'nombre', 'min' => 1, 'max' => 9999],
            'groupemo.google_analytics' => ['libelle' => 'Identifiant Google Analytics (G-…)', 'type' => 'id'],
        ],
    ],
];
