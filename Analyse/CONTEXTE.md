# Contexte du projet

## Identité
- **Site** : site vitrine du Groupe MO (agences Grenoble / Chambéry, Nord-Isère en commentaire), avec catalogue produits/marques, actualités, recrutement et formulaires de contact. Logo et favicon récemment remplacés par les assets Cedevium (commit `e5a9278`).
- **Dépôt** : https://github.com/CedricPages-CNinAlps/BO-Laravel_FO-VueJs (**public**, pas un fork). Premier commit le 2021-06-16. Environ 910 commits, environ 70 branches de fonctionnalités, dont des reverts Snyk.
- **Branches clés** : `main` (par défaut), `PREPRODUCTION` (travail courant), `PRODUCTION`, `PRODUCTION-DONE`.
- **Images Docker** sur `registry.gitlab.com/groupemo/docker/*` (GitLab d'origine du projet).

## Stack
| Couche | Techno | Version | État |
|---|---|---|---|
| Back | Laravel | 13.43 *(Refonte-Laravel13, 2026-11-24 ; avant : 8.83.27)* | Maintenu |
| Runtime | PHP | ≥ 8.3 (prod), 8.5 en local, image Docker 8.3-fpm | Maintenu |
| Front public | Vue 3 + Vue Router 4 + Vuex 4 + Vuetify 3 *(Refonte-Vue3, 2026-11-24 ; avant : Vue 2.7, Vuetify 2)* | 3.5 / 3.13 | Maintenu |
| Back-office | Blade + Tailwind 3 + Bootstrap 5 + jQuery (CDN) *(Refonte-NPM, 2026-11-24 : un seul Bootstrap, Alpine retiré car inutilisé)* | 3.4 / 5.3 | OK |
| Build | Vite 7 + laravel-vite-plugin 2 *(Refonte-Vite ; avant : Laravel Mix 6 / Webpack 5)* | 7.3 | Maintenu |
| BDD | MySQL (Docker) | - | - |
| Divers | Matomo (vue-matomo, siteId 3), tarteaucitron (cookies), Leaflet (carte), Intervention Image 3, spatie/activitylog 4, spatie/honeypot 4 | | |
| Qualité | PHPStan 2 + Larastan 3, PHP-CS-Fixer, Prettier, PHPUnit 12 | | 75 tests |

## Architecture

```
Navigateur ──► routes/web.php
   │            ├─ /login, /forgot-password…  (routes/auth.php, Breeze)
   │            ├─ /bo-groupe-mo/*   [auth]  ──► Controllers ──► Blade (resources/views/contents/<module>/*)
   │            ├─ /data/<xxx>List   ──► Controllers::index() ──► JSON (Model::all())
   │            ├─ /submit, /store_file          (formulaire de contact)
   │            ├─ /trans, /icons                (traductions + SVG en JSON, publics)
   │            └─ /{vue_capture?}   ──► HomeController ──► home.blade.php ──► SPA Vue
   │
   └─ SPA Vue (resources/js/front.js → Front.vue)
        └─ au démarrage, Front.vue appelle ~19 endpoints /data/*List et remplit le store Vuex (resources/js/stores/)
        └─ pages : resources/js/components/*.vue → sections/ → subcomponents/
```

- **Nommage** : `resources/js/front.js` et `Front.vue` sont le **front public** (renommés en D3, ex-`admin.js` / `Admin.vue`). Le back-office est en Blade, avec `resources/js/backoffice.js`. `resources/js/app.js` est vide et n'est pas compilé.
- **Modules BO** (un contrôleur, un modèle et un dossier de vues chacun) : header (onglets), footer (+ logos, réseaux), agence, activity, pillar, team, employee, chantier (Construction), jumbotron, posts (+ attachments), content, product, brand, user, pictures, videos, servicescontacts, contactsaved (archives des contacts), home-page (Limit), job-offer.
- **Convention de routes BO** (pas de `Route::resource`, sauf pictures/videos) :
  `GET manage` (liste) · `GET add` · `POST add` → méthode `show()` (**qui crée**) · `GET edit/{id}` · `PUT update/{id}` · `PUT manage-update/{id}` (visibilité) · `GET show/{id}` → `view()` · `DELETE delete/{id}`.
- **Visibilité** : colonne `visibility` = chaîne `'on'` / `'null'`, et non un booléen.
- **SEO** : slug généré par `Url_Rewriting()`, copié dans 4 contrôleurs. À la suppression, une ligne `DeletedUrl` est créée pour les redirections. Sitemap via `SitemapsController`.
- **Rôles** : `users.role` est comparé à `env('USER_READER'|'USER_EDITOR'|'USER_ADMIN'|'USER_COMMERCE'|'USER_RH')`, **uniquement dans les vues Blade**.
- **Médias** : `PictureController` redimensionne avec Intervention (plusieurs largeurs) dans `storage/app/public/assets/<dossier>`. `Attachment` est polymorphe (`attachable_type` / `attachable_id`).
- **Contact** : `ContactController::submit` envoie le mail et choisit les destinataires en copie cachée selon l'agence et le service (variables `VAR_MAIL_*` lues via `env()`), puis archive dans `contacts_save`.

## Environnements et déploiement
- `structure-robots/` contient les variantes par environnement : `robots*.txt`, `sitemap*.xml`, `.env.{local,preprod,prod,bak,save}`. Les routes `webPreprod.php` / `webProd.php` ont été supprimées (D5) : un seul `routes/web.php`.
- **Différence preprod / prod** : en preprod et en local, **tout le front est derrière `auth`** (site fermé). En prod (`APP_ENV=production`), le front est public. Réglage : `config('groupemo.site_prive')`, forçable par `SITE_PRIVE` dans le `.env`.
- `Makefile` (cibles docker-compose) et `.scripts/make/project/preprare-{local,preprod,prod}.sh` : copie de `.env.<env>` vers `.env`, puis `config:cache`, `route:cache`, `view:cache`, puis `yarn prod`.
- Assets compilés **commités** dans `public/js`, `public/css` et `mix-manifest.json`.

## État du working tree au moment de l'analyse
Modifications non commitées héritées de `PREPRODUCTION`, que je n'ai pas touchées : assets recompilés, lockfiles, et un **renommage indexé `public/.htaccess` → `structure-robots/.htaccess`**. Sans `public/.htaccess`, la réécriture d'URL sous Apache tombe : à vérifier avant tout commit.

## Commandes utiles
- `make help` : liste les cibles. `make start`, `make ssh`, `make ci` (cs + phpstan + phpunit).
- `yarn dev` (serveur Vite) / `yarn build` : build Vite dans `public/build/`.
- Conventions de commit : `.docs/Git-commit-rules.md` (`type(scope): sujet`).
