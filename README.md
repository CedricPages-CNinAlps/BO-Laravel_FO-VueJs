# Groupe Démo : site vitrine et back-office

Site public du Groupe Démo (agences AMN Villenord, AMS Montsud, AME Valest) et back-office de gestion de ses contenus.

| Partie | Technologie | Où |
|---|---|---|
| Site public | Vue 3 + Vuetify 3, compilé par Vite | `resources/js/front.js`, `resources/js/Front.vue`, `resources/js/components/` |
| Back-office (BO) | Laravel 13 + Blade + Bootstrap 5 / Tailwind 3 | `/bo-groupe-mo`, `app/`, `resources/views/` |
| Base de données | MySQL | `database/migrations/` |

La stack complète (versions, architecture, données, sécurité, services externes) est décrite dans [documentation.md](documentation.md). Le dossier [`Analyse/`](Analyse/) contient l'audit du code, le plan de travail, le journal des modifications, la procédure de mise en ligne et les actions manuelles restantes.

> **Branche de démonstration** (`Demo-Contenu-Fictif`) : tout le contenu est fictif. Groupe, agences, villes, marques, produits, articles, collaborateurs, comptes, messages et images ont été remplacés ; le logo et le favicon sont ceux de Cedevium Services. Voir [§0](#0-démo--contenu-fictif).

---

## 0. Démo : contenu fictif

### Ce qui a été remplacé

| Élément | Remplacé par |
|---|---|
| Textes (articles, marques, produits, pages, CGU, CGV, offres d'emploi, messages de contact) | faux texte français (Faker, `fr_FR`), structure HTML conservée |
| Groupe, agences, villes, domaines | « Groupe Démo », agences AMN / AMS / AME, villes fictives (Villenord, Montsud…), domaines en `.example` |
| Marques et produits | noms fictifs (« Mercier Matériaux », « Perceuse pro AB-123 »), adresses régénérées, liens internes mis à jour |
| Collaborateurs, comptes du BO, messages reçus | noms, e-mails et téléphones fictifs |
| Coordonnées des agences et chantiers | décalées (la carte garde sa forme, aucun point n'est un lieu réel) |
| Images (`public/images/import/`) | images de mêmes noms et dimensions, au libellé fictif ; logos de marques en SVG au nom fictif |
| Logos du groupe et des agences, favicon | logo Cedevium Services (`resources/demo/`) |

Les catégories, métiers et services (vocabulaire générique du BTP) sont conservés : les filtres du site en dépendent. Les identifiants techniques (préfixe `/bo-groupe-mo`, fichier `config/groupemo.php`, nom de base) aussi. Le dossier `Analyse/` (audit du projet d'origine) n'a pas été modifié.

### Installer la démo

1. Suivre l'installation du §2, avec ces différences :
   - `.env` : partir de `.env.example` (noms de variables d'agences de la démo : `VAR_GLOB_VILLENORD`, `MIX_VILLENORD`…) ;
   - base : créer la base indiquée par `DB_DATABASE`, puis y importer [`database/demo/groupe-demo.sql`](database/demo/groupe-demo.sql) (au lieu d'un dump de prod) ;
   - pas besoin de récupérer les médias : les images fictives sont dans le dépôt (les vidéos ne le sont pas).
2. Se connecter au BO avec `utilisateur1@demo.example` (super admin), mot de passe `demo-cedevium`. Les 9 comptes `utilisateurN@demo.example` ont le même mot de passe.

### Régénérer le contenu fictif

```bash
php artisan demo:contenu-fictif --csv=.     # base (+ images, logos, favicon), CSV des seeders ; refuse de tourner en production
```

- La commande sauvegarde d'abord la base dans `storage/app/demo/` (non versionné, **contient les données réelles**), puis vérifie qu'aucun nom réel ne reste (groupe, agences, villes, marques).
- Le résultat est reproductible (graine Faker fixe). Le dictionnaire des noms réels est dans `App\Console\Commands\DemoContenuFictif::DICTIONARY`.
- Si un antivirus interdit à PHP de modifier les images du projet (constaté sous Windows), générer ailleurs puis recopier : `php artisan demo:images-fictives --sortie=C:/Temp/demo-images`.

> **Avant de publier la démo** :
> - l'historique git de la branche contient toujours les contenus et images réels des commits précédents : créer un nouveau dépôt à partir de l'état actuel des fichiers, sans l'historique ;
> - les fichiers qui servent à faire le remplacement citent forcément les noms réels (`app/Console/Commands/DemoContenuFictif.php`, `DemoImagesFictives.php`, `tests/Feature/DemoContenuFictifTest.php`) : les retirer du dépôt publié, de même que le dossier `Analyse/`.

---

## Sommaire

1. [Prérequis](#1-prérequis)
2. [Installation locale](#2-installation-locale)
3. [Travailler au quotidien](#3-travailler-au-quotidien)
4. [Tests et qualité](#4-tests-et-qualité)
5. [Organisation du code](#5-organisation-du-code)
6. [Branches et mise en ligne](#6-branches-et-mise-en-ligne)
7. [Pièges connus](#7-pièges-connus)

---

## 1. Prérequis

| Outil | Version | Remarque |
|---|---|---|
| PHP | **8.3 minimum** (testé en 8.5.12) | extensions : `fileinfo`, `gd` (ou `imagick`), `pdo_mysql`, `mbstring`, `openssl` |
| Composer | 2.x | |
| MySQL | 5.7 ou 8 | celui de MAMP convient |
| Node.js | **20.19+ ou 22.12+** (exigé par Vite 8) | testé avec Node 25 |
| Yarn | 1.22 (classic) | **ne pas utiliser `npm install`** (voir §7) |
| Serveur web | Apache avec `mod_rewrite` | MAMP ≥ 5.0.7 sous Windows (recommandé, c'est la configuration testée) |

> Le Docker du dépôt (`docker-compose.yml`, `.docker/`) n'est plus utilisable en l'état : service `redis` manquant, images sur un registre privé, image PHP non reconstruite depuis le passage en 8.3. Voir [Analyse/Publication.md §7](Analyse/Publication.md).

---

## 2. Installation locale

Procédure testée sous Windows avec MAMP. Sous macOS ou Linux, remplacer MAMP par l'Apache/PHP/MySQL de la machine : les étapes Laravel sont les mêmes.

### 2.1 Récupérer le code

```bash
git clone https://github.com/CedricPages-CNinAlps/BO-Laravel_FO-VueJs.git
cd BO-Laravel_FO-VueJs
git switch PREPRODUCTION        # ou la branche de travail
```

### 2.2 Configurer MAMP

1. **PHP** : Préférences → PHP → **8.5.12** (ou toute version ≥ 8.3).
2. **Extension `fileinfo`** : dans `C:\MAMP\conf\php8.5.12\php.ini`, ajouter `extension=php_fileinfo.dll` (désactivée par défaut, nécessaire à l'envoi d'images).
3. **Document Root** : Apache → `<projet>/public`.
4. **PHP en ligne de commande** : mettre `C:\MAMP\bin\php\php8.5.12` en tête du `PATH` utilisateur, et `PHPRC=C:\MAMP\conf\php8.5.12` pour que le terminal utilise le même `php.ini` qu'Apache. `php -v` doit afficher la version choisie.

### 2.3 Créer `public/.htaccess` (local)

Le `.htaccess` de prod (copie dans `structure-robots/.htaccess`) force HTTPS et `www` : il rend le site injoignable en local. En local, utiliser la version standard de Laravel :

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>
    RewriteEngine On
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.php [L]
</IfModule>
```

Ce fichier n'est pas versionné : ne jamais le commiter ni l'envoyer en prod.

### 2.4 Variables d'environnement

```bash
cp .env.example .env
```

`.env.example` est prêt pour MAMP (port Apache 8888, MySQL 8889, `root`/`root`). Vérifier au minimum :

- `APP_DOMAIN` (`localhost:8888`) et `DB_*` si MAMP utilise d'autres ports ;
- `MAIL_*` : un serveur de test (MailHog, Mailpit, Mailtrap) ou `MAIL_MAILER=log`. **Jamais le SMTP de prod en local.**
- `VAR_MAIL_*` : une adresse de test partout. Une adresse vide fait échouer le formulaire de contact pour le service concerné.

Le détail de chaque variable est dans [documentation.md §8](documentation.md#8-configuration).

### 2.5 Dépendances et clé

```bash
composer install
php artisan key:generate
php artisan storage:link
yarn install --frozen-lockfile
yarn build
```

**Erreur `curl error 60` (certificat SSL) avec Composer sous MAMP** : le PHP de MAMP n'a pas de liste d'autorités de certification. Exporter les certificats racine de Windows dans un fichier `.pem`, puis lancer `COMPOSER_CAFILE=<chemin du .pem> composer install` (ou renseigner `openssl.cafile` dans le `php.ini`). Ne pas réactiver `disable-tls`.

### 2.6 Base de données

1. Créer la base `groupe-mo-laravel-vue` (interclassement `utf8mb4_unicode_ci`) dans phpMyAdmin.
2. Au choix :
   - **recommandé** : importer un dump de la prod, puis `php artisan migrate` pour appliquer les migrations plus récentes ;
   - **à défaut** : `php artisan migrate:fresh --seed` (contenus de 2021, incomplets).

### 2.7 Médias

- **Images** : `public/images/import/` est versionné (752 images, état de novembre 2026). Les images ajoutées en prod depuis ne sont pas dans le dépôt : les récupérer depuis le serveur pour avoir un site complet.
- **Vidéos** : `public/videos/` n'est pas versionné (seul son `.htaccess` l'est). Les récupérer depuis le serveur si besoin.

### 2.8 Compte du back-office

En local et en preprod, **tout le site est derrière une connexion** (`config('groupemo.site_prive')`). Créer un compte :

```bash
php artisan tinker
>>> \App\Models\User::create(['name' => 'Dev', 'email' => 'dev@localhost', 'password' => bcrypt('un-mot-de-passe-de-8-caracteres'), 'role' => 'superAdmin']);
```

Puis se connecter sur `http://localhost:8888/login`. Le site public est sur `http://localhost:8888/`, le BO sur `http://localhost:8888/bo-groupe-mo/dashboard`.

### 2.9 Spécifique à MAMP sous Windows

```bash
php artisan config:cache
```

Sans cache de configuration, Apache (multithread sous Windows) lit mal le `.env` quand plusieurs requêtes arrivent en même temps : erreurs 500 et 401 aléatoires sur `/data/*`. **Relancer la commande après chaque modification du `.env`** (ou `php artisan config:clear` pour revenir sans cache).

---

## 3. Travailler au quotidien

| Besoin | Commande |
|---|---|
| Développer le front (rechargement à chaud ; laisser tourner) | `yarn dev` |
| Compiler sans serveur Vite (ou avant une mise en ligne) | `yarn build` |
| Vider les caches (config, routes, vues) | `php artisan optimize:clear` |
| Appliquer de nouvelles migrations | `php artisan migrate` |
| Lire les erreurs | `storage/logs/laravel.log` (et la barre Debugbar en local) |

- Pendant `yarn dev`, le fichier `public/hot` envoie les pages vers le serveur Vite (port 5173). **S'il reste après un arrêt brutal, le supprimer**, sinon les pages cherchent un serveur qui n'existe plus.
- Les variables `MIX_*` sont figées dans le JS au moment de la compilation : relancer `yarn build` (ou `yarn dev`) après les avoir modifiées.
- Toute nouvelle page du BO doit être ajoutée à la matrice des droits (`config/groupemo.php`, clé `permissions`), sinon elle est refusée à tous (403).

---

## 4. Tests et qualité

| Outil | Commande | État au 2026-11-24 |
|---|---|---|
| Tests (PHPUnit 12, SQLite en mémoire) | `php artisan test` | 93 réussis, 1 ignoré selon le poste (voir ci-dessous) |
| Analyse statique (Larastan, niveau 5) | `vendor/bin/phpstan analyse --memory-limit=1G` | 31 erreurs anciennes, aucune nouvelle |
| Style PHP | `vendor/bin/php-cs-fixer fix --dry-run` | |
| Vulnérabilités JS | `yarn audit` | 0 |

Les tests n'utilisent ni la base MySQL ni le `.env` de prod. Le test d'envoi réel d'une vidéo est ignoré si l'antivirus empêche PHP de créer un `.mp4` (constaté sous Windows) : le message l'indique.

---

## 5. Organisation du code

```
app/
  Http/Controllers/     un contrôleur par module du BO (+ HomeController, SitemapsController, ContactController)
  Http/Middleware/      CheckBackOfficeRole (droits du BO), PhpSetLocale…
  Models/               un modèle par table ; Concerns/HasVisibility (scope visible())
  Support/              Form (formulaires Blade), Visibility, ImportFolders, Slug
config/groupemo.php     rôles, site privé, agences, adresses du formulaire de contact, matrice des droits
routes/web.php          toutes les routes (BO sous /bo-groupe-mo, données publiques sous /data, site Vue en dernier)
resources/
  js/front.js           entrée du site public (routeur, store, Vuetify, Matomo)
  js/components/        pages Vue, sections/, subcomponents/
  js/stores/            Vuex : listes chargées à la demande (lazyList.js)
  js/backoffice.js      entrée JS du BO (Bootstrap 5, axios)
  css/app.css           Tailwind + Bootstrap (BO)
  views/                Blade du BO ; components/bo/ (composants communs) ; home.blade.php (page du site Vue)
public/
  build/                fichiers compilés par Vite (non versionné)
  images/import/        images envoyées depuis le BO (versionnées : état de novembre 2026)
  videos/               vidéos envoyées depuis le BO (non versionnées, sauf .htaccess)
  js/editor.js          configuration TinyMCE du BO, écrite à la main (versionnée)
structure-robots/       robots.txt et .htaccess de prod (les .env.* qui s'y trouvent en local ne sont pas versionnés)
Analyse/                audit, plan, journal, procédure de mise en ligne, actions manuelles
```

Détails : [documentation.md](documentation.md).

---

## 6. Branches et mise en ligne

| Branche | Rôle |
|---|---|
| `PRODUCTION` | code en ligne sur www.groupe-demo.example |
| `PREPRODUCTION` | code de la preprod ; base des nouvelles évolutions |
| `Analyse` | audit et corrections (performance, refonte Laravel 13 / Vue 3, sécurité), à fusionner vers `PREPRODUCTION` |

1. Partir de `PREPRODUCTION`, développer sur une branche dédiée, fusionner dans `PREPRODUCTION`.
2. Tester sur la preprod.
3. Fusionner dans `PRODUCTION`, puis suivre [Analyse/Publication.md](Analyse/Publication.md) : fichiers à envoyer, à ne jamais écraser (`.env`, `public/.htaccess`, médias), commandes à lancer sur le serveur (`composer install --no-dev`, `php artisan migrate --force`, `php artisan config:cache`…).

**Avant le premier déploiement de la branche `Analyse`** : passer PHP en 8.3 ou plus sur le serveur, puis suivre [Analyse/CORRECTIFS-MANUELS.md](Analyse/CORRECTIFS-MANUELS.md) §10 à §17.

---

## 7. Pièges connus

- **Yarn uniquement** : `npm install` créerait un `package-lock.json` concurrent de `yarn.lock`.
- **Secrets hors dépôt** : `.env`, `structure-robots/.env.*` et `database/seeders/data/users.csv` ne sont pas versionnés. Changer de branche vers une branche antérieure au nettoyage C1 peut effacer `structure-robots/.env.*` du disque : en garder une copie ailleurs.
- **`public/build/` n'est pas versionné** : après un `git clone` ou un changement de branche, relancer `yarn build`.
- **`public/js/editor.js`** est écrit à la main (TinyMCE) ; ce n'est pas une copie de `resources/js/editor.js`.
- **Le BO charge jQuery et TinyMCE depuis jsDelivr** (avec contrôle d'intégrité pour jQuery) : sans accès à Internet, l'éditeur et certains scripts du BO ne fonctionnent pas.
- **OPcache en ligne de commande** : avec `php artisan serve`, une modification de code peut ne pas être prise en compte avant le redémarrage du serveur.
