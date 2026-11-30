# Documentation technique : Groupe MO

État au **2026-11-24** (branche `Analyse`). Installation et commandes : [README.md](README.md). Historique des choix : [Analyse/JOURNAL.md](Analyse/JOURNAL.md).

## Sommaire

1. [Vue d'ensemble](#1-vue-densemble)
2. [Stack technique](#2-stack-technique)
3. [Back-end (Laravel)](#3-back-end-laravel)
4. [Site public (Vue)](#4-site-public-vue)
5. [Back-office](#5-back-office)
6. [Données](#6-données)
7. [Sécurité](#7-sécurité)
8. [Configuration](#8-configuration)
9. [Services externes](#9-services-externes)
10. [Référencement](#10-référencement)
11. [Médias](#11-médias)
12. [Environnements](#12-environnements)
13. [Outillage et tests](#13-outillage-et-tests)
14. [Points d'attention](#14-points-dattention)

---

## 1. Vue d'ensemble

Un seul projet Laravel sert deux applications :

```
                        ┌──────────────────────────────── Apache (public/) ────────────────────────────────┐
 Visiteur ── /, /agences, /actualites/… ──►  routes/web.php ─► HomeController ─► home.blade.php
                                               │                 (titre, description, og:* de l'URL)
                                               │                        │
                                               │                        ▼
                                               │              application Vue 3 (public/build/)
                                               │                        │ axios
                                               ├── /data/*List ◄────────┘ (JSON, éléments en ligne seulement)
                                               ├── /submit, /store_file  (formulaire de contact)
                                               └── /sitemap.xml
 Équipe ─── /login, /bo-groupe-mo/… ────────►  auth + CheckBackOfficeRole ─► contrôleurs ─► vues Blade
                                                                                    │
                                                                                    ▼
                                                                              MySQL, public/images/import, public/videos
```

- **Site public** : une seule page HTML (`home.blade.php`) qui charge l'application Vue. Le routage des pages se fait côté navigateur (Vue Router) ; les contenus sont lus en JSON sur `/data/*List`.
- **Back-office** : application Laravel classique (contrôleurs + vues Blade), sous `/bo-groupe-mo`, réservée aux comptes connectés, avec des droits par rôle.

Taille : environ 100 fichiers PHP dans `app/`, 64 composants Vue, 149 vues Blade, 30 migrations.

---

## 2. Stack technique

### Serveur

| Élément | Version | Rôle |
|---|---|---|
| PHP | **≥ 8.3** (`composer.json`, plate-forme figée à 8.3.0) ; testé en 8.5.12 | |
| Laravel | **13.43** | framework (structure Laravel 8 conservée : `app/Http/Kernel.php`, `RouteServiceProvider`) |
| MySQL | celui de l'hébergeur / de MAMP | base `utf8mb4_unicode_ci` |
| Apache | avec `mod_rewrite` (et `mod_headers` pour les protections des médias) | |

### Paquets PHP (`composer.json`)

| Paquet | Version | Usage |
|---|---|---|
| `laravel/framework` | ^13.0 | |
| `intervention/image` | ^3.11 | redimensionnement des images envoyées dans le BO (pilote `gd` ou `imagick`) |
| `spatie/laravel-honeypot` | ^4.5 | anti-robots sur la création de compte du BO |
| `spatie/laravel-activitylog` | ^4.10 | journal d'activité — **installé mais inutilisé** (voir §14) |
| `guzzlehttp/guzzle` | ^7.8 | client HTTP |
| `laravel/tinker` | ^3.0 | console |
| *dev* : `phpunit/phpunit` ^12, `larastan/larastan` ^3, `friendsofphp/php-cs-fixer` ^3, `barryvdh/laravel-debugbar` ^4, `barryvdh/laravel-ide-helper` ^3.5, `fakerphp/faker`, `mockery/mockery`, `nunomaduro/collision`, `spatie/laravel-ignition`, `laravel/sail` | | tests, qualité, débogage |

Le code maison remplace deux paquets abandonnés : `App\Support\Form` (ex-`laravelcollective/html`, même HTML produit) et `App\Support\Slug` (génération des adresses).

### Paquets JS (`package.json`, gérés par **Yarn 1**)

| Paquet | Version | Usage |
|---|---|---|
| `vue` | ^3.5 | site public |
| `vuetify` | ^4.3 (+ `vite-plugin-vuetify`) | composants graphiques, importés à la demande ; réglages dans `resources/css/vuetify-settings.scss` |
| `vue-router` | ^5 | pages du site public |
| `vuex` | ^4 | données partagées (listes chargées à la demande) |
| `axios` | ^1.7 | requêtes `/data`, `/submit` (site public et BO) |
| `dompurify` | ^3.2 | nettoyage du HTML des contenus avant affichage (directive `v-safe-html`) |
| `leaflet` + `@vue-leaflet/vue-leaflet` | 1.9 / 0.10 | carte des agences |
| `vue-matomo` | ^4.2 | mesure d'audience du site public |
| `@mdi/font` | ^6.9 | icônes Material Design |
| `bootstrap` + `@popperjs/core` | ^5.3 / ^2.11 | BO : menus déroulants, menu replié, styles |
| `sass`, `postcss`, `autoprefixer` | | styles `<style lang="scss">` des composants, CSS du BO |
| *dev* : `vite` ^8, `laravel-vite-plugin` ^3, `@vitejs/plugin-vue` ^6 | | compilation |

`yarn audit` : 0 vulnérabilité au 2026-11-24.

### Chargés depuis un CDN (non gérés par Yarn)

| Ressource | Où | Pourquoi hors bundle |
|---|---|---|
| jQuery 3.6.4 (jsDelivr, contrôle d'intégrité SRI) | `layouts/app.blade.php` (BO) | les scripts en ligne des vues du BO l'appellent dès le chargement, avant les modules de Vite |
| TinyMCE 7.3.0 (jsDelivr) | BO, éditeur de contenus (`public/js/editor.js`) | |
| tarteaucitron 1.19.0 (jsDelivr) | `home.blade.php` | gestion du consentement aux cookies |
| Google Fonts (Fira Sans) | `resources/css/app.css` | |

### Compilation

- **Vite 8** (`vite.config.mjs`) : entrées `resources/js/front.js` (site public), `resources/js/backoffice.js` (BO), `resources/css/app.css` (BO). Sortie dans `public/build/` avec `manifest.json`, lue par `@vite()` dans les vues.
- Chaque page du site public est un fichier JS séparé, chargé à la demande (`import()` dans le routeur) ; Leaflet n'est téléchargé que sur `/agences`.
- Variables `MIX_*` exposées au JS (`envPrefix: ['VITE_', 'MIX_']`), nom gardé depuis Laravel Mix pour ne pas changer les `.env`.
- Navigateurs visés : 2020-2021 (`es2020`, Chrome 87, Edge 88, Firefox 78, Safari 14).

---

## 3. Back-end (Laravel)

### Organisation

| Dossier | Contenu |
|---|---|
| `app/Http/Controllers/` | un contrôleur par module du BO (`AgenceController`, `BrandController`, `ProductController`, `PostController`, `PictureController`, `VideoController`…), plus `HomeController` (page du site Vue), `ContactController` (formulaire), `SitemapsController`, `SearchController` |
| `app/Http/Controllers/Controller.php` | `toggleVisibility()` : publier / dépublier, commun à 13 modules |
| `app/Http/Middleware/CheckBackOfficeRole.php` | droits du BO (voir §7) |
| `app/Models/` | un modèle par table ; `Concerns/HasVisibility` ajoute `Modele::visible()` |
| `app/Support/` | `Form` (champs de formulaire Blade), `Visibility` (valeurs `on` / `null`), `ImportFolders` (dossiers d'images autorisés), `Slug` (adresses des articles, produits, marques) |
| `config/groupemo.php` | configuration propre au projet : rôles, site privé, agences, destinataires du formulaire, matrice des droits |
| `routes/web.php` | toutes les routes, pour tous les environnements |
| `routes/auth.php` | connexion, mot de passe oublié, changement de mot de passe |

### Routes principales

| Préfixe / route | Accès | Rôle |
|---|---|---|
| `/data/*List` (19 listes) | public (site privé hors prod) | JSON du site public : onglets, agences, activités, équipes, employés, chantiers, jumbotrons, articles, pied de page, contenus, produits, marques, services, limites, piliers, offres d'emploi, recherche |
| `POST /submit` | public, 5 envois / 10 min / IP | formulaire de contact : mails + archive en base |
| `POST /store_file` | public, 5 envois / min / IP | pièce jointe du formulaire (stockée hors `public/`) |
| `/sitemap.xml` | public | plan du site généré depuis la base |
| `/login`, `/changePassword`… | invité / connecté | authentification (Breeze) |
| `/bo-groupe-mo/*` | connecté + rôle | back-office |
| `/{n'importe quoi}` | public (site privé hors prod) | `HomeController` : page du site Vue, avec les méta de l'URL |

### Mails

- Formulaire de contact : message complet envoyé au service web (`VAR_MAIL_WEB`), avec le service choisi en copie cachée (adresses `VAR_MAIL_*`, selon l'agence et le service) ; accusé de réception au texte fixe pour le visiteur, réponse possible directement au visiteur (Reply-To). Le HTML saisi par le visiteur est échappé. Modèles : `resources/views/templatesMails/`.
- Mot de passe oublié : `App\Mail\ForgotPassword`.

---

## 4. Site public (Vue)

### Démarrage (`resources/js/front.js`)

`createApp(Front)` + Vue Router 5 (historique HTML5) + store Vuex + Vuetify 4 + vue-matomo, monté sur `#app`. Utilitaires globaux : `$scrollToTop`, `$jump`, `$goTop`, directive `v-safe-html` (DOMPurify).

### Pages (Vue Router)

| URL | Composant |
|---|---|
| `/` | `HomePage.vue` |
| `/le-groupe` | `Groupe.vue` |
| `/actualites`, `/actualites/:urlSEO` | `Actualite.vue`, `Article.vue` |
| `/agences` | `Agences.vue` (carte Leaflet) |
| `/nos-produits`, `/nos-produits/:urlProduct` | `Catalogue.vue`, `Produit.vue` — **redirigées vers la boutique en prod** (voir §10) |
| `/nos-marques`, `/nos-marques/:urlBrand`, `/nos-marques/:urlBrand/:urlProduct` | `NosMarques.vue`, `Marque.vue`, `ProduitFromMarque.vue` |
| `/nous-rejoindre` | `Recrutement.vue` (offres d'emploi) |
| `/contact-prenons-un-cafe` | `FormulaireContact.vue` |
| `/ouverture-compte-professionnel` | `FormulaireOuvertureComptePro.vue` |
| `/conditions-generales-*` | CGU, CGV professionnels, CGV consommateurs |
| `/shop` | vide (lien vers la boutique externe) |
| autre | redirection vers `/` |

Les composants de page assemblent des **sections** (`components/sections/`) faites de **blocs** (`components/subcomponents/`) : en-tête, pied de page, carrousels, cartes agences, marques, produits, articles, équipes…

### Données

- `stores/lazyList.js` : chaque liste `/data/*List` est chargée **une seule fois, à sa première lecture** (une seule requête même si plusieurs composants la demandent). Le routeur précharge les listes déclarées dans `meta.lists` d'une route.
- `stores/content` et `stores/general` : modules Vuex des listes.
- Pré-remplissage du formulaire de contact (depuis un produit, une marque, une agence, une offre) : les valeurs passent par `history.state`, car Vue Router 4 ignore les paramètres absents de l'URL.

---

## 5. Back-office

- **Accès** : `/login`, puis `/bo-groupe-mo/dashboard`. Comptes créés par un administrateur (module Utilisateurs) ; mot de passe de 8 caractères au moins.
- **Interface** : Blade + layout `layouts/app.blade.php`, Bootstrap 5 (menus, mise en page) ; l'ancienne sortie de Tailwind 3 (pages Breeze) est figée dans `resources/css/bo-tailwind-fige.css`, jQuery pour les scripts en ligne des vues, TinyMCE pour les contenus riches.
- **Composants Blade communs** (`resources/views/components/bo/`) : `no-access`, `delete-form`, `image-preview`, `visibility-fields`, `visibility-icon`, `update-button`, `add-button`. Formulaires : `App\Support\Form` (`Form::open`, `Form::text`…).
- **Modules** (un contrôleur et 5 à 7 vues chacun) : agences, activités, marques, produits, articles, contenus, jumbotrons, piliers, chantiers, équipes, employés, offres d'emploi, onglets du menu, pied de page (liens, logos, réseaux), page d'accueil et limites d'affichage, images, vidéos, services du formulaire de contact, archives des contacts, utilisateurs.
- **Visibilité** : chaque élément est « en ligne » (`on`) ou « hors ligne » (`null`) ; seuls les éléments en ligne sortent dans `/data/*List` et le sitemap.

---

## 6. Données

### Tables (MySQL)

| Table | Contenu |
|---|---|
| `users` | comptes du BO (`role` : superAdmin, admin, editor, commerce, reader, rh) |
| `agences` | agences (adresse, horaires, coordonnées, carte) |
| `activities`, `pillars`, `constructions` | activités, piliers, chantiers (page « Le groupe ») |
| `brands`, `products` | marques et produits (adresses `urlBrand`, `urlProduct`) |
| `posts` | articles d'actualité (adresse `urlSEO`) |
| `contents` | textes des pages (CGU, CGV, blocs) |
| `jumbotrons` | bandeaux d'en-tête |
| `teams`, `employees` | équipes et collaborateurs |
| `jobs` | offres d'emploi (référence `MO-jjmmaaaahhmmss`) |
| `header_onglets` | onglets du menu |
| `footers`, `footer_logos`, `footer_networks` | pied de page |
| `limits` | nombre d'éléments affichés et mises en avant de la page d'accueil |
| `services_contacts` | services proposés dans le formulaire de contact |
| `contact_saves` | archive des messages du formulaire |
| `pictures` | médiathèque (nom, description, chemin `/images/import/<dossier>/…`) |
| `videos` | vidéos (fichier et image d'aperçu) |
| `attachments` | images insérées dans les contenus riches |
| `deleted_urls` | anciennes adresses |
| `activity_log` | journal d'activité (vide, voir §14) |
| `password_resets`, `failed_jobs`, `migrations` | tables techniques de Laravel |

La table `images` (ancien module) est supprimée par une migration si elle est vide.

### Jeux de données

Les seeders (`database/seeders/`) datent de 2021. Pour travailler sur des données réalistes, importer un dump de la prod. `database/seeders/data/users.csv` (comptes) n'est pas versionné.

---

## 7. Sécurité

| Mesure | Détail |
|---|---|
| **Site privé hors prod** | `config('groupemo.site_prive')` : en local et en preprod, tout le site public demande une connexion (pas d'indexation d'une preprod). Forçable par `SITE_PRIVE`. |
| **Droits du BO** | `CheckBackOfficeRole` lit la matrice `config('groupemo.permissions')` : par module (1er segment après `/bo-groupe-mo/`), qui peut lire (GET), écrire (formulaires) et supprimer (DELETE). Module absent de la matrice = refusé (403). |
| **CSRF** | jeton sur tous les formulaires et requêtes axios (`VerifyCsrfToken`). |
| **Formulaire de contact** | honeypot, 5 envois / 10 min / IP, aucune adresse libre comme destinataire, HTML du visiteur échappé. |
| **Pièces jointes du formulaire** | type et taille contrôlés, nom aléatoire, stockage dans `storage/app/filereceived/` (hors `public/`), lecture seulement depuis le BO. |
| **Images et vidéos du BO** | type lu dans le contenu du fichier (pas dans son nom), nom aléatoire, extension tirée du contenu, dossier limité à la liste `ImportFolders`. `public/videos/.htaccess` interdit tout script ; `public/images/import/.htaccess` et `public/videos/.htaccess` empêchent un SVG ouvert directement d'exécuter du JavaScript (CSP). |
| **Contenus riches** | nettoyés par DOMPurify à l'affichage (`v-safe-html`). |
| **Listes publiques** | `/data/*List` ne renvoient que les éléments en ligne. |
| **Session** | cookie `HttpOnly`, `SameSite=Lax`, `Secure` dès que le site est en `https`. |
| **Mots de passe** | `Password::defaults()` (8 caractères minimum) partout. |
| **Secrets** | `.env`, `structure-robots/.env.*`, `users.csv` hors dépôt. Les secrets autrefois versionnés doivent encore être changés (voir [CORRECTIFS-MANUELS.md](Analyse/CORRECTIFS-MANUELS.md) §1). |

---

## 8. Configuration

Modèle complet et commenté : [`.env.example`](.env.example).

| Variable | Rôle |
|---|---|
| `APP_ENV` | `production` en prod ; tout autre valeur ferme le site public (site privé) |
| `APP_PROTOCOL`, `APP_DOMAIN`, `APP_URL` | adresse du site (`APP_URL` = protocole + domaine) ; en `https`, le cookie de session est `Secure` |
| `SITE_PRIVE` | (facultatif) force l'ouverture (`false`) ou la fermeture (`true`) du site public |
| `DB_*` | connexion MySQL |
| `MAIL_*` | serveur d'envoi des mails |
| `IMAGE_DRIVER` | `gd` ou `imagick` pour le redimensionnement |
| `SESSION_SECURE_COOKIE` | `false` en local (`http`) |
| `USER_SUPER`, `USER_ADMIN`, `USER_EDITOR`, `USER_COMMERCE`, `USER_READER`, `USER_RH` | noms des rôles stockés dans `users.role` |
| `VAR_GLOB_*` | libellés des agences et du service web (formulaire de contact) |
| `VAR_MAIL_*` | destinataires du formulaire, par service et par agence ; une adresse vide fait échouer l'envoi |
| `MIX_*` | valeurs lues par le site public (URL, environnement, libellés d'agences) ; figées à la compilation |
| `DEBUGBAR_ENABLED` | barre de débogage (jamais en prod) |
| `HONEYPOT_*`, `ACTIVITY_LOGGER_*` | réglages des paquets Spatie (valeurs par défaut suffisantes) |

En prod, `php artisan config:cache` fige la configuration : le code ne lit plus aucun `env()` hors de `config/`, ce qui le rend compatible avec ce cache.

---

## 9. Services externes

| Service | Usage | Où |
|---|---|---|
| **Matomo** (`matomo.groupe-mo.fr`) | audience du site public | `vue-matomo` (`front.js`) et tarteaucitron (`home.blade.php`) — conformité RGPD à décider ([CORRECTIFS-MANUELS.md](Analyse/CORRECTIFS-MANUELS.md) §8) |
| **Google Analytics** (gtag) | audience, via tarteaucitron | `home.blade.php` |
| **tarteaucitron** | consentement aux cookies (Matomo, GA, YouTube, Dailymotion, Facebook, Calaméo) | `home.blade.php` |
| **OpenStreetMap** | fonds de carte de la page Agences | `BlocMap.vue` |
| **Boutique** `shop.groupe-mo.fr` | e-commerce ; reçoit les redirections 301 de `/nos-produits/*` | `.htaccess` de prod |
| **jsDelivr** | jQuery, TinyMCE, tarteaucitron | vues Blade |
| **Google Fonts** | police Fira Sans | `app.css` |
| **SMTP de l'hébergeur** | envoi des mails | `.env` (`MAIL_*`) |

---

## 10. Référencement

- **Méta par URL** : `HomeController` remplit, dans le HTML servi par le serveur, `<title>`, `description`, `canonical`, `og:*` et `twitter:card` pour les articles, produits, marques et pages fixes. Les aperçus de lien (LinkedIn, Facebook, messageries) et les moteurs qui n'exécutent pas le JavaScript voient ainsi le bon contenu. Les composants Vue mettent ensuite à jour le titre lors de la navigation.
- **Sitemap** (`/sitemap.xml`, `SitemapsController`) : une entrée par page publique en ligne, avec ses images et vidéos. Sans `/nos-produits` ni ses fiches, qui redirigent vers la boutique.
- **Redirections** : le `.htaccess` de prod (copie : `structure-robots/.htaccess`) redirige en 301 `/nos-produits` et les anciennes fiches produit vers `shop.groupe-mo.fr`. Volontaire : ces adresses transmettent leur référencement à la boutique.
- **robots.txt** : `structure-robots/robotsProd.txt` (prod) et `robotsPreprod.txt`. Voir §14.
- **Preprod** : `noindex` et site fermé.

---

## 11. Médias

| Dossier | Contenu | Versionné |
|---|---|---|
| `public/images/import/<dossier>/` | images de la médiathèque, un dossier par usage (`activities`, `agencies`, `brands`, `employees`, `jumbotrons`, `logos`, `networks`, `other`, `pillars`, `post-articles`, `products`, `teams`, `qrcode`…) ; la liste des dossiers proposés dans le BO est lue sur le disque (`ImportFolders`) | **oui** (752 images, état de novembre 2026 ; les envois faits en prod depuis n'y sont pas) |
| `public/videos/` | vidéos et images d'aperçu | non (seul `.htaccess` l'est) |
| `storage/app/filereceived/` | pièces jointes du formulaire de contact | non |
| `public/images/pictos/` | pictogrammes de l'interface | oui |

Les images envoyées dans le BO sont redimensionnées (taille choisie dans le formulaire) et nommées `AAAAMMJJhhmmss-xxxxxx.<ext>`. Supprimer une image n'efface son fichier que s'il ne sert plus à aucune autre image ni vidéo.

---

## 12. Environnements

| | Local | Preprod | Prod |
|---|---|---|---|
| Adresse | `http://localhost:8888` | `https://www.preprod.groupe-mo.fr` | `https://www.groupe-mo.fr` |
| `APP_ENV` | `local` | `local` | `production` |
| Site public | fermé (connexion) | fermé (connexion) + `noindex` | ouvert |
| `.htaccess` | version Laravel standard | version prod | version prod (HTTPS, `www`, redirections) |
| Config | `config:cache` recommandé sous MAMP | `config:cache` | `config:cache` |
| JS/CSS | `yarn dev` ou `yarn build` | `yarn build` | `yarn build` |

Mise en ligne : [Analyse/Publication.md](Analyse/Publication.md).

---

## 13. Outillage et tests

- **Tests** : `php artisan test` (PHPUnit 12, SQLite en mémoire, mails en mémoire). 94 tests dans `tests/Feature/` : formulaire de contact, envois de fichiers, droits du BO, visibilité, site privé, images et vidéos, sitemap, méta SEO, cookie de session, mots de passe, formulaires Blade…
- **Analyse statique** : Larastan niveau 5 (`phpstan.neon`), sur `app/`. 31 erreurs anciennes, aucune nouvelle depuis la refonte.
- **Style** : PHP-CS-Fixer (`make fix-php`), Prettier (`make fix-prettier`).
- **Débogage** : Laravel Debugbar (`DEBUGBAR_ENABLED`), logs dans `storage/logs/`.
- **Aide IDE** : `make ide-helper` (barryvdh/laravel-ide-helper).
- **Scripts** : `.scripts/` (export et reconstruction de la base, découpage de CSV, scripts Docker).
- **Docker / Makefile** : `docker-compose.yml`, `.docker/` (PHP, Nginx, MySQL, cron, mailcatcher) — obsolètes (voir §14).

---

## 14. Points d'attention

- **Journal d'activité inutilisé** : `spatie/laravel-activitylog` est installé et sa table migrée, mais le trait `App\Traits\TraceActivities` n'est utilisé par aucun modèle : rien n'est journalisé. À brancher sur les modèles du BO, ou à retirer.
- **robots.txt de prod** (`structure-robots/robotsProd.txt`) : la ligne `Sitemap:` pointe vers `groupe-mo.com` au lieu de `groupe-mo.fr`, et les `Disallow:` contiennent des URL complètes, ignorées par les moteurs (ils attendent un chemin, ex. `Disallow: /bo-groupe-mo/`).
- **Docker** : service `redis` manquant, images sur un registre privé, image PHP non reconstruite depuis le passage en 8.3. Le `Makefile` lance ses commandes sur la machine. À réparer ou à supprimer.
- **Matomo** : suivi sans consentement par `vue-matomo` ; décision RGPD à prendre (CORRECTIFS-MANUELS.md §8).
- **Actions manuelles en attente** (changement des secrets exposés, déploiement de Laravel 13, vérifications après mise en ligne) : [Analyse/CORRECTIFS-MANUELS.md](Analyse/CORRECTIFS-MANUELS.md).
- **Dette restante** : structure des vues du BO encore propre à chaque module ; 31 erreurs PHPStan ; dépendance aux CDN pour jQuery et TinyMCE.
