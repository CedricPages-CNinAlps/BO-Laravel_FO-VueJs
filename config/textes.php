<?php

/*
 * Textes des pages modifiables dans le BO (Refonte-BO, lot B2 : TexteController, App\Support\Textes).
 * « defaut » = texte du site avant B2 : un champ vidé dans le BO revient à cette valeur.
 * type : ligne (255 car.), paragraphe (1000 car.), nombre. {n} est remplacé par un nombre calculé (agences, marques).
 * Le site les lit dans window.textesSite (home.blade.php), via $texte('cle') dans les composants Vue.
 */
$l = fn (string $libelle, string $defaut) => ['libelle' => $libelle, 'defaut' => $defaut, 'type' => 'ligne'];
$p = fn (string $libelle, string $defaut) => ['libelle' => $libelle, 'defaut' => $defaut, 'type' => 'paragraphe'];
$n = fn (string $libelle, int $defaut) => ['libelle' => $libelle, 'defaut' => (string) $defaut, 'type' => 'nombre'];

return [
    'Accueil' => [
        'Haut de page' => [
            'accueil.heros.chapeau' => $p('Chapeau (si le bandeau de la page 1 n\'en a pas)', 'Outillage, matériel et conseils pour les professionnels du BTP en Auvergne-Rhône-Alpes. Depuis près de 30 ans, on fait avancer vos chantiers.'),
            'accueil.heros.pastille1_fort' => $l('Pastille 1 : mot en gras', 'Livraison'),
            'accueil.heros.pastille1' => $l('Pastille 1 : suite', 'sur vos chantiers'),
            'accueil.heros.pastille2_fort' => $l('Pastille 2 : mot en gras', '+30 000'),
            'accueil.heros.pastille2' => $l('Pastille 2 : suite', 'cafés partagés'),
        ],
        'Nos services' => [
            'accueil.services.sur' => $l('Sur-titre', 'Nos services'),
            'accueil.services.titre' => $l('Titre', "Tout ce qu'il faut pour que le chantier avance"),
            'accueil.services.chapeau' => $p('Chapeau', "Des services pensés pour les contraintes des professionnels du bâtiment, du conseil au comptoir jusqu'à la livraison sur site."),
        ],
        'Nos valeurs' => [
            'accueil.valeurs.sur' => $l('Sur-titre', 'Nos valeurs'),
            'accueil.valeurs.titre' => $l('Titre', 'La conciergerie dont rêvent les bâtisseurs'),
            'accueil.valeurs.chapeau' => $p('Chapeau', 'Nous souhaitons accompagner les professionnels de la construction selon plusieurs piliers.'),
        ],
        'Catégories produits' => [
            'accueil.categories.sur' => $l('Sur-titre', 'Le MO Shop'),
            'accueil.categories.titre' => $l('Titre', 'Nos principales catégories produits'),
            'accueil.categories.chapeau' => $p('Chapeau', "Retrouvez toutes nos références en ligne, ou en magasin autour d'un café."),
        ],
        'Offres du moment' => [
            'accueil.offres.sur' => $l('Sur-titre', 'Sélectionnés pour vous'),
            'accueil.offres.titre' => $l('Titre', 'Les offres du moment'),
        ],
        'Chiffres clés' => [
            'accueil.chiffres.sur' => $l('Sur-titre', 'Nos chiffres clés'),
            'accueil.chiffres.titre' => $l('Titre', 'Une maison de bâtisseurs, à taille humaine'),
            'accueil.chiffres.agences' => $l('Libellé du nombre d\'agences (calculé)', 'agences, dont une en ligne'),
            'accueil.chiffres.1.valeur' => $n('Chiffre 1 : valeur', 25),
            'accueil.chiffres.1.libelle' => $l('Chiffre 1 : libellé (vide = masqué)', 'équipiers à votre écoute'),
            'accueil.chiffres.2.valeur' => $n('Chiffre 2 : valeur (affichée avec « + »)', 30000),
            'accueil.chiffres.2.libelle' => $l('Chiffre 2 : libellé', 'cafés partagés avec nos clients'),
            'accueil.chiffres.3.valeur' => $n('Chiffre 3 : valeur (affichée avec « + »)', 18000),
            'accueil.chiffres.3.libelle' => $l('Chiffre 3 : libellé', 'références en magasin'),
            'accueil.chiffres.4.valeur' => $n('Chiffre 4 : valeur (affichée avec « + »)', 2500),
            'accueil.chiffres.4.libelle' => $l('Chiffre 4 : libellé', 'clients ravis'),
            'accueil.chiffres.5.valeur' => $n('Chiffre 5 : valeur (affichée avec « + »)', 126),
            'accueil.chiffres.5.libelle' => $l('Chiffre 5 : libellé', 'métiers accompagnés'),
            'accueil.chiffres.6.valeur' => $n('Chiffre 6 : valeur', 330),
            'accueil.chiffres.6.libelle' => $l('Chiffre 6 : libellé', 'fabricants partenaires'),
            'accueil.chiffres.7.valeur' => $n('Chiffre 7 : valeur (affichée avec « + »)', 2000),
            'accueil.chiffres.7.libelle' => $l('Chiffre 7 : libellé', 'réparations par an'),
        ],
        'Marques partenaires' => [
            'accueil.marques.sur' => $l('Sur-titre', 'Nos marques partenaires'),
            'accueil.marques.titre' => $l('Titre', 'Des fabricants de confiance'),
        ],
        'Actualités' => [
            'accueil.actualites.sur' => $l('Sur-titre', 'Dernières actualités'),
            'accueil.actualites.titre' => $l('Titre', 'La vie du groupe'),
            'accueil.actualites.lien' => $l('Lien vers toutes les actualités', 'Toutes les actualités →'),
        ],
        'Carte' => [
            'accueil.carte.sur' => $l('Sur-titre', 'Sur le terrain'),
            'accueil.carte.titre' => $l('Titre', 'Un ancrage local pour un service durable'),
            'accueil.carte.chapeau' => $p('Chapeau', 'Nos magasins et les chantiers soutenus par nos équipes.'),
        ],
    ],
    'Appel « Prenons un café »' => [
        'Bas de l\'accueil, du groupe et des articles' => [
            'appel.titre' => $l('Titre', 'Un projet ? Prenons un café.'),
            'appel.texte' => $p('Texte', 'Une question sur un produit, un devis, une ouverture de compte pro : nos équipes vous répondent rapidement.'),
            'appel.bouton1' => $l('Bouton principal', 'Nous contacter'),
            'appel.bouton2' => $l('Bouton secondaire', 'Ouvrir un compte pro'),
        ],
    ],
    'Le groupe' => [
        'Bandeau' => [
            'groupe.sur' => $l('Sur-titre du bandeau', 'Qui sommes-nous'),
        ],
        'Notre équipe' => [
            'groupe.equipe.sur' => $l('Sur-titre', 'Notre équipe'),
            'groupe.equipe.titre' => $l('Titre', 'Des visages derrière le comptoir'),
        ],
    ],
    'Agences' => [
        'Bandeau' => [
            'agences.sur' => $l('Sur-titre du bandeau', 'Nos agences'),
        ],
        'Liste des agences' => [
            'agences.liste.sur' => $l('Sur-titre', 'Nos agences'),
            'agences.liste.titre' => $l('Titre (plusieurs magasins ; {n} = nombre)', '{n} magasins en Rhône-Alpes, une même équipe'),
            'agences.liste.titre_un' => $l('Titre (un seul magasin)', 'Notre magasin en Rhône-Alpes'),
        ],
        'Horaires' => [
            'agences.horaires.sur' => $l('Sur-titre', 'Horaires et contact'),
            'agences.horaires.titre' => $l('Titre', 'Venez nous voir, ou commandez en ligne'),
        ],
    ],
    'Catalogue et marques' => [
        'Bandeaux' => [
            'catalogue.sur' => $l('Sur-titre du bandeau Catalogue', 'Catalogue'),
            'marques.sur' => $l('Sur-titre du bandeau Nos marques', 'Nos marques'),
        ],
        'Cahiers' => [
            'catalogue.cahiers.sur' => $l('Sur-titre', 'À feuilleter'),
            'catalogue.cahiers.titre' => $l('Titre', 'Les cahiers du Groupe MO'),
            'catalogue.cahiers.chapeau' => $p('Chapeau', 'Cliquez sur un cahier pour le lire en entier.'),
        ],
        'Liste des marques' => [
            'marques.liste.sur' => $l('Sur-titre', 'Nos marques'),
            'marques.liste.titre' => $l('Titre ({n} = nombre de marques)', '{n} marques de confiance'),
        ],
        'Fiche produit' => [
            'produit.complement' => $l('Titre du détail', 'Informations complémentaires'),
        ],
    ],
    'Actualités' => [
        'Bandeau' => [
            'actualites.sur' => $l('Sur-titre du bandeau', 'Actualités'),
        ],
    ],
    'Recrutement' => [
        'Bandeau' => [
            'recrutement.sur' => $l('Sur-titre du bandeau', 'Nous rejoindre'),
        ],
        'Offres' => [
            'recrutement.offres.sur' => $l('Sur-titre', 'Recrutement'),
            'recrutement.offres.titre' => $l('Titre', "Nos offres d'emploi"),
            'recrutement.offres.aucune' => $p('Texte quand aucune offre n\'est en ligne', 'Aucune offre en ce moment : la candidature spontanée reste ouverte.'),
        ],
    ],
    'Contact' => [
        'Bandeaux' => [
            'contact.sur' => $l('Sur-titre des bandeaux Contact et Compte pro', 'Contact'),
        ],
        'Mention RGPD des formulaires' => [
            'formulaires.rgpd' => $p("Texte après « CGU (Conditions Générales d'Utilisation) : ». {destinataires} = agence et service choisis ; {duree} = durée de conservation (Formulaires et destinataires)",
                "Les informations recueillies sur ce formulaire sont transmises et enregistrées dans un fichier mail informatisé par Microsoft Mail pour contacter le Groupe MO. La base légale du traitement est pour objectif commercial, service après-vente ou administratif. Les données collectées seront communiquées aux seuls destinataires suivants : {destinataires}. Les données sont conservées pendant {duree} mois, puis supprimées. Vous pouvez accéder aux données vous concernant, les rectifier, demander leur effacement ou exercer votre droit à la limitation du traitement de vos données. Consultez le site cnil.fr pour plus d'informations sur vos droits. Pour exercer ces droits ou pour toute question sur le traitement de vos données dans ce dispositif, vous pouvez contacter le service chargé de l'exercice de ces droits dans les CGU."),
        ],
    ],
];
