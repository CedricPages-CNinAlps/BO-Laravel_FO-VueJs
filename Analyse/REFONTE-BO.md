# Proposition : refonte du back-office

Branche `Refonte-BO` (depuis `Refonte-Design`, 2026-11-29). Objectif : **tout ce qui se voit sur le site se modifie depuis le BO**, sans développeur, dans une interface claire et sûre.
Maquette : [maquette-bo/index.html](maquette-bo/index.html) (ouvrir dans un navigateur, aucune installation).

**État au 2026-11-29 : lots B0 à B9 mis en place** sur `Refonte-BO`, avec les options recommandées pour les 4 décisions (§5). Tests : `RefonteBoTest` (14). Mise en production : Analyse/Publication.md, § 5 « Refonte du BO ». Restes : voir § 6.

## 1. Ce que le BO ne permet pas aujourd'hui

Relevé dans le code le 2026-11-29.

| Ce qui se voit sur le site | Où c'est aujourd'hui | Qui peut le changer |
|---|---|---|
| ~30 titres, sur-titres et chapeaux de sections (« Une maison de bâtisseurs… », « Nos offres d'emploi »…) | En dur dans 20 composants Vue | Un développeur, avec un build |
| Chiffres clés de l'accueil (25 équipiers, 30 000 cafés, 18 000 références…) | `BlocCounter.vue` | Un développeur |
| CGU, CGV pros et consommateurs (≈ 490 lignes), leur date et leur PDF | 3 composants Vue + `public/cgv/` | Un développeur |
| Titre et description Google des pages fixes, description par défaut | `HomeController::PAGES` | Un développeur |
| 249 redirections d'anciennes adresses | `.htaccess` du serveur | Un développeur, par FTP |
| Destinataires des formulaires (par agence et par service), noms des agences | 23 variables du `.env` | L'hébergeur |
| Identifiants Matomo, bandeau cookies | `home.blade.php` | Un développeur |
| Création d'un compte, réinitialisation d'un mot de passe | Lien caché `user/{id}/register` ; pas de réinitialisation par un admin | En partie |
| Qui a modifié quoi, retour en arrière | Journal d'activité installé mais branché sur aucun modèle | Personne |
| Export des messages reçus, purge RGPD | Rien | Personne |

Et côté confort : 158 vues Blade, **548 styles en ligne**, deux frameworks CSS (Bootstrap et Tailwind), un menu horizontal de 15 entrées dont l'affichage est recodé rôle par rôle dans le layout, un tableau de bord qui ne montre que le rôle de l'utilisateur.

## 2. Principes

1. **Une seule interface** : barre latérale groupée par métier, mêmes écrans partout (liste → fiche → enregistrer), mêmes messages, même confirmation avant suppression.
2. **Le menu se construit depuis la matrice des droits** (`config('groupemo.permissions')`) : un rôle ne voit que ce qu'il peut faire, sans `@if` recopiés dans le layout.
3. **Tout texte affiché vient de la base**, avec la valeur actuelle comme valeur de départ : rien ne change à l'écran le jour de la mise en ligne.
4. **Rien d'irréversible** : historique de chaque modification, restauration de la version précédente, corbeille.
5. **On garde la pile actuelle** (Blade, Bootstrap 5, TinyMCE) et les composants `x-bo.*` : pas de nouveau framework à apprendre ni à maintenir.
6. Les points de sécurité du troisième audit qui touchent le BO (S5, S6, S9, S10, S11) sont traités dans les lots concernés.

## 3. Nouvelle organisation du menu

| Groupe | Écrans | Rôles |
|---|---|---|
| **Tableau de bord** | Indicateurs, raccourcis, dernières modifications | Tous |
| **Contenus** | Accueil (ordre et visibilité des sections), Textes des pages *(nouveau)*, Actualités, Activités, Piliers, Contenus, Bandeaux | Éditeur et + |
| **Catalogue** | Marques, Produits, Cahiers (catalogues) | Éditeur et + |
| **Agences** | Agences, horaires, chantiers | Éditeur et + |
| **Recrutement** | Offres, Équipes, Employés | RH, admin |
| **Médiathèque** | Images, Vidéos | Éditeur, RH et + |
| **Messages reçus** | Archives (filtrées par service, S9), export CSV *(nouveau)*, durée de conservation *(nouveau)* | Commercial, RH, admin |
| **Site** | Menu, Pied de page, Pages légales *(nouveau)*, Référencement *(nouveau)*, Redirections *(nouveau)*, Formulaires et destinataires *(nouveau)*, Charte graphique, Cookies et statistiques *(nouveau)* | Admin |
| **Comptes** | Utilisateurs, rôles (lecture de la matrice), historique *(nouveau)* | Admin |

## 4. Lots proposés

Temps de développement avec Claude (code et tests écrits par l'assistant, relus et vérifiés par toi en local), hors recette client et déploiement.

| Lot | Contenu | Temps |
|---|---|---|
| **B0. Socle** | Layout à barre latérale (menu tiré des droits), en-tête de page, fil d'Ariane, messages, confirmation ; composants `x-bo.liste`, `x-bo.fiche`, `x-bo.champ` ; une seule feuille de style (Bootstrap + `bo.css`, Tailwind retiré du BO). Les styles en ligne disparaissent module par module en passant aux composants. | 1 j |
| **B1. Tableau de bord** | Messages reçus sur 7 jours, offres en ligne, contenus hors ligne, dernières modifications, raccourcis selon le rôle. | 3 h |
| **B2. Textes des pages** | Table `textes` (clé, valeur, page) pré-remplie avec les ~30 titres et chapeaux et les chiffres clés ; écran groupé par page ; servis au site par une liste `/data/textesList` (valeur actuelle si vide). | 1 j |
| **B3. Pages légales** | CGU et CGV en base, éditeur TinyMCE, date d'effet, PDF téléversable ; les 3 composants Vue deviennent un seul. | 3 h |
| **B4. Référencement** | Titre et description Google par page fixe (remplace `HomeController::PAGES`), description par défaut, aperçu du résultat Google. | 3 h |
| **B5. Redirections** | Table + middleware 301, import des 249 règles du `.htaccess` ; redirection ajoutée d'office quand l'adresse d'un article, d'une marque ou d'un produit change. | 5 h |
| **B6. Formulaires et destinataires** | Adresses par agence et par service en base (remplace 23 variables `.env`, avec repli sur le `.env`) ; texte RGPD ; export CSV ; purge automatique (S4) ; limites du formulaire (S1, S2). | 5 h |
| **B7. Comptes** | Création, invitation par email, réinitialisation, désactivation ; validation des fiches (S5) ; mot de passe redemandé (S6) ; double authentification des admins (S10). | 6 h 30 |
| **B8. Historique** | Journal d'activité branché sur tous les contenus : qui, quoi, quand, avant/après ; « Restaurer cette version » ; corbeille pour les suppressions. | 4 h |
| **B9. Réglages généraux** | Coordonnées du groupe, identifiants Matomo, bandeau cookies, mode maintenance, vider le cache. | 3 h |
| | **Total** | **≈ 6 j** |

Ordre conseillé : B0 (tout repose dessus), puis B2 et B3 (le plus visible pour les équipes), B6 et B7 (sécurité), B4 et B5 (référencement), B8, B1, B9.

## 5. Décisions à prendre

1. **Pile** : garder Blade + Bootstrap (recommandé : rien de nouveau, reprise par n'importe quel développeur Laravel) ou passer à un générateur d'administration (Filament) : plus rapide pour les listes, mais une dépendance lourde, un autre style, et 20 modules à réécrire.
2. **Textes** : formulaire par page (recommandé, B2) ou édition directement sur le site (clic sur un titre) : plus intuitif, mais ≈ 2 j de plus et une surface d'attaque en plus sur le site public.
3. **Historique** : durée de conservation (proposé : 12 mois).
4. **Destinataires** : qui peut les modifier (proposé : admin seulement, chaque changement envoie un email au super admin).

## 6. Ce qui reste après la mise en place

- **Styles en ligne des anciens écrans** (548) : les 20 modules d'avant gardent leur mise en page dans le nouveau cadre ; ils passeront aux composants communs module par module.
- **Tailwind** reste chargé dans le BO (les anciennes vues s'en servent encore).
- **Double authentification** : facultative, activée par chacun depuis le menu de son compte (QR code dessiné dans le navigateur par la librairie npm `qrcode`, clé en secours) ; `DEUX_FACTEURS_OBLIGATOIRE=true` l'impose aux super admins et admins.
- **Noms des agences** : toujours dans le `.env` (ce sont des identifiants comparés au formulaire).
- **Recherche globale** (maquette) : non faite, elle n'était dans aucun lot.
- **Statistiques Matomo** sur le tableau de bord : non faites (demandent un jeton d'API Matomo).
- `routes/admin-bo.php` (S11) : toujours présent, non chargé.
