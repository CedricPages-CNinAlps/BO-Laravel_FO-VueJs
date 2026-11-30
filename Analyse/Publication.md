# Publication en production

Liste établie le 2026-11-23 à partir du code (branche `Analyse`, base `PREPRODUCTION` `e5a9278`).

**Hypothèses**, à corriger si besoin :
- La prod tourne sous **Apache** (présence de `.htaccess`). Le Docker/nginx du dépôt ne sert qu'en local.
- La racine web (DocumentRoot) pointe sur `public/`.
- L'envoi se fait par FTP/SFTP, avec un accès SSH pour lancer `php artisan`.

Si la racine web pointe sur le dossier du projet (et non sur `public/`), tout le code et le `.env` sont téléchargeables. Il faut alors corriger ça avant tout le reste.

---

## 1. Préparation en local (avant envoi)

1. `yarn install --frozen-lockfile && yarn build` : compile avec Vite (Refonte-Vite) le site public, ses pages (P4), le JS du BO et `app.css` dans `public/build/`, avec son `manifest.json`. (Laravel Mix recopiait aussi `public/images` et `public/fonts`, déjà versionnés : ce n'est plus fait, c'était inutile.) **Depuis D6, ces fichiers compilés ne sont plus dans git** : ce build est obligatoire avant chaque envoi. `public/js/editor.js` n'est pas compilé, il est écrit à la main et reste versionné.
2. Remplacer les fichiers propres à la preprod par leur variante prod. `routes/web.php` n'en fait plus partie (D5) : un seul fichier sert partout, et le site public s'ouvre automatiquement quand `APP_ENV=production`.
   | Source | Destination |
   |---|---|
   | `structure-robots/.htaccess` | `public/.htaccess` |

   `robots.txt`, `sitemap.xml` et `llms.txt` ne se copient plus : Laravel les génère selon l'environnement (phase 4, R1). **Supprimer `public/robots.txt` et `public/sitemap.xml` du serveur s'ils y sont**, sinon Apache les sert à la place.
3. `composer install --no-dev --optimize-autoloader` si `vendor/` est envoyé depuis le poste.
   `app/Support/Helpers.php` est chargé dans `autoload` depuis F4 : `--no-dev` ne casse plus `/trans`.

---

## 2. À POUSSER sur le serveur

### Racine du projet
| Élément | Remarque |
|---|---|
| `app/` | complet |
| `bootstrap/app.php` | |
| `bootstrap/cache/` | **dossier vide** (inscriptible). Ne **pas** envoyer `packages.php` / `services.php` locaux : ils référencent debugbar et ide-helper, absents en `--no-dev`, d'où une erreur 500 au démarrage. |
| `config/` | complet |
| `database/migrations/` | uniquement les migrations |
| `resources/views/` | complet |
| `resources/lang/` | lu par `/trans` |
| `routes/` | `web.php` (version **prod**), `auth.php`, `api.php`, `channels.php`, `console.php` |
| `storage/` | **structure seulement**, à créer si absente : `app/public/`, `app/filereceived/` (pièces jointes du formulaire, depuis C2), `framework/cache/data/`, `framework/sessions/`, `framework/views/`, `logs/` (inscriptibles) |
| `vendor/` | si pas de `composer install` sur le serveur (voir le prérequis du §1) |
| `artisan` | |
| `composer.json`, `composer.lock` | seulement si `composer install` est lancé sur le serveur |

### Dossier `public/`
| Élément | Remarque |
|---|---|
| `index.php` | |
| `.htaccess` | version **prod** (`structure-robots/.htaccess`) : HTTPS, www, redirections 301 |
| `css/app.css` | sans `app.css.map` |
| `build/` (dossier entier, avec `build/manifest.json`), `js/editor.js` | sans `build/`, ni le site ni le BO ne s'affichent ; ne jamais envoyer `public/hot` |
| `js/tinymce/` | utilisé par l'éditeur du BO (langue `fr_FR`) |
| `fonts/` | complet (Fira, MDI, vendor) |
| `images/pictos/`, `images/vendor/`, `images/marker-*.png` | assets du code |
| `assets/` | logos, icônes, réseaux |
| `favicon.ico`, `Cedevium_CS_Logotype.ico` | |
| `manifest.json` | référencé par `home.blade.php` |
| `.well-known/security.txt` | |

---

## 3. NE JAMAIS ÉCRASER NI SUPPRIMER sur le serveur
Ces fichiers sont créés par le site en production. Les remplacer par la copie locale fait perdre des données.

| Élément | Pourquoi |
|---|---|
| `.env` | configuration prod, à maintenir **sur le serveur uniquement** |
| `public/images/import/` | images envoyées depuis le BO (médiathèque). La copie locale (752 fichiers suivis par git) peut être en retard sur la prod. **Seule exception : y envoyer le `.htaccess` du dépôt** (C6, protège les SVG). |
| `public/videos/` | vidéos envoyées depuis le BO (`VideoController`) |
| `public/uploads/filereceived/` | anciennes pièces jointes du formulaire (avant C2). Ne pas supprimer : le BO les lit encore. **Seule exception : y envoyer le `.htaccess` du dépôt**, qui bloque tout accès direct. Contrôle à faire : voir CORRECTIFS-MANUELS.md §3. |
| `storage/app/`, `storage/logs/` | fichiers applicatifs et journaux |
| `public/storage` | lien symbolique (`php artisan storage:link`), s'il existe |

Envoi FTP : désactiver l'option « supprimer les fichiers distants absents en local » sur `public/`.

---

## 4. À SUPPRIMER du serveur (s'ils y sont) et ne pas envoyer

### Secrets et données sensibles (priorité)
| Élément | Raison |
|---|---|
| `structure-robots/` (tout le dossier, dont `.env.prod`, `.env.preprod`, `.env.local`, `.env.bak`, `.env.save`) | contient des mots de passe en clair |
| `.env.example`, `.env.bak`, `.env.local`, `.env.prod`, `.env.*` à la racine | copies créées par `preprare-prod.sh` (`.env.local`, `.env.bak`) |
| `database/seeders/` (dont `data/*.csv`) | `users.csv` contient emails et hashs de mots de passe |
| `.git/` | tout l'historique, secrets compris |
| `.scripts/` (dont `tmp-data/`, `store-access-database.sh`, `export-all-data-of-database.sh`) | scripts d'accès et d'export de la BDD |

### Outillage de dev / build
`.docker/`, `docker-compose.yml`, `Makefile`, `Makefile.bak`, `Makefile.dockerSave`, `node_modules/`, `package.json`, `yarn.lock`, `webpack.mix.js`, `tailwind.config.js`, `vue.config.js`, `.babelrc`, `.prettierrc`, `.editorconfig`, `.styleci.yml`, `.php-cs-fixer.php`, `phpstan.neon`, `phpunit.xml`, `.phpunit.result.cache`, `_ide_helper.php`, `.phpstorm.meta.php`, `.idea/`, `.vscode/`, `.claude/`, `.docs/`, `.todo`, `tests/`, `src/` (plugin Vuetify, sert seulement au build), `resources/js/`, `resources/css/`, `resources/sass/`, `resources/images/`, `resources/videos/` (sources déjà compilées ou copiées dans `public/`), `server.php` (sert seulement à `artisan serve`), `README.md`, `SECURITY.md`, `manifest.json` **à la racine** (doublon, celui de `public/` est le bon), `Analyse/`, `storage/debugbar/`.

### Fichiers inutiles dans `public/`
| Élément | Raison |
|---|---|
| `public/js/*.map`, `public/css/*.map` | source maps : exposent le code source |
| `public/hot` | fichier du mode `mix watch --hot`, casse les URL d'assets s'il est présent |
| `public/main.js` | bundle webpack vide, référencé nulle part |
| `public/js/tarteaucitron/` | init faite en ligne dans `home.blade.php`, fichier non référencé |
| `public/web.config` | configuration IIS, inutile sous Apache |
| `routes/admin-bo.php` | non chargé (commenté dans `RouteServiceProvider`) |

---

## 5. Après l'envoi (SSH, dans le dossier du projet)

```bash
php artisan down                      # facultatif, si migrations
php artisan migrate --force           # seulement s'il y a de nouvelles migrations (Refonte-Laravel13 : colonnes activity_log)
php artisan storage:link              # une seule fois, si public/storage absent
php artisan optimize:clear
php artisan config:cache              # sans danger depuis C5 (plus aucun env() hors de config/)
php artisan route:cache
php artisan view:cache
php artisan up
```
Droits : `storage/` et `bootstrap/cache/` en écriture pour l'utilisateur web.

**Note C5** : les `env()` ont été remplacés par `config()` (C5), `config:cache` est donc sans danger. Le relancer après chaque modification du `.env`.

### Refonte du BO (branche `Refonte-BO`, lots B0 à B9)
- [ ] `php artisan migrate --force` : 6 tables et colonnes (textes, pages_legales, seo_pages, redirections, reglages, users.actif/totp). Les pages légales et les 241 redirections sont **pré-remplies** par la migration.
- [ ] **`.htaccess` de production : retirer les 243 lignes `RedirectPermanent`** (elles sont maintenant en base, Site > Redirections). Tant qu'elles restent, Apache les applique avant Laravel et une modification faite dans le BO sur ces adresses n'aurait aucun effet. Garder le reste du fichier (HTTPS, www, `index.php`).
- [ ] Envoyer `public/cgv/` si les PDF des CGV n'y sont pas déjà (les pages légales pointent toujours sur `/cgv/…pdf`).
- [ ] Double authentification : au choix de chacun (menu du compte → « Double authentification », QR code à scanner avec Google ou Microsoft Authenticator). `DEUX_FACTEURS_OBLIGATOIRE=true` dans le `.env` l'impose aux super admins et admins.
- [ ] Super admin qui a perdu son téléphone : `php artisan bo:reinitialiser-deux-facteurs <email>` sur le serveur.
- [ ] Le serveur doit pouvoir envoyer des emails : invitations, liens de mot de passe, alerte de changement des destinataires.
- [ ] Après déploiement : vérifier dans Site > Formulaires et destinataires que les adresses affichées (« Valeur du serveur ») sont les bonnes.

### Images (F6)
- [ ] `php artisan images:optimiser` : **simulation**, elle liste les images lourdes de `public/images/import` et le gain attendu, sans rien écrire.
- [ ] Si la liste convient : `php artisan images:optimiser --appliquer`. Les images gardent leur nom et leur format, donc aucune adresse ne change. Les originaux sont copiés dans `storage/app/images-originales/<date>/`, à supprimer une fois le site vérifié. Options : `--seuil=500` (Ko), `--largeur=2400` (px).
- Les nouvelles images envoyées par le BO sont désormais enregistrées en WebP (sauf les SVG).

## 6. Vérifications après mise en ligne
- [ ] Page d'accueil publique sans connexion (preuve que `APP_ENV=production` et qu'aucun `SITE_PRIVE=true` ne traîne dans le `.env`)
- [ ] `/trans` et `/icons` renvoient du JSON (pas d'erreur 500)
- [ ] `/sitemap.xml` et `/robots.txt` sont les versions prod
- [ ] HTTPS forcé, redirection www OK
- [ ] Connexion au BO, envoi d'une image
- [ ] Formulaire de contact : mail reçu par l'agence et le service
- [ ] `https://<domaine>/.env`, `/structure-robots/.env.prod`, `/js/front.js.map` → **404**

---

## 7. Travailler sur le site en local

### Ce qu'il faut savoir avant
- **Version de PHP : 8.3 minimum** depuis la montée en Laravel 13 (branche `Refonte-Laravel13`). `composer.json` fixe `config.platform.php` à 8.3.0 : les dépendances restent installables sur un serveur en 8.3, même si le poste tourne en 8.5.
- **Le Docker du dépôt n'est plus utilisable en l'état.** Son image PHP est passée en 8.3 (`.docker/php/Dockerfile`, non reconstruite : Docker Desktop était arrêté). Le service `app` pointe vers un service `redis` qui n'existe pas dans `docker-compose.yml`, et les images sont sur le registre GitLab `groupemo` (probablement privé). Le `Makefile` actuel (`make start`) lance de toute façon les commandes directement sur la machine, sans Docker.
- **Version retenue : PHP 8.5.12**, la dernière (MAMP 5.0.7, 23/10/2026). Testé le 2026-11-23 : Laravel démarre avec le `vendor/` existant (`artisan`, `route:list` OK, aucune erreur).
  `composer install` fonctionne en PHP 8.5 depuis Laravel 13. ⚠️ **Certificat SSL** : le PHP de MAMP n'a pas de liste d'autorités, Composer échoue alors avec « curl error 60 ». L'ancien `"disable-tls": true` de `composer.json` ne réglait rien et permettait des téléchargements non vérifiés : il est retiré. Solution : exporter les certificats racine de Windows dans un fichier PEM, puis `COMPOSER_CAFILE=<chemin du .pem> composer install` (ou `openssl.cafile=<chemin>` dans le `php.ini` de MAMP).
- **La méthode recommandée est donc MAMP ≥ 5.0.7** (Apache + MySQL + PHP 8.5.12), avec Node et Yarn installés sur la machine. MAMP 5.0.6 ne propose pas PHP 8.5 : faire la mise à jour d'abord, après avoir sauvegardé `C:\MAMP\db\mysql`.

### Installation (une seule fois)
1. **Code**
   ```bash
   git clone https://github.com/CedricPages-CNinAlps/BO-Laravel_FO-VueJs.git
   cd BO-Laravel_FO-VueJs
   git switch PREPRODUCTION        # ou la branche de travail
   ```
2. **MAMP**
   - Préférences → PHP : **8.5.12**, puis **OK**. MAMP ne garde sans préfixe que le dossier de la version active, les autres prennent un `_` devant.
   - Dans `C:\MAMP\conf\php8.5.12\php.ini`, ajouter `extension=php_fileinfo.dll` : cette extension n'est pas activée par défaut, alors que `intervention/image` en a besoin.
   - Serveur web Apache, **Document Root = `<projet>/public`** (ou un vhost `groupemo.local` → `public/`).
   - Activer l'extension `imagick` (ou mettre `IMAGE_DRIVER=gd` dans `.env`).
   - PATH utilisateur : `C:\MAMP\bin\php\php8.5.12` **avant** tout autre PHP. Variable `PHPRC=C:\MAMP\conf\php8.5.12` pour que le terminal utilise le même `php.ini` qu'Apache. `php -v` doit afficher `8.5.12`.
3. **`public/.htaccess` en local** : ne pas utiliser la version prod, qui force HTTPS et `www` et rend le site injoignable en local. Créer celui-ci, la version standard de Laravel :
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
4. **`.env`** : `cp .env.example .env`. Depuis le 2026-11-24, `.env.example` contient toutes les variables du projet, avec des valeurs locales pour MAMP (détail : [documentation.md §8](../documentation.md#8-configuration)). Pour mémoire, l'essentiel :
   ```dotenv
   APP_NAME="Groupe MO"
   APP_URL=http://localhost:8888          # port MAMP
   DB_HOST=127.0.0.1
   DB_PORT=8889                           # MySQL MAMP (3306 si modifié)
   DB_DATABASE=groupe-mo-laravel-vue
   DB_USERNAME=root
   DB_PASSWORD=root
   MAIL_HOST=127.0.0.1                    # ou Mailtrap / MailHog : ne jamais mettre le SMTP de prod en local
   MAIL_PORT=1025
   APP_LOCALE=fr
   APP_TIMEZONE=Europe/Paris
   IMAGE_DRIVER=gd                        # ou imagick si l'extension est active
   SESSION_SECURE_COOKIE=false
   DEBUGBAR_ENABLED=true

   USER_SUPER='superAdmin'
   USER_ADMIN='admin'
   USER_COMMERCE='commerce'
   USER_EDITOR='editor'
   USER_READER='reader'
   USER_RH='rh'                           # utilisé dans le code mais absent de tous les .env existants

   VAR_GLOB_GRENOBLE="Agence CMO - Grenoble"
   VAR_GLOB_CHAMBERY="Agence DMO - Chambéry"
   VAR_GLOB_NORD_ISERE="Agence EMO - Nord Isère"
   VAR_GLOB_WEB="Service Web"
   VAR_MAIL_WEB=dev@localhost             # en local : toutes les adresses de test
   VAR_MAIL_RH=dev@localhost
   VAR_MAIL_COMMERCE_GRENOBLE=dev@localhost
   VAR_MAIL_SAV_GRENOBLE=dev@localhost
   VAR_MAIL_ADMINISTRATIF_GRENOBLE=dev@localhost
   VAR_MAIL_COMMERCE_CHAMBERY=dev@localhost
   VAR_MAIL_SAV_CHAMBERY=dev@localhost
   VAR_MAIL_ADMINISTRATIF_CHAMBERY=dev@localhost

   MIX_APP_NAME="${APP_NAME}"
   MIX_APP_ENV="${APP_ENV}"
   MIX_APP_URL="${APP_URL}"
   MIX_GRENOBLE="${VAR_GLOB_GRENOBLE}"
   MIX_CHAMBERY="${VAR_GLOB_CHAMBERY}"
   MIX_NORD_ISERE="${VAR_GLOB_NORD_ISERE}"
   MIX_WEB="${VAR_GLOB_WEB}"
   ```
5. **Dépendances et clé**
   ```bash
   composer install
   php artisan key:generate
   php artisan storage:link
   yarn install --frozen-lockfile      # Node ≥ 20.19 (Vite 7) ; testé avec Node 25
   yarn build
   ```
6. **Base de données** : créer la base `groupe-mo-laravel-vue` (utf8mb4) dans phpMyAdmin (MAMP), puis au choix :
   - **Recommandé** : importer un **dump de la prod** (phpMyAdmin → Exporter). Les seeders datent de 2021 et ne reflètent plus le contenu réel. Après import, `php artisan migrate` pour les éventuelles nouvelles migrations.
   - **À défaut** : `php artisan migrate:fresh --seed` (données de 2021).
7. **Médias** : récupérer depuis la prod `public/images/import/` et `public/videos/`, sinon les images du site seront cassées.
8. **Compte BO** : en preprod/local, **tout le site est derrière une connexion** (`routes/web.php`). Créer un compte :
   ```bash
   php artisan tinker
   >>> \App\Models\User::create(['name'=>'Dev','email'=>'dev@localhost','password'=>bcrypt('motdepasse'),'role'=>'superAdmin']);
   ```
   Se connecter sur `http://localhost:8888/login`. Le BO est sous `/bo-groupe-mo/dashboard`.

### Au quotidien
| Besoin | Commande |
|---|---|
| Recompiler à chaque modification JS/CSS | `yarn dev` (serveur Vite à laisser tourner ; sinon `yarn build` après chaque modification) |
| Vider les caches après un changement de `.env`, de config ou de routes | `php artisan optimize:clear` |
| Sous MAMP (Windows) | lancer `php artisan config:cache` (et le relancer après chaque modification du `.env`) : sans cache, Apache multithread lit mal le `.env` quand plusieurs requêtes arrivent en même temps, ce qui donne des erreurs 500 et 401 aléatoires sur `/data/*` (constaté le 2026-11-24 : 6 sur 40 en parallèle, 0 sur 60 avec le cache). `php artisan config:clear` pour revenir en arrière. |
| Logs | `storage/logs/laravel.log` |
| Tests / qualité | `php artisan test` · `vendor/bin/phpstan analyse` · `vendor/bin/php-cs-fixer fix --dry-run` |
| Avant de commiter | ne pas commiter `.env`, ni `public/.htaccess` local, Les fichiers compilés (`public/build/`, `public/hot`) sont ignorés par git depuis D6 : plus besoin d'y penser. |

### Passer une évolution en production
1. Développer sur une branche issue de `PREPRODUCTION`, puis fusionner dans `PREPRODUCTION`.
2. Tester sur le serveur de preprod.
3. Fusionner dans `PRODUCTION`, puis suivre les §1 à §6 de ce document.
