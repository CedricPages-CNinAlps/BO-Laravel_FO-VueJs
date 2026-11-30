# Analyse du site

Gravité : **CRITIQUE** = exploitable aujourd'hui · **HAUTE** = bug ou faille sérieuse · **MOYENNE** = dette qui coûte · **BASSE** = confort.
Les constats marqués *(à confirmer)* sont déduits de la lecture du code, sans exécution.

**⏱ Temps de développement avec Claude** : Claude écrit le code et les tests, tu relis, testes en local et valides.
Ces temps ne comprennent pas : la recette client, le déploiement, l'attente de l'hébergeur, ni les arbitrages fonctionnels. 1 j = 7 h.

**Suivi au 2026-11-24** (branche `Analyse`) : <span style="color:red">🔴 en rouge, ce qui a été corrigé dans le code</span> · <span style="color:green">🟢 en vert, ce qui reste à faire à la main</span> (détail dans [CORRECTIFS-MANUELS.md](CORRECTIFS-MANUELS.md)).

## Synthèse des temps

| Bloc | Points | Temps estimé |
|---|---|---|
| Phase 0 : urgences sécurité | C1, C2, C3, C4, B1 | **≈ 1 j** (8 h) |
| Phase 1 : fiabiliser | C5, C6, C7, C8, B2 à B6, D4 | **≈ 4 j** |
| Phase 2 : moderniser le back | D1 back, D2, D3, D5, D6, D7 | **≈ 7 j** |
| Phase 2 : moderniser le front | D1 front, P1 à P4 | **≈ 13 à 18 j** |
| Deuxième audit (§6) | N1 à N14 | **≈ 3 h 30** |
| Troisième audit (§7) | S1 à S11 | **≈ 9 h** |
| **Total** | | **≈ 26 à 31 j** |

## 1. Sécurité

### C1. CRITIQUE : secrets réels commités dans un dépôt public · ⏱ 2 h
`structure-robots/.env.prod`, `.env.preprod`, `.env.local`, `.env.bak` et `.env.save` sont suivis par git (depuis `cc83eda`). Ils contiennent l'`APP_KEY`, les identifiants de la BDD de prod et de preprod, et les identifiants SMTP. Le dépôt GitHub est public.
- **Conséquences** : accès BDD si le port est joignable, envoi de mails au nom du domaine, et forge de cookies et de sessions avec l'`APP_KEY`.
- **À faire** : changer **tous** ces secrets (le mot de passe BDD, SMTP et l'APP_KEY doivent être régénérés). Puis retirer les fichiers du suivi, les ajouter au `.gitignore`, et purger l'historique (git filter-repo) ou passer le dépôt en privé. Supprimer les fichiers ne suffit pas : ils restent dans l'historique.
- **Également exposé** : `database/seeders/data/users.csv` (emails et hashs bcrypt de 3 comptes) est commité dans le même dépôt public. À retirer, et à purger de l'historique en même temps.
- ⏱ Retrait du suivi et `.gitignore` : 15 min · purge de l'historique et force-push : 30 min · changement des secrets chez l'hébergeur (fait par toi, Claude guide) : 1 h.

<span style="color:red">🔴 **Corrigé** (`16a0570`) : `structure-robots/.env.*` et `users.csv` retirés du suivi git, `.gitignore` complété, seeder des utilisateurs tolérant l'absence de `users.csv`.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : changer les secrets de prod et de preprod (`DB_PASSWORD`, `MAIL_PASSWORD`, `APP_KEY`) et les mots de passe des 3 comptes de `users.csv`, puis purger l'historique git ou passer le dépôt en privé. Voir CORRECTIFS-MANUELS.md §1 et §2.</span>

### C2. CRITIQUE : envoi de fichier public sans aucun contrôle → exécution de code · ⏱ 1 h
`app/Http/Controllers/ContactController.php` (`fileStore`) : en prod, `POST /store_file` est public (`webProd.php`). Le fichier est déplacé dans `public/uploads/filereceived/` **sous son nom d'origine**, sans validation de type ni de taille.
- **Scénario** : un visiteur envoie `x.php`, puis l'ouvre via `/uploads/filereceived/x.php` : PHP l'exécute sur le serveur. On peut aussi écraser un fichier existant, ou viser un autre dossier par traversée de chemin dans le nom.
- **À faire** : valider (`mimes:pdf,jpg,png,doc,docx|max:…`), stocker hors de `public/` sous un nom aléatoire, et ajouter un throttle.
- ⏱ Correctif et test : 40 min · contrôle du dossier en prod : 20 min.

<span style="color:red">🔴 **Corrigé** (`95a896a`) : validation (pdf, jpg, png, doc, docx, 2 Mo), stockage hors de `public/` sous un nom aléatoire, 5 envois par minute maximum, `.htaccess` qui bloque l'ancien dossier, téléchargement protégé dans le BO. **En plus** : `submit` pouvait joindre n'importe quel fichier du serveur au mail (`../../.env`), c'est fermé.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : contrôler `public/uploads/filereceived/` sur le serveur de prod (fichiers suspects), y envoyer le `.htaccess` et créer `storage/app/filereceived/`. Voir CORRECTIFS-MANUELS.md §3.</span>

### C3. HAUTE : formulaire de contact = relais de spam · ⏱ 45 min
`ContactController::submit` envoie le mail **à l'adresse saisie** (`$message->to($request->email)`) avec le sujet et le message saisis. Il n'y a pas de throttle, et le honeypot n'est appliqué que sur l'enregistrement d'utilisateur.
- **Scénario** : un robot envoie des milliers de mails depuis `noreply@groupe-mo.fr` vers des tiers, et la réputation du domaine est détruite.
- **À faire** : `throttle` sur `/submit` et `/store_file`, `ProtectAgainstSpam`, et pas de copie libre vers l'expéditeur (ou un accusé de réception au texte fixe).

<span style="color:red">🔴 **Corrigé** (`4199f9b`) : le message complet ne part plus qu'en interne, le visiteur reçoit un accusé au texte fixe ; 5 envois max par IP en 10 minutes ; honeypot.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : vérifier `VAR_MAIL_WEB` dans le `.env` de prod et envoyer un message de test. Voir CORRECTIFS-MANUELS.md §4.</span>

### C4. HAUTE : les rôles ne sont vérifiés que dans les vues · ⏱ 4 h
Aucun contrôleur ne vérifie le rôle : il n'y a ni policy ni gate (`AuthServiceProvider` vide), et les `@if(Auth::user()->role !== env(...))` ne font que masquer des boutons.
- **Scénario** : un compte « lecteur » envoie `PUT /bo-groupe-mo/user/manage-update/{son id}` avec `role=<admin>` et devient administrateur. Il peut aussi supprimer n'importe quel utilisateur (`DELETE user/delete/{id}`) ou modifier l'email d'un autre compte (`update-my-information/{id}` ne vérifie pas que `{id}` est bien lui).
- **À faire** : un middleware `role:` ou des Gates sur les groupes de routes, plus `abort_unless($id == auth()->id())` sur les routes « mes informations ».
- ⏱ Matrice rôles × modules, extraite des vues et validée avec toi : 1 h · middleware et routes : 2 h · tests : 1 h.

<span style="color:red">🔴 **Corrigé** (`b1d6757`) : middleware `bo.role` sur tout le BO, matrice des droits dans `config/groupemo.php` ; « mes informations » limité à son propre compte ; hiérarchie admin / super admin ; rôle `superAdmin` non attribuable.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : valider la matrice et les 4 écarts avec les anciennes vues, ajouter `USER_RH` au `.env` de prod, tester un compte de chaque rôle. Voir CORRECTIFS-MANUELS.md §5.</span>

### C5. HAUTE : `env()` hors des fichiers de config alors que la prod lance `config:cache` *(à confirmer en prod)* · ⏱ 3 h
367 appels à `env()` dans `app/`, `resources/views` et `routes`. Or `preprare-prod.sh` lance `php artisan config:cache`, et après ça `env()` renvoie `null` hors de `config/`.
- **Conséquences probables** : toutes les comparaisons de rôle valent `role !== null`, donc tout le monde voit tout. Les copies cachées du formulaire de contact (`VAR_MAIL_*`) sont vides : les demandes n'arrivent qu'à l'expéditeur, pas aux agences.
- **À faire** : déclarer ces valeurs dans un `config/groupemo.php` et remplacer les `env()` par `config()`.
- ⏱ Vérification en prod : 15 min · création de `config/groupemo.php` et remplacement : 2 h · contrôle des pages BO et du mail : 45 min.

<span style="color:red">🔴 **Corrigé** (`5ac42c9`) : 777 appels `env()` remplacés par `config()` dans 98 fichiers ; vérifié avec `config:cache` actif (rôles, menus, mails par service).</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : avant de déployer, regarder si `bootstrap/cache/config.php` existe en prod et noter le résultat ; vérifier que toutes les `VAR_MAIL_*` sont renseignées. Voir CORRECTIFS-MANUELS.md §9.</span>

### C6. MOYENNE : XSS stockée · ⏱ 3 h
- 98 `v-html` côté Vue et 37 `{!! !!}` côté Blade affichent du contenu du back-office sans filtrage (contenu riche TinyMCE). Le risque vient des comptes BO, faible si ces comptes sont de confiance.
- Les SVG sont acceptés à l'envoi (`PictureController::store`, enregistrés tels quels) : un SVG peut contenir du JS, exécuté si on l'ouvre directement.
- **À faire** : purifier le HTML à l'enregistrement (HTMLPurifier) et refuser ou nettoyer les SVG.
- ⏱ Purification à l'enregistrement : 2 h · SVG : 30 min · nettoyage des contenus existants (commande artisan) : 30 min.

<span style="color:red">🔴 **Corrigé** (`d42401c`) : DOMPurify à l'affichage (directive `v-safe-html` à la place des 98 `v-html`), CSP sur les SVG de `public/images/import`, dossier d'envoi des images validé. **En plus** : le message du visiteur était inséré sans échappement dans le mail interne, c'est corrigé.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : envoyer `public/images/import/.htaccess`, vérifier que `mod_headers` est actif, parcourir le site public pour contrôler la mise en forme. Voir CORRECTIFS-MANUELS.md §6.</span>

### C7. MOYENNE : les endpoints `/data/*List` exposent tout · ⏱ 1 h 30
Ils renvoient `Model::all()`, **y compris les éléments hors ligne** (`visibility='null'`) : brouillons d'articles, offres d'emploi non publiées, etc. Le filtrage se fait dans le navigateur.
- **À faire** : `where('visibility','on')` côté serveur, et ne sélectionner que les colonnes utiles.

<span style="color:red">🔴 **Corrigé** (`e027abd`) : les 10 listes publiques qui ont une colonne `visibility` ne renvoient plus que les éléments en ligne (`limitsList` volontairement inchangée). Colonnes : rien de sensible, réduction reportée à P1.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : vérifier la page d'accueil, le menu, les pages Équipe et Recrutement. Voir CORRECTIFS-MANUELS.md §7.</span>

### C8. BASSE · ⏱ 1 h au total
- `POST /changePassword` sans middleware `auth` (`routes/auth.php`) : erreur 500 si on l'appelle sans session. Pas exploitable, mais à corriger. ⏱ 5 min
- `AttachmentController::store` instancie une classe donnée par la requête (`attachable_type`). Accessible seulement aux comptes BO, et limité aux classes qui ont `attachments()`. À restreindre par une liste blanche (morph map). ⏱ 20 min
- Le clic droit est désactivé (`document.oncontextmenu`) : nuisible pour l'accessibilité, et ne protège rien. ⏱ 5 min
- Matomo est configuré avec `requireConsent: false` alors que tarteaucitron est présent : à vérifier côté RGPD. ⏱ 30 min

<span style="color:red">🔴 **Corrigé** (`997fde6`) : `POST /changePassword` sous `auth`, liste blanche des pièces jointes (et vrai statut 422), clic droit réactivé.</span>  
<span style="color:green">🟢 **Reste à faire, en manuel** : **décider pour Matomo** (option A, B ou C) : vue-matomo traque sans consentement. Voir CORRECTIFS-MANUELS.md §8.</span>

## 2. Bugs et fragilités
- **B1** : `public/.htaccess` déplacé vers `structure-robots/` (modification indexée, non commitée). Si c'est commité en l'état, les URL de la SPA donneront des 404 sous Apache. · ⏱ 10 min  
  <span style="color:red">🔴 **Corrigé** (`0fec37d`) : version prod rangée dans `structure-robots/.htaccess`, version locale non versionnée.</span>  
  <span style="color:green">🟢 **Reste à faire, en manuel** : sur le serveur, garder le `public/.htaccess` de prod (copie dans `structure-robots/.htaccess`), ne jamais déployer sans.</span>
- **B2** : `find($id)` sans `OrFail` partout : un id inexistant donne une erreur 500 au lieu d'une 404 (ex. `PostController::destroy` lit `$deletePost['urlSEO']` sur `null`). · ⏱ 1 h  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-bugs-et-fragilités`) : 86 `find($id)` remplacés par `findOrFail($id)` dans 21 contrôleurs. Seul `AttachmentController` garde `find`, car il gère lui-même l'absence (réponse 422).</span>
- **B3** : génération de slug (`PostController::show` et les 3 copies) : boucle de 25 essais avec 50 requêtes. Au-delà de 25 doublons, `urlSEO` reste vide. · ⏱ 45 min (factorisation incluse)  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-bugs-et-fragilités`) : classe unique `App\Support\Slug` (les 4 copies sont supprimées, dont celle de `PictureController`, jamais appelée). Une seule requête, numérotation sans limite. Format des slugs identique à l'ancien, vérifié sur les 492 noms de la base locale. Un nom de base présent en double n'est plus réutilisé tel quel.</span>
- **B4** : quasiment aucune validation dans le BO (15 `validate()` pour plus de 20 contrôleurs). Une valeur vide peut casser le front. · ⏱ 1 j (FormRequest pour 20 modules)  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-bugs-et-fragilités`) : validation dans 54 méthodes de 19 contrôleurs, règles tirées du schéma de la base (obligatoire, longueur, type, clé étrangère existante, visibilité `on`/`null`). Messages en français, affichés en haut de chaque page du BO. Les 1 108 lignes de la base locale passent les règles. Agence « MO Shop » : adresse, horaires, téléphone et mail facultatifs.</span>  
  <span style="color:green">🟢 **Reste à faire, en manuel** : tester un ajout et une modification dans quelques modules du BO. En cas d'erreur, les champs saisis ne sont pas réaffichés (les vues n'utilisent pas `old()`).</span>
- **B5** : `'200'` passé en chaîne comme statut HTTP (`ContactController::submit`), et des imports inutilisés ou erronés (`PHPUnit\Framework\isEmpty`, `MongoDB\BSON\fromJSON`, `shell_exec`). · ⏱ 20 min  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-bugs-et-fragilités`) : statut `200` en entier ; 11 imports inutiles retirés dans 10 fichiers (les 4 cités plus 7 trouvés par `php-cs-fixer`, règle `no_unused_imports`). Il n'en reste aucun dans `app/`.</span>
- **B6** : la même route `attachments.store` est déclarée 5 fois dans des préfixes différents, et seule la dernière garde son nom. · ⏱ 20 min  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-bugs-et-fragilités`) : une seule route `POST bo-groupe-mo/attachments` dans les 3 fichiers de routes (16 doublons retirés : 6 + 6 + 4 en prod). Avant, la page d'édition d'un article envoyait ses images vers `product/attachments` (`content/attachments` en prod). Ajoutée à la matrice des droits : super, admin, éditeur.</span>

## 3. Dette technique
- **D1, fin de support** : PHP 7.4, Laravel 8, Vue 2, Vuetify 2, PHPStan 0.12 ne reçoivent plus de correctifs de sécurité. Il y a aussi des dépendances npm en double (bootstrap + tailwind + vuetify, `popper.js` + `@popperjs/core`, jquery).
  - ⏱ Back (PHP 8.2+, Laravel 8 → 10 → 11, image Docker, PHPStan) : **3 j**  
    <span style="color:red">🔴 **Corrigé** (branche `Refonte-Laravel13`, depuis `Analyse-Refonte`) : **Laravel 13.43**, PHP ≥ 8.3 (choix de l'utilisateur : Laravel 11 n'a plus de correctifs de sécurité depuis mars 2026, et la prod a PHP ≥ 8.3). Saut direct de 8 à 13 en gardant la structure Laravel 8 (`Kernel`, `RouteServiceProvider`…), que Laravel 13 accepte toujours, puis application des guides de montée 9 à 13. **Paquets** : 10 retirés, car inutilisés (`doctrine/dbal`, `laracasts/utilities`, `laravel/ui`, `laravel/breeze`, `renatomarinho/laravel-page-speed`, `robbrazier/piwik`, `spatie/schema-org`, `spatie/laravel-disable-floc`, `webpatser/laravel-uuid`, `guzzlehttp/psr7` en direct) ou intégrés à Laravel (`fideloper/proxy`, `fruitcake/laravel-cors`) ; `laravelcollective/html` (abandonné, 94 appels dans 14 vues) remplacé par `App\Support\Form`, qui produit le même HTML (test comparé au rendu d'origine) ; `laravel/helpers` retiré (il entre en conflit avec Laravel 13 sur `array_first`), au profit de `Str::limit`, `Arr::sort` et `str_ends_with` ; Intervention Image 2 → 3, activitylog 3 → 4, honeypot 3 → 4, PHPUnit 9 → 12, Larastan 0.7 → 3. Image Docker en 8.3, Node 22. Vérifié : 75 tests au vert, 102 pages GET parcourues en super admin sur la base locale sans aucune erreur 500, redimensionnement GD contrôlé.</span>  
    <span style="color:green">🟢 **Reste à faire, en manuel** : voir [CORRECTIFS-MANUELS.md](CORRECTIFS-MANUELS.md) §10 (PHP du serveur, migration `activity_log`, `composer install` sur le serveur).</span>
  - ⏱ Front (Vue 3, Vuetify 3, Vite, ~8 200 lignes de composants) : **10 à 15 j**. C'est le plus gros poste, à arbitrer face à une réécriture en Blade.  
    <span style="color:red">🔴 **Vite : fait** (branche `Refonte-Vite`). Laravel Mix, webpack et Babel remplacés par Vite 7 et `laravel-vite-plugin` 2 ; Vite 8 viendra avec Vue 3, car le greffon Vue 2 s'arrête à Vite 7. Sortie dans `public/build/`, chargée par `@vite()` dans les vues ; variables `MIX_*` gardées telles quelles (`envPrefix`), donc rien à changer dans les `.env`. jQuery passe en script classique dans le layout du BO, car les scripts en ligne des vues l'appellent avant les modules de Vite. Navigateurs visés : 2020-2021 (iOS 14+), au lieu d'IE11 et Safari 10 avec Babel. Vérifié dans Chrome (headless) : 9 pages publiques, dont l'arrivée directe sur une marque, un produit et un article, et 6 pages du BO, dont des formulaires à scripts jQuery et une recherche filtrée ; aucune erreur due à la migration. Reste Vue 3 + Vuetify 3 (branche `Refonte-Vue3`).</span>  
    <span style="color:red">🔴 **Vue 3 + Vuetify 3 : fait** (branche `Refonte-Vue3`). Vue 3.5, Vuetify 3.13 (composants importés à la demande), Vue Router 4, Vuex 4 (même API, stores inchangés), `@vue-leaflet/vue-leaflet`, Vite 8 ; vue-meta retiré (il ne posait que `lang` et `charset`, déjà dans la page Blade). Conversion automatique des templates (attributs et classes Vuetify 2 → 3), puis reprise à la main : survols (`v-hover`), voiles (`v-overlay`), listes, autocomplétion, fenêtre de dialogue, filtres Vue 2, `v-for` + `v-if`, styles visant d'anciennes classes. **Régression évitée** : Vue Router 4 ignore les paramètres absents de l'URL, qui servaient à pré-remplir le formulaire de contact (depuis un produit, une marque, une agence, une offre) et le catalogue ; ils passent désormais par `history.state`. Rendu comparé page par page avec des captures Vue 2 (13 pages, bureau et mobile) : mêmes mises en page, à quelques pixels près. Les écarts restants viennent des images absentes en local, que Vuetify 3 réserve au lieu de les masquer. 9 scénarios d'interaction validés dans Chrome (survol, filtre, pagination, pré-remplissage, menu mobile, retour en haut, envoi du formulaire). `front.js` : 1 013 Ko → 231 Ko (75 Ko compressé).</span>
  - ⏱ Ménage des dépendances npm : 2 h  
    <span style="color:red">🔴 **Fait** (branche `Refonte-NPM`). 17 paquets retirés, aucun n'était importé : `jquery`, `popper.js`, `lodash`, `alpinejs` (seulement dans des vues Breeze jamais incluses, et jamais démarré), `vue-toast-notification` (Vue 2), `tarteaucitronjs` (chargé depuis le CDN), `roboto-font`, `@fontsource/fira-sans`, `tailwindcss-plugins`, `@types/leaflet`, `deepmerge`, `cross-env`, et 5 versions figées pour des failles de webpack (`browserslist`, `cookie`, `cross-spawn`, `elliptic`, `http-proxy-middleware`) ; `resolutions` (sass pour Vuetify 2) retiré. **Le BO chargeait trois Bootstrap** : 5.3 (npm), une copie de 5.1.3 + Popper 2 dans `resources/js/resources/`, et 4.0 + Popper 1 depuis le CDN, ce dernier pour 2 menus déroulants écrits en syntaxe Bootstrap 4 (`data-toggle`). Il n'en reste qu'un (5.3, npm) ; les 2 menus passent en `data-bs-toggle` ; le CSS vient du paquet au lieu de la copie. axios chargé une 2e fois depuis unpkg sans version figée : retiré (le bundle le fournit déjà à `editor.js`). Fichiers morts retirés : `vue.config.js`, `resources/js/app.js`, `resources/sass/*.scss` (gardé : `resources/sass/page-groupe-standby/.htaccess`, page de maintenance). `yarn.lock` régénéré dans les plages de `package.json` (`dompurify` et `sass` débloqués) : **`yarn audit` passe de 123 failles à 0**. Vérifié : menus déroulants et menu replié du BO, 9 scénarios du site public, envoi du formulaire, 75 tests, build sans avertissement.</span>
- **D2, duplication** : 20 modules CRUD copiés-collés (contrôleur de 130 à 220 lignes et 6 à 7 vues chacun), `Url_Rewriting` en 4 exemplaires, la chaîne de visibilité recopiée partout. · ⏱ 2 j (factorisation progressive, sans tout réécrire)  
  <span style="color:red">🔴 **Corrigé en partie** (branche `correctifs-dette-technique`) : les blocs répétés dans 10 contrôleurs ou plus sont factorisés. Bascule publier/dépublier → `Controller::toggleVisibility()` (13 contrôleurs, dont les images, qui n'avaient aucune validation) ; libellés du filtre de visibilité → `Visibility::LABELS` (10) ; listes de dossiers → `ImportFolders::names()` (25). `Url_Rewriting` (B3) et la visibilité (D3) l'étaient déjà. Contrôleurs : 3 958 → 3 754 lignes ; HTML des 74 pages du BO identique avant/après.</span>  
  <span style="color:red">🔴 **Vues : blocs communs factorisés** (branche `Analyse-Securite-N1-N2`). 7 composants Blade anonymes dans `resources/views/components/bo/` : `no-access` (refus d'accès, 27 vues), `delete-form` (bouton Supprimer, 45), `image-preview` (aperçu de l'image choisie et son script, 22), `visibility-fields` et `visibility-icon` (publier / dépublier dans les listes, 11 et 13), `update-button` (11) et `add-button` (16). Vues du BO : 13 514 → 12 396 lignes (−1 118, composants compris : 74 lignes). **Vérifié** : HTML de toutes les pages GET du BO comparé avant/après pour **chacun des 6 rôles** (97, 96, 79, 53, 50 et 60 pages), blancs normalisés : identique, sauf l'apostrophe de « offre d'emploi » désormais encodée (`&#039;`, même affichage) ; formulaires des pages `added…`/`edited…` (non accessibles en GET) comparés par rendu direct ; `view:cache` compile toutes les vues ; 80 tests.</span>  
  <span style="color:green">🟢 **Reste** : la structure des pages (en-tête, tableau des listes, champs des formulaires) varie trop d'un module à l'autre pour un composant commun sans réécriture ; `destroy()` et les filtres de recherche des contrôleurs, courts. Variantes laissées telles quelles car leur texte diffère à l'écran : 2 « Mettre à jour » (une espace), le bouton de publication des équipes (avec libellé). Fautes d'origine conservées à l'identique : « la nouveau logo », « la nouvelle product ».</span>
- **D3, conventions trompeuses** : `show()` crée, `view()` affiche, `admin.js` désigne le front public. Visibilité stockée en chaînes `'on'`/`'null'`. · ⏱ 1 j (renommages, migration booléenne)  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-dette-technique`) : méthodes renommées selon Laravel (`store` crée, `show` affiche), méthodes mortes supprimées ; `admin.js`/`Admin.vue` → `front.js`/`Front.vue`. Visibilité **centralisée sans migration** (choix de l'utilisateur) : constantes `App\Support\Visibility`, scope `visible()` (trait `HasVisibility`, 13 modèles), une seule règle de validation. Les valeurs en base ne changent pas.</span>
- **D4, tests** : seuls les tests Breeze par défaut existent. Aucun test métier (contact, slugs, visibilité, rôles). · ⏱ 1 j (socle de tests métier)  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-dette-technique`) : `php artisan test` lance toute la suite, **67 tests au vert** (contact, envoi de fichiers, rôles, validation, visibilité, slugs, 404, inscription fermée, plus les tests Breeze). Débloqué en réparant 4 migrations (`$table->date()` sans nom de colonne, au lieu de `timestamps()`), en créant `tests/Unit` (déclaré mais absent) et en supprimant `AttachmentTest`, qui testait un système de pièces jointes jamais écrit. Les migrations reproduisent désormais la base réelle, colonne par colonne.</span>
- **D5, config par copie de fichiers** : routes et `.env` différents par environnement, échangés par script (`structure-robots/`). La preprod n'exécute donc pas les mêmes routes que la prod. · ⏱ 2 h  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-dette-technique`) : un seul `routes/web.php`, `webProd.php` et `webPreprod.php` supprimés. Leur seule vraie différence (site public derrière `auth` en preprod) passe par `config('groupemo.site_prive')` : fermé partout sauf si `APP_ENV=production`, forçable par `SITE_PRIVE`. Scripts `preprare-*.sh` mis à jour. Les `.env`, `robots*.txt` et `sitemap*.xml` restent par environnement, ce qui est normal.</span>  
  <span style="color:green">🟢 **Reste à faire, en manuel** : au premier déploiement, vérifier que la prod a bien `APP_ENV=production` (sinon le site public serait fermé) et la preprod `APP_ENV=local` ; lancer `php artisan route:clear` (ou `route:cache`) sur chaque serveur.</span>
- **D6, assets compilés commités** : conflits permanents sur `public/js` et les lockfiles (cf. le working tree actuel). Le README est celui de Laravel par défaut. · ⏱ 3 h (build au déploiement et scripts)  
  <span style="color:red">🔴 **Corrigé** (branche `correctifs-dette-technique`) : `admin.js`, `backoffice.js`, `app.css`, `mix-manifest.json` et leurs `.map`/`.LICENSE.txt` ne sont plus suivis (ignorés par git, toujours produits par `yarn dev`/`yarn prod`). Un seul fichier de verrouillage : `yarn.lock` (`package-lock.json`, périmé, et `package.old.json` supprimés). Vrai README. `public/js/editor.js`, écrit à la main, reste versionné.</span>  
  <span style="color:green">🟢 **Reste à faire, en manuel** : toujours lancer `yarn build` avant un envoi en prod et envoyer `public/build/` (Publication.md §1). Après un `git clone` ou un passage par une ancienne branche, recompiler (`yarn build`, ou `yarn dev` pendant le développement). *(Mis à jour après Refonte-Vite : `yarn prod` et Laravel Mix n'existent plus.)*</span>
- **D7** : environ 70 branches distantes anciennes, dont des reverts Snyk. · ⏱ 1 h 30 (ménage des branches 30 min et README 1 h)  
  <span style="color:red">🔴 **Annulé** (2026-11-23) : choix de garder toutes les branches et tout l'historique. Le README a été écrit avec D6.</span>

## 4. Performance
- **P1** : au chargement de la SPA, ~19 requêtes `/data/*List` qui renvoient chacune une table complète. Tout est chargé avant l'affichage de la première page, même ce qui ne sert pas. · ⏱ 1 j (chargement par page)  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Performance`) : plus aucun chargement global au démarrage. Chaque liste est demandée au serveur à sa première lecture par un composant, puis gardée en mémoire (`resources/js/stores/lazyList.js`) ; les ~35 composants n'ont pas changé, ils lisent toujours `store.getters[...]`. D'après le code, une page en demande de 9 à 13 au lieu de 19, en parallèle et non plus à la file. Les pages de détail (article, produit, marque) attendent leurs listes avant de s'afficher (`meta.lists` sur la route), ce qui répare au passage l'arrivée directe sur leur URL, qui plantait (`selectBrand[0]` indéfini). `Header.vue` chargeait tous les produits sur chaque page pour un calcul jamais affiché : supprimé. Colonnes renvoyées inchangées.</span>  
  <span style="color:green">🟢 **Reste à faire, en manuel** : vérifier en local (MAMP lancé) l'accueil, une marque, un produit et un article, en ouvrant l'URL directement puis en naviguant depuis l'accueil ; onglet Réseau : seules les listes `/data/*` utiles à la page doivent partir.</span>
- **P2** : `Picture::all()` est chargé dans chaque formulaire d'édition (posts, produits…). Ça grossira avec la médiathèque. · ⏱ 2 h  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Performance`) : scope `Picture::forPicker($dossiers, $imagesActuelles)` dans 12 contrôleurs (22 formulaires d'ajout et d'édition). Seuls `name` et `path` sont lus, et seulement pour les dossiers que le formulaire propose (ceux déjà testés par la vue), plus les images déjà choisies, dont le nom s'affiche sous « Image actuelle ». Les vues Blade n'ont pas changé. Le sitemap garde `Picture::all()` : il a besoin de toutes les images. Test : `tests/Feature/PicturePickerTest.php`.</span>
- **P3** : le rendu côté client seul (SPA sans SSR) pèse sur le SEO d'un site vitrine, même avec vue-meta et le sitemap. · ⏱ 2 h pour l'évaluation · 2 à 3 j pour la mise en place d'un prérendu  
  <span style="color:red">🔴 **Évalué** (branche `Analyse-Performance`). Constat : le serveur renvoie la même page pour toutes les URL, un `<div id="app">` vide avec le titre et la description de l'accueil ; le vrai titre n'est posé qu'ensuite, en JavaScript (`document.title`). Google exécute le JavaScript et finit par indexer les pages, mais en différé. En revanche, les aperçus de lien (LinkedIn, Facebook, messageries) et les autres moteurs voient tous l'accueil : partager un article affiche « Accueil Groupe MO ». Options : (a) **prérendu au build** : écarté, car le contenu change depuis le BO sans nouveau build ; (b) **SSR Vue 2** : écarté, car il faut Node sur le serveur et Vue 2 n'est plus maintenu (D1) ; (c) **méta par URL côté Laravel** : `HomeController` lit l'URL et remplit, dans `home.blade.php`, `<title>`, description, `og:*` et `canonical` à partir de l'article, du produit ou de la marque en base, ce qui couvre les aperçus et les autres moteurs pour ≈ 1 j ; (d) **rendu Blade complet** (contenu HTML servi par Laravel) : à décider avec la refonte du front (D1).</span>  
  <span style="color:red">🔴 **Option (c) faite** (branche `Analyse-Securite-N1-N2`, à la demande de l'utilisateur). `HomeController` lit l'URL et remplit dans `home.blade.php` : `<title>` (il n'y en avait pas), `description`, `canonical`, `og:title/description/url/image`, `twitter:card`. Articles (`urlSEO`), produits (`/nos-produits/…` et `/nos-marques/…/…`), marques, et les 12 pages fixes avec les mêmes titres que les composants Vue (préfixe « Preprod » conservé). Description tirée du résumé ou de la description, sans HTML, 200 caractères. Élément absent ou hors ligne : méta de l'accueil (un brouillon ne fuit pas). Pas d'`og:image` pour les SVG (logos de marques), que les réseaux n'affichent pas. Au passage (N14) : `HeaderOnglet::all()`, chargé à chaque page sans être utilisé, retiré. Tests : `SeoMetaTest` (3 cas) ; vérifié sur la base locale avec `curl` (sans JavaScript).</span>  
  <span style="color:green">🟢 **Reste** : (d) rendu Blade complet, seulement si le référencement le demande encore. Une URL inconnue renvoie toujours 200 avec les méta de l'accueil (le site Vue redirige) : un vrai 404 serait mieux pour Google.</span>
- **P4** : tous les composants de page sont dans un seul bundle (`require()` sans découpage par route). · ⏱ 30 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Performance`) : les 16 pages sont chargées à la demande (`import()` par route), dans `public/js/chunks/` (ignoré par git, comme `front.js`). `front.js` en prod : 2,13 Mo au lieu d'environ 2,7 Mo (pages comprises) ; Leaflet (200 Ko) n'est plus téléchargé que sur `/agences`. Le reste de `front.js` est surtout Vuetify, chargé en entier : à traiter avec D1.</span>  
  <span style="color:green">🟢 **Reste à faire, en manuel** : au déploiement, envoyer `public/build/` en entier (pages découpées comprises, `manifest.json`) ; `public/js/chunks/` et `mix-manifest.json` n'existent plus depuis Refonte-Vite (Publication.md §1).</span>

## 5. Points positifs
- Structure BO homogène : une fois un module compris, on les comprend tous.
- Gestion des URL supprimées (`DeletedUrl`) pour le SEO, sitemap, honeypot, activitylog.
- Outillage présent (Makefile, Docker, PHPStan, CS-Fixer) même s'il est peu exploité.
- Règles de commit documentées.

## 6. Deuxième audit (2026-11-23, après les correctifs C1 à D6)

Points nouveaux, absents de la première analyse. Vérifiés dans le code ou sur la base locale. <span style="color:red">🔴 **Tous traités**</span> (N1, N2 : branche `Analyse-Securite-N1-N2` ; N3 à N14 : branche `Analyse-Audit2`). N5 a été revu : son constat initial était faux.

### À corriger en priorité
- **N1. HAUTE : l'envoi de vidéos permet d'exécuter du code** (`VideoController::store`). Vidéo et image d'aperçu sont enregistrées dans `public/videos/` avec **l'extension donnée par le client** (seul le contenu est contrôlé). Un compte éditeur peut envoyer une vraie vidéo nommée `x.php`, qu'Apache exécute via `/videos/x.php`. Même faille que C2, côté BO. **À faire** : `hashName()` (nom aléatoire, extension tirée du contenu) et `.htaccess` qui interdit PHP dans `public/videos/`. · ⏱ 30 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Securite-N1-N2`). Vidéo et aperçu nommés par `hashName()` : 40 caractères aléatoires, extension tirée du contenu (une vraie vidéo nommée `piege.html` devient `….mp4`). Nuance : Laravel refusait déjà les extensions PHP (`php`, `phtml`, `phar`…) dans les règles `mimes`/`mimetypes` ; restaient `.html` (XSS stockée sur le domaine), `.pht`, `.shtml`, `.svg`… `public/videos/.htaccess` interdit en plus tout script dans le dossier (anciens fichiers compris) et protège les aperçus SVG comme C6. `Name_Rewriting` (copie oubliée en B3) supprimé.</span>
- **N2. HAUTE : supprimer une image peut effacer le fichier d'une autre** (`PictureController::destroy`). Le fichier est supprimé par son **nom** dans tous les dossiers d'import, sans vérifier qu'une autre image l'utilise. Cas réels en base : 651/652, 653/654, 655/656 partagent chacune leur fichier. **À faire** : supprimer `public_path($picture->path)` seulement si aucune autre ligne n'a le même `path`. · ⏱ 20 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Securite-N1-N2`). Seul le fichier de l'image (`path`) est effacé, et seulement si aucune autre ligne ni aucune vidéo (aperçu) ne l'utilise. **Même défaut trouvé dans `VideoController::destroy`** : l'aperçu d'une vidéo peut être une image de la médiathèque (`/images/import/post-articles/…`, cas réels en base), qu'il effaçait ; il n'efface plus que les aperçus envoyés avec la vidéo (`/videos/…`). Tests : `MediaFilesTest` (3 cas).</span>
- **N3. MOYENNE : deux envois d'image dans la même seconde s'écrasent** (`PictureController::store`, nom = `date('YmdHis')`). Un double-clic crée deux lignes pour un seul fichier : c'est l'origine des doublons de N2. **À faire** : ajouter une partie aléatoire au nom. · ⏱ 10 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). Nom = date + 6 caractères aléatoires (`20261124153000-k3f9qa.png`) ; extension tirée du contenu, comme N1 (avant : celle du client, qui décidait aussi si le fichier était traité comme un SVG). Date lue par `now()` pour que le test puisse la figer. Tests : deux envois dans la même seconde (échoue sans le correctif), PNG nommé `.html`.</span>
- **N4. MOYENNE : la description d'une image n'est jamais enregistrée** (`Picture::$fillable` = `name`, `image`). Le formulaire envoie `detail`, ignoré en silence, alors que le BO affiche « mise à jour avec succès ». **À faire** : `detail` à la place de `image` dans `$fillable`. · ⏱ 5 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). `$fillable` = `name`, `detail` ; `update()` n'enregistre plus que ces deux champs. Les 757 descriptions déjà en base venaient de la création, qui les écrivait bien. Règle au passage **N7 pour les images** (plus de fichier traité à la modification, le champ était commenté dans le formulaire). Test : `MediaFilesTest`, en échec sans le correctif.</span>
- **N5. MOYENNE : le sitemap publie les contenus hors ligne** (`SitemapsController`, `Modele::all()`). Brouillons, 93 marques et 72 images masquées sont proposés à Google, qui indexe des pages désormais vides (C7). **À faire** : `Modele::visible()->get()`. · ⏱ 15 min  
  <span style="color:red">🔴 **Corrigé, constat revu** (branche `Analyse-Audit2`). En rendant le sitemap sur la base locale : la vue filtrait **déjà** les éléments hors ligne (0 des 93 marques masquées listée) ; le constat venait de la lecture du contrôleur seul (`Modele::all()`). Les vrais défauts : (1) **images inversées** : `<loc>` contenait l'adresse du fichier image et `<image:loc>` celle de la page, soit ~750 « pages » qui étaient des images ; (2) **vidéos** déclarées avec le fichier `.mp4` comme page ; (3) **URL de connexion du BO** listée ; (4) `<lastmod>` des images entouré d'espaces. Désormais une `<url>` par page publique (276, toutes uniques), avec ses images (`<image:image>`, un fichier partagé listé une fois) et ses vidéos rattachées à l'article qui les montre (11 sur 11, `content_loc` = fichier). Pages du menu gardées même si l'onglet est masqué (la page existe toujours). Test : `SitemapTest`, en échec sur l'ancienne version.</span>  
  <span style="color:red">🔴 **Décidé et fait, puis revu le 2026-11-29** : les redirections 301 de `/nos-produits` vers la boutique avaient d'abord été gardées, et le sitemap écartait `/nos-produits`. Le 2026-11-29, l'utilisateur a demandé de supprimer la redirection du catalogue (`/nos-produits` et tout ce qui est dessous). Elle est retirée de la table des redirections, de son import et du `.htaccess` de prod, où elle est commentée (commit `7bcdc52`). Les redirections fiche par fiche vers la boutique restent. Le sitemap écarte désormais toute adresse qui a une règle dans Site → Redirections ; il liste donc de nouveau le catalogue et ses fiches.</span>
- **N6. MOYENNE : cookie de session de prod sans l'option `Secure`** (`SESSION_SECURE_COOKIE=false` dans `.env.prod`). Le cookie part en clair sur la première requête `http://`, avant la redirection HTTPS. **À faire** (manuel, serveur) : `SESSION_SECURE_COOKIE=true` puis `php artisan config:cache`. Garder `false` en local (MAMP en `http`). · ⏱ 5 min  
  <span style="color:red">🔴 **Corrigé dans le code** (branche `Analyse-Audit2`), sans attendre l'action manuelle : `config/session.php` rend le cookie `Secure` dès que `APP_URL` commence par `https://` (prod et preprod), même si le `.env` du serveur contient encore `SESSION_SECURE_COOKIE=false` ; en local (MAMP, `http://`), le `.env` décide toujours. Vérifié que la prod et la preprod sont bien en `https` avec redirection forcée (`structure-robots/.htaccess`). Test : `SessionCookieTest` (en-tête `Set-Cookie` réel), en échec sans le correctif.</span>

### À corriger ensuite
- **N7. Modification d'image ou de vidéo** (`PictureController::update`, `VideoController::update`) : `update($request->all())` écrirait le **chemin temporaire PHP** d'un fichier envoyé. Branche inactive aujourd'hui (champ fichier commenté), mais piégée. **À faire** : `$request->only('name', 'detail')`. · ⏱ 10 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). Images avec N4 ; vidéos : `update()` n'enregistre plus que `name` et `detail`, `Video::$fillable` idem. C'était pire que prévu côté vidéo : un fichier `video` remplaçait le modèle par le fichier, d'où une erreur 500 (`File::update does not exist`). Le formulaire n'envoie aucun fichier. Test : `MediaFilesTest`, en échec sur l'ancien code.</span>
- **N8. Aucun test sur l'envoi et la suppression d'images et de vidéos** : N1 à N4 n'ont été trouvés qu'à la lecture. **À faire** : un test par cas, sur le modèle de `ContactUploadTest`. · ⏱ 1 h  
  <span style="color:red">🔴 **Fait** (branche `Analyse-Audit2`). 9 tests sur les images et vidéos, écrits au fil de N1 à N7 (`MediaFilesTest`, `PictureUploadTest`) : envoi (redimensionnement, nom unique, extension tirée du contenu, nom de vidéo), modification (image, vidéo), suppression (fichier partagé, homonyme, aperçu de vidéo), et refus des envois piégés (PHP déguisé en image ou en vidéo, dossier `../`). Tous sauf un vérifiés en échec sur l'ancien code. L'envoi réel d'une vidéo est ignoré sur ce poste (l'antivirus bloque la création d'un `.mp4` par PHP).</span>
- **N9. Changement de mot de passe à 6 caractères** (`NewPasswordController::changePassword`, `min:6`) alors que la création de compte exige `Password::defaults()` (8). **À faire** : même règle partout. · ⏱ 5 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). `changePassword` utilise `Password::defaults()` comme la création de compte (`RegisteredUserController`, `UserController`) et la réinitialisation. Test : `ChangePasswordTest` (6 caractères refusés, 8 acceptés), en échec sur l'ancien code.</span>
- **N10. 6 méthodes `…LimitUpdate` identiques** (`LimitController`), qui ne diffèrent que par la page de retour ; route `post-update` déclarée 3 fois. **À faire** : une méthode, `return back()`. · ⏱ 20 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). Une méthode `limitValueUpdate` au lieu de 6 ; chaque route garde son URL et indique sa page de retour (`->defaults('back', …)`), plus sûr que `back()` qui dépend de l'en-tête `Referer`. Les 3 `post-update` avaient en fait des préfixes différents (`posts/`, `home-page/`, `limits/`) : seul `limits/post-update` ne servait à rien (aucune vue), il est retiré. Test : `LimitUpdateTest` (6 formulaires, valeur enregistrée et page de retour).</span>
- **N11. Appel `save-form` inutile à chaque contact** (`FormMixin.js`, `ContactSaveController::create`) : n'enregistre rien (code commenté), refusé aux visiteurs en prod (route du BO), et fait une vérification DNS. `submit` fait le vrai travail. **À faire** : supprimer l'appel, la route et la méthode. · ⏱ 15 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). Appel retiré de `FormMixin.js`, route `contactsaved/save-form` et méthode `ContactSaveController::create` supprimées (−45 lignes). Vérifié avant : c'est bien `/submit` (`ContactController`) qui archive le contact. Test : `ContactSubmitTest` (une seule archive par envoi, l'ancienne route ne répond plus).</span>
- **N12. Code mort : `ImageController`, `ImageRepository`, modèle `Image`** (133 lignes) : aucune route, table `images` absente de la base. **À faire** : supprimer, avec une migration pour la table. · ⏱ 15 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). `ImageController`, `ImageRepository` et le modèle `Image` supprimés (99 lignes, plus aucune référence). Migration `2026_11_24_000001_drop_unused_images_table` : la table n'est supprimée **que si elle est vide** ; si la prod y a des lignes, elle est conservée et la migration l'affiche (rien n'est détruit). En local, la table était déjà absente alors que sa migration de création est marquée « Ran ». Test : `DropImagesTableTest` (vide → supprimée, remplie → conservée).</span>

### Confort
- **N13. Références d'offres d'emploi en double possibles** (`JobController`, `'MO-'.date('dmYis')` sans l'heure). **À faire** : `date('dmYHis')`. · ⏱ 2 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Audit2`). Référence `MO-` + `dmYHis` (heure ajoutée), date lue par `now()` pour que le test la fige. Les références existantes ne changent pas (aucun doublon en base). Test : `JobReferenceTest`, en échec sur l'ancien format.</span>
- **N14. Restes** : `HomeController` charge `HeaderOnglet::all()` sans s'en servir (une requête par page publique) ; `VideoController::Name_Rewriting`, 5ᵉ copie du code des slugs oubliée en B3, disparaît avec N1. · ⏱ 10 min  
  <span style="color:red">🔴 **Fait** : `HeaderOnglet::all()` retiré avec P3, `Name_Rewriting` avec N1.</span>

⏱ Total du deuxième audit : **≈ 3 h 30**. Non vérifiés : composants Vue en détail, `public/js/editor.js`, vues Blade une par une, configuration réelle du serveur de prod.

## 7. Troisième audit : formulaires et back-office (2026-11-29, branche `Refonte-Design`)

Revue ciblée sur le formulaire de contact, l'envoi de fichier public, le BO (comptes, archives) et la configuration HTTP. Lu dans le code.

<span style="color:red">🔴 **Tous traités dans le code** (branche `Refonte-BO`) :
- S1, S3, S4, S5, S6 et S9 avec la refonte du BO (lots B6 et B7).
- **S2** : en plus de la limite par adresse, un délai minimal de 3 s est vérifié par un jeton chiffré, posé au chargement de la page (`jeton-formulaire`) et renvoyé par le formulaire. Sans jeton ou avec un jeton forgé, le serveur répond 422 (« rechargez la page ») ; un envoi trop rapide est ignoré comme le honeypot.
- **S7** : middleware global `EnTetesSecurite` : `X-Frame-Options: SAMEORIGIN`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, HSTS en HTTPS, et CSP en `Report-Only` (rien n'est bloqué : à durcir une fois la console propre).
- **S10** : limite par email et double authentification facultative par QR code (B7) ; session chiffrée par défaut (`SESSION_ENCRYPT`, qui déconnecte tout le monde une fois au déploiement).
- **S11** : filtre « Objet » corrigé (B6), `routes/admin-bo.php` supprimé.

Tests : `RefonteBoTest`.</span>
<span style="color:green">🟢 **Reste à faire, en manuel** : **S8**. La copie locale `structure-robots/.env.preprod` est passée à `APP_DEBUG=false` et `DEBUGBAR_ENABLED=false` ; il faut faire de même dans le `.env` du serveur de préprod, puis lancer `php artisan config:cache`. Au premier déploiement, vérifier dans la console du navigateur les écarts signalés par la CSP.</span> Déjà solides : C2, C3, C4, C6, C8, N1, N6 (honeypot, throttle, fichiers hors `public/`, rôles par route, DOMPurify, liste blanche des pièces jointes).

### Formulaires du site public
- **S1. MOYENNE : aucune longueur maximale sur le contact** (`ContactController::submit`). Un message de plusieurs Mo part par mail et en base ; `agences` et `service` acceptent n'importe quel texte. **À faire** : `max:` sur chaque champ (`message` 5000, autres 255), `Rule::in` pour `agences`/`service`, `email:rfc,dns`. · ⏱ 20 min
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B6) : longueurs maximales sur tous les champs (`message` 5 000 caractères, les autres 255), email au format RFC, nom de pièce jointe limité aux noms produits par le serveur. `agences` et `service` restent en texte borné plutôt qu'en liste fermée, car les listes sont modifiables dans le BO (Formulaires et destinataires).</span>
- **S2. MOYENNE : l'accusé de réception peut viser un tiers** (`ContactController::submit`). Texte fixe (C3), mais envoyé à l'adresse saisie : 5 mails / 10 min / IP, sans limite par adresse. **À faire** : `RateLimiter` par email (ex. 3 / jour), et délai minimal de remplissage (`spatie/laravel-honeypot` est installé mais pas branché sur `/submit`). · ⏱ 45 min
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B6, puis 2026-11-30) : au plus 3 accusés de réception par jour vers une même adresse ; au-delà, le message est bien reçu mais sans accusé. Délai minimal de 3 s : la page porte une heure de chargement chiffrée par le serveur (`<meta name="jeton-formulaire">`), que le formulaire renvoie (`FormMixin.js`). Envoi trop rapide : ignoré sans erreur, comme le honeypot. Sans jeton ou jeton forgé : 422, « rechargez la page ». Le délai est une constante de `ContactController`.</span>
- **S3. MOYENNE : `store_file` sans formulaire et sans ménage** (`ContactController::fileStore`). 5 × 2 Mo par minute, jamais envoyés ni supprimés : le disque se remplit. **À faire** : commande planifiée qui efface les fichiers de `filereceived/` de plus de 24 h sans ligne `ContactSave`, ou envoi du fichier avec le formulaire (une requête). · ⏱ 45 min
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B6) : `App\Support\Purge` efface les fichiers reçus depuis plus de 24 h sans message associé. Elle tourne au plus une fois par jour, à l'arrivée d'un message : aucune tâche planifiée à créer sur le serveur.</span>
- **S4. MOYENNE (RGPD) : messages et CV conservés sans limite** (`contact_saves`). **À faire** : purge planifiée (12 ou 24 mois, à décider), mention de la durée sur le formulaire. · ⏱ 1 h
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B6) : durée de conservation de 24 mois par défaut (`groupemo.conservation_mois`), réglable dans le BO ; la même purge supprime les messages plus anciens et leur pièce jointe. La durée est citée dans le texte RGPD du formulaire (`{duree}`).</span>

### Back-office
- **S5. MOYENNE : fiches utilisateur non validées** (`UserController::update`, `updatePersonnal`). Email vide ou invalide accepté ; doublon = erreur 500. **À faire** : `required|email|max:255|unique:users,email,{id}`, `name` `required|max:255`. · ⏱ 15 min
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B7) : nom et email obligatoires, email valide et unique (`UserController`), plus d'erreur 500 sur un doublon.</span>
- **S6. HAUTE : changement d'email sans mot de passe** (`update-my-information`, `user/*`). Session volée → nouvel email → « mot de passe oublié » → compte perdu. **À faire** : middleware `password.confirm` (déjà déclaré) sur ces routes. · ⏱ 20 min
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B7) : `password.confirm` (mot de passe redemandé, valable 3 h) sur la modification des comptes (`user/edit`, `user/update`) et de « mes informations ».</span>
- **S7. MOYENNE : aucun en-tête de sécurité global**. Seuls `images/import/` et `videos/` en ont (SVG). **À faire** : `Strict-Transport-Security`, `X-Frame-Options: DENY` (BO et `/login`), `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, CSP en `Report-Only` d'abord. Dans `structure-robots/.htaccess` ou un middleware. Vérifier aussi pourquoi `public/.htaccess` n'est plus suivi par git (B1). · ⏱ 1 h
  <span style="color:red">🔴 **Corrigé** (2026-11-30) : middleware global `EnTetesSecurite` (`app/Http/Middleware/`) sur toutes les réponses de Laravel : `X-Frame-Options: SAMEORIGIN` (pas `DENY`, pour laisser le BO afficher le site), `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` (caméra, micro, géolocalisation, paiement, USB coupés), `Strict-Transport-Security` (1 an) en HTTPS seulement, et CSP en `Report-Only`. Un en-tête déjà posé par la réponse est gardé. Vérifié sur le site local. `public/.htaccess` reste hors de git, par choix (B1).</span>
  <span style="color:green">🟢 **Reste** : la CSP ne bloque rien ; relever dans la console du navigateur les écarts de chaque page (TinyMCE, Matomo, tarteaucitron, rapport Google), resserrer la liste, puis passer en `Content-Security-Policy`.</span>
- **S8. HAUTE : préprod en `APP_DEBUG=true` + debugbar** (`structure-robots/.env.preprod`). Si elle est joignable d'Internet, une erreur affiche la configuration et la debugbar les requêtes SQL et la session. **À faire** (manuel, serveur) : `APP_DEBUG=false`, `DEBUGBAR_ENABLED=false`, `config:cache`. · ⏱ 5 min
  <span style="color:green">🟢 **Reste à faire, en manuel** : la copie locale `structure-robots/.env.preprod` est corrigée (`APP_DEBUG=false`, `DEBUGBAR_ENABLED=false`, 2026-11-30). Faire de même dans le `.env` du serveur de préprod, puis `php artisan config:cache`.</span>
- **S9. MOYENNE (RGPD) : commercial et RH voient toutes les archives** (`ContactSaveController::show`, `file`). Les commerciaux lisent les CV, les RH les demandes commerciales. **À faire** : filtrer par `service` selon le rôle (RH ↔ Recrutement), comme la liste le fait déjà à l'affichage. · ⏱ 1 h
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B6) : `ContactSave::visiblePour()` filtre la liste, la fiche et la pièce jointe : RH, candidatures seulement ; commercial, tout sauf les candidatures ; super admin et admin, tout.</span>
- **S10. MOYENNE : connexion du BO**. Blocage par email + IP (`LoginRequest`), contournable en changeant d'IP ; pas de double authentification. **À faire** : limite par email seul (ex. 20 / h) ; TOTP pour super admin et admin ; `SESSION_ENCRYPT=true`. · ⏱ 3 h (dont 2 h 30 pour le TOTP)
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B7, puis 2026-11-30) : 20 essais par heure pour un même compte, quelle que soit l'IP (`LoginRequest`), en plus de la limite email + IP. Double authentification par application, **facultative**, activée en scannant un QR code ; `DEUX_FACTEURS_OBLIGATOIRE=true` l'impose au super admin et à l'admin. Session chiffrée par défaut (`config/session.php`, `SESSION_ENCRYPT`) : au déploiement, tout le monde est déconnecté une fois.</span>
- **S11. BASSE : restes**. `routes/admin-bo.php` : anciennes routes sans contrôle de rôle, non chargées mais réactivables par erreur → supprimer (l'historique git le garde). `ContactSaveController` (filtre « Objet ») : `orWhere` sans parenthèses, qui annule les autres filtres. · ⏱ 15 min
  <span style="color:red">🔴 **Corrigé** (Refonte-BO, B6, puis 2026-11-30) : conditions « ou » du filtre « Objet » entre parenthèses ; `routes/admin-bo.php` supprimé, avec les lignes commentées qui le chargeaient (`RouteServiceProvider`).</span>

**Ordre suivi** : S6, S5, S1, S3, S9, S2, S4, S10, S11 avec la refonte du BO (2026-11-29), puis S2 (délai), S7, S10 (session) et S11 (fichier) le 2026-11-30. Reste S8, sur le serveur.

⏱ Total du troisième audit : **≈ 9 h**. Non vérifiés : configuration réelle du serveur de prod (en-têtes déjà posés par Apache ?), accès public à la préprod, validation des contenus dans chaque contrôleur du BO (seuls `UserController` et les envois de fichiers lus en détail).

## 8. Quatrième audit : référencement (SEO), moteurs génératifs (GEO) et microdonnées (2026-11-29, branche `Refonte-BO`)

Demandé le 2026-11-29. Ici, « GEO » veut dire *Generative Engine Optimization* : être lu et cité par les moteurs à réponse générée (ChatGPT, Perplexity, Claude, Gemini, les aperçus IA de Google). Le référencement local (agences sur Google Maps) est traité avec les microdonnées (R12). Lu dans le code et sur la base locale. <span style="color:red">🔴 **Traité le 2026-11-30** (branche `Refonte-SEO`), sauf les points manuels (R5, R9, R13) et deux restes (aperçu Google dans les fiches, favicon) ; tests : `ReferencementTest`.</span>

Déjà en place : titre, description, `canonical` et `og:*` posés par Laravel pour chaque URL (P3 c) ; titres et descriptions des pages fixes réglables dans le BO, avec un aperçu Google (B4) ; sitemap propre (N5) ; redirections 301 gérées dans le BO (B5).

### Contrôle des réglages SEO
- **R1. HAUTE : `robots.txt` de prod et de préprod mal écrit** (`structure-robots/robotsProd.txt`, `robotsPreprod.txt`, copiés à la main dans `public/`). (1) Les `Disallow` donnent des adresses complètes (`https://www.groupe-mo.fr/data/*`) au lieu de chemins (`/data/`) : les robots les ignorent, donc rien n'est réellement bloqué. (2) La ligne `Sitemap:` vise `www.groupe-mo.com`, alors que le site est sur `www.groupe-mo.fr` (`APP_DOMAIN`). (3) En préprod, `Disallow: *` n'est pas une règle valide (il faut `Disallow: /`) : seule la balise `noindex` protège la préprod, et elle n'est posée que si `APP_NAME` vaut exactement « Preprod Groupe MO ». **À faire** : servir `robots.txt` par une route Laravel selon l'environnement, comme le sitemap ; en préprod, ajouter l'en-tête `X-Robots-Tag: noindex` sur toutes les réponses, piloté par `APP_ENV` au lieu du nom. · ⏱ 45 min
  <span style="color:red">🔴 **Corrigé** (branche `Refonte-SEO`) : `/robots.txt` généré par `ReferencementController`, hors du site privé. En préprod et en local : `Disallow: /`. En prod : chemins relatifs (`/bo-groupe-mo/`, `/data/`, `/login`, `/store_file`, `/submit`) et `Sitemap:` sur l'adresse du site (`APP_URL`). `noindex` posé quand le site est privé (`groupemo.site_prive`), et non plus d'après `APP_NAME`. **Trouvé au passage** : dans `home.blade.php`, toutes les conditions sur « Preprod Groupe MO » étaient écrites avec des espaces insécables et n'étaient jamais vraies. La préprod n'a donc jamais eu de `noindex`, et elle utilisait l'identifiant Matomo et Google Analytics de la prod. C'est corrigé. Le script de la préprod qui appelait `http://localhost:8098` (outils de développement Vue) est retiré. Les fichiers `robots*.txt` et `sitemap*.xml` statiques sont supprimés.</span>
- **R2. MOYENNE : une adresse inconnue répond 200 avec les méta de l'accueil** (déjà signalé en P3). Google la traite comme une « soft 404 » : les anciennes adresses mortes restent dans l'index. **À faire** : `HomeController` connaît les pages fixes et trouve les articles, marques et produits ; quand rien ne correspond, il renvoie un vrai 404 avec `noindex` (la page « introuvable » de Vue s'affiche toujours). · ⏱ 1 h
  <span style="color:red">🔴 **Corrigé** : `App\Support\PagePublique` reconnaît les pages fixes, les articles, les produits (par le catalogue ou par la marque) et les marques en ligne. Toute autre adresse, y compris un élément hors ligne, répond 404 avec `noindex` ; le site Vue s'affiche toujours.</span>
- **R3. MOYENNE : contrôle du SEO des contenus dans le BO**. Les pages fixes ont une limite et un aperçu (B4), mais pas les articles, produits et marques. Aucune vue d'ensemble ne signale un titre trop long, une description vide ou en double, une image sans texte alternatif, ou une page hors du sitemap. **À faire** : un écran « Contrôle SEO » (module Référencement) qui liste les défauts par page, avec un lien vers la fiche à corriger. Ajouter le même aperçu Google dans les fiches article, produit et marque, et un compteur de défauts sur le tableau de bord. · ⏱ 3 h
  <span style="color:red">🔴 **Corrigé en partie** : écran **Site → Contrôle SEO** (`App\Support\ControleSeo`). Il liste, page par page, les titres trop longs ou en double, les descriptions absentes, courtes ou longues, et les images manquantes ou sans texte alternatif, avec un bouton « Corriger » vers la fiche. Un compteur s'affiche sur le tableau de bord (super admin et admin). Sur la base locale : 85 points sur 84 pages, dont **80 titres de produits trop longs**, car le format « Groupe MO - <produit> de la marque <marque> » dépasse 60 caractères.</span>
  <span style="color:green">🟢 **Reste** : l'aperçu Google dans les fiches article, produit et marque ; décider d'un format de titre plus court pour les produits.</span>
- **R4. BASSE : balises à nettoyer** (`home.blade.php`). Plusieurs balises sont à revoir :
  - `meta keywords` : la même sur toutes les pages, et ignorée par Google.
  - `og:type` vaut `website` partout : un article devrait avoir `article` et sa date de publication.
  - Aucune image de partage par défaut quand la page n'en a pas.
  - `theme-color` `#15132e` ne vient pas de la charte (`#093551`).
  - Le favicon est le logo Cedevium (commit `e5a9278`, présent aussi sur `PREPRODUCTION`) : à confirmer pour le site du Groupe MO.

  ⏱ 30 min
  <span style="color:red">🔴 **Corrigé en partie** : `meta keywords` retiré ; `og:type` vaut `article` sur les articles, avec leur date de publication ; le logo du groupe sert d'image de partage par défaut et remplace les logos SVG ; `theme-color` à `#093551` (charte) ; `<meta charset="utf-8">` ajouté (il manquait). Adresse canonique d'un produit vu depuis sa marque = sa fiche du catalogue (avant : deux adresses pour la même page).</span>
  <span style="color:green">🟢 **Reste** : le favicon Cedevium, à confirmer par l'utilisateur.</span>
- **R5. Manuel** : déclarer `www.groupe-mo.fr` dans Google Search Console et Bing Webmaster Tools, y envoyer le sitemap, puis relire les rapports « Pages » et « Améliorations ». Vérifier aussi qu'il n'existe qu'une seule adresse : `groupe-mo.fr`, `groupe-mo.com` et les adresses sans `www` doivent répondre en 301 vers `https://www.groupe-mo.fr`. · ⏱ 30 min
  <span style="color:green">🟢 **Reste à faire, en manuel.**</span>

### Moteurs génératifs (GEO)
- **R6. HAUTE : le contenu est invisible pour les robots des IA**. Le serveur renvoie un `<div id="app">` vide ; le texte n'apparaît qu'après exécution du JavaScript. Googlebot l'exécute, mais pas les robots de ChatGPT (`GPTBot`, `OAI-SearchBot`, `ChatGPT-User`), de Claude (`ClaudeBot`, `Claude-SearchBot`, `Claude-User`) ni de Perplexity : ils ne voient que le titre et la description. L'histoire du groupe, les agences, leurs horaires, les marques et le texte des articles leur échappent. **À faire** : que Laravel écrive, dans la page servie, le contenu texte de l'URL (corps de l'article, description du produit ou de la marque, liste des agences avec adresse et horaires, textes de la page). Ce texte se place dans le conteneur que Vue remplace au démarrage : le visiteur ne voit rien de différent, et les robots lisent le contenu. C'est une étape vers l'option (d) de P3, plus légère qu'un rendu Blade complet. · ⏱ 1,5 j
  <span style="color:red">🔴 **Corrigé** : `resources/views/seo/contenu.blade.php` écrit dans `<div id="app">`, que Vue remplace au démarrage, le texte de la page. Il comprend le menu, le fil d'Ariane, le titre, la description, le texte complet de l'article, du produit ou de la page légale, les listes (actualités, produits, marques, offres d'emploi) et les agences avec adresse, téléphone et horaires. Tout est échappé : aucun HTML saisi dans le BO n'est rendu, donc pas de risque XSS. Vérifié dans Chrome : le bloc disparaît dès que Vue démarre, et la page est lisible sans JavaScript. Un visiteur peut entrevoir ce texte le temps que le JavaScript se charge.</span>
- **R7. MOYENNE : aucune règle pour les robots des IA** (`robots.txt`). **Décision à prendre** : autoriser les robots de *recherche* (`OAI-SearchBot`, `ChatGPT-User`, `Claude-SearchBot`, `Claude-User`, `PerplexityBot`), qui font citer le site dans les réponses. Pour les robots d'*entraînement* (`GPTBot`, `ClaudeBot`, `Google-Extended`, `CCBot`), choisir de les autoriser ou de les bloquer ; les bloquer n'a pas d'effet sur Google Search. À écrire avec R1. · ⏱ 15 min après décision
  <span style="color:red">🔴 **Fait, en attente de décision** : les robots de recherche des IA sont autorisés. `ROBOTS_IA_ENTRAINEMENT_BLOQUES=true` dans le `.env` ajoute `Disallow: /` pour `GPTBot`, `ClaudeBot`, `Google-Extended`, `CCBot`, `Applebot-Extended` et `meta-externalagent`. Par défaut : autorisés (comportement actuel).</span>
- **R8. BASSE : pas de `llms.txt`**. C'est une convention récente et peu suivie, mais elle coûte peu : un fichier `/llms.txt` qui présente le groupe en quelques lignes et liste ses pages clés (agences, marques, recrutement, contact) avec un résumé. Il serait généré depuis la base pour rester à jour. · ⏱ 1 h
  <span style="color:red">🔴 **Corrigé** : `/llms.txt` généré depuis la base : présentation, pages principales avec leur description, agences avec adresse, téléphone et horaires, 10 dernières actualités, pages légales. Fermé comme le reste du site en préprod.</span>
- **R9. Manuel : informations des agences identiques partout**. Les moteurs génératifs et Google Maps croisent les sources. Le nom, l'adresse, le téléphone et les horaires de chaque agence doivent être les mêmes sur le site, sur les fiches Google Business Profile et sur les annuaires (Pages Jaunes, réseaux sociaux). · ⏱ 1 h
  <span style="color:green">🟢 **Reste à faire, en manuel.**</span>

### Microdonnées (schema.org)
- **R10. HAUTE : les microdonnées actuelles sont fausses et invisibles sans JavaScript**. Les attributs `itemscope`/`itemprop` sont écrits dans les composants Vue (`Produit.vue`, `Article.vue`, `Marque.vue`, `Catalogue.vue`, `NosMarques.vue`, `SectionAgency*.vue`, `SectionTeam.vue`, les formulaires de contact) : seul Google les voit, après le JavaScript. Erreurs relevées :
  - Chaque fiche produit déclare une offre `AggregateOffer` sans prix : erreur « prix manquant » dans Search Console.
  - `itemprop="review"` est posé sur la note étoiles, sans objet `Review`.
  - `potentialAction` est posé sur des liens.
  - `branchOf` est posé sur une grille sans `itemscope` : la propriété ne désigne rien, et elle est à l'envers (c'est l'agence qui est `branchOf` du groupe).
  - `itemprop="name"` est posé sur des champs de formulaire.
  - `makesOffer` est posé sur un composant entier.

  **À faire** : retirer ces attributs, remplacés par R11. · ⏱ 1 h
  <span style="color:red">🔴 **Corrigé** : attributs `itemscope`, `itemtype` et `itemprop` retirés des 22 composants Vue, ainsi que les balises masquées qui ne servaient qu'à eux (offre sans prix, noms en double).</span>
- **R11. HAUTE : données structurées en JSON-LD, écrites par Laravel**. Elles seraient posées dans `home.blade.php` par `HomeController`, au même endroit que les méta (P3 c), donc lues par tous les robots :
  - **Organization** sur toutes les pages : nom, logo, adresse, `sameAs` vers les réseaux sociaux du pied de page (`FooterNetwork`).
  - **WebSite**.
  - **BreadcrumbList** reprenant le fil d'Ariane des en-têtes de page.
  - **Article** : titre, image, dates de publication et de modification, éditeur.
  - **Product** : nom, marque, image, description. Pas d'offre sans prix ; la fiche n'aura pas d'étoiles dans Google, mais restera valide.
  - **Brand**.
  - **JobPosting** pour chaque offre d'emploi (`Job` : intitulé, contrat, temps de travail, lieu, date). Il rend les offres éligibles à Google pour l'emploi, un vrai gain pour le recrutement.

  Le tout est contrôlé par un test (JSON valide, types attendus par page). · ⏱ 1 j
  <span style="color:red">🔴 **Corrigé** : `App\Support\DonneesStructurees` écrit un bloc JSON-LD par page. On y trouve Organization (logo, réseaux du pied de page), WebSite, WebPage et BreadcrumbList, ainsi que Article, Product (sans offre, faute de prix) ou Brand selon la page. `JSON_HEX_TAG` empêche un texte du BO de fermer la balise. **Pas de JobPosting** : Google l'exige sur une page par offre, or toutes les offres sont sur `/nous-rejoindre`. Il faudrait d'abord une page par offre.</span>
- **R12. HAUTE (référencement local) : une fiche `LocalBusiness` par agence** (type `HardwareStore`, à valider), rattachée au groupe par `parentOrganization`. Elle porte l'adresse, les coordonnées GPS, le téléphone, l'email et les horaires (`openingHoursSpecification`). Les données sont déjà en base (`agences` : `address`, `latitude`, `longitude`, `phone`, `hours_week`…), mais les horaires sont du texte libre (« 07:00–12:00, 13:30–18:30 ») : il faut les lire, ou les saisir en champs dans le BO. C'est ce qui alimente Google Maps et les réponses du type « magasin de matériel BTP ouvert près de Grenoble ». · ⏱ 3 h
  <span style="color:red">🔴 **Corrigé** : une fiche `HardwareStore` par agence avec adresse (sans le MO Shop, qui n'en a pas), sur l'accueil, Le groupe, Agences et Contact. Chaque fiche porte `parentOrganization`, l'adresse, les coordonnées GPS, le téléphone, l'email et `openingHoursSpecification`. Les horaires sont lus dans les champs du BO (lundi-jeudi, vendredi, samedi), comme le fait déjà le site pour le badge « Ouvert ».</span>
- **R13. Manuel : validation**. Après R11 et R12, passer une page de chaque type dans le test des résultats enrichis de Google et dans le validateur de schema.org, puis suivre les rapports « Améliorations » de Search Console. · ⏱ 30 min
  <span style="color:green">🟢 **Reste à faire, en manuel**, après la mise en ligne.</span>

**Ordre conseillé** : R1, R2, R10 + R11 + R12 (une seule passe sur `home.blade.php`), puis R6, R3, et pour finir R7, R8, R4. En manuel : R5 dès maintenant, puis R9 et R13.

⏱ Total du quatrième audit : **≈ 5 j** dans le code (dont 1,5 j pour R6), plus ≈ 2 h 30 de manuel. Non vérifiés : configuration réelle d'Apache en prod (adresses `.com` et sans `www`), fiches Google Business Profile existantes, ce que Search Console signale déjà.

## 9. Cinquième analyse : ce qui reste (2026-11-30, branche `Refonte-SEO`)

Bilan après les quatre audits et les refontes, sur `Analyse-Refonte` (`46d9190`). Méthode :
- relecture des points encore ouverts dans ce fichier, `PLAN.md` et `CORRECTIFS-MANUELS.md` ;
- nouvelle passe sur le code : dépendances (`yarn audit`, `npm outdated`), PHPStan niveau 5, scripts chargés depuis un CDN, code mort, poids des fichiers ;
- 120 tests au vert.

**Rien n'est encore corrigé.**

### Constat général
- **Rien n'est en ligne.** `Analyse-Refonte` a **77 commits et 9 migrations** d'avance sur `PREPRODUCTION`, dont le dernier commit date du 2026-07-17 ; `main` date du 2024-09-20. Toutes les refontes (Laravel 13, Vue 3, design, BO, sécurité, SEO) partiront en une seule fois : c'est le premier risque du projet.
- `yarn audit` : **0 faille** sur 234 paquets.
- `composer audit` ne tourne pas sur ce poste (certificat SSL), donc non vérifié côté PHP.

### Code
- **F1. HAUTE : un message de contact est perdu si l'envoi du mail échoue** (`ContactController::submit`). Le message n'est enregistré en base (`ContactSave`) **qu'après** les deux mails. Si le serveur SMTP ne répond pas, l'exception donne une erreur 500 : rien n'est archivé, et le formulaire ne montre aucune erreur (`FormMixin.js` ne traite que 422 et 429), donc le visiteur croit avoir envoyé. **À faire** : enregistrer d'abord, entourer les mails d'un `try/catch` qui note l'erreur dans le journal, et afficher un message générique pour toute autre erreur côté formulaire. · ⏱ 30 min
  <span style="color:red">🔴 **Corrigé** (branche `Refonte-Finitions`) : le message est archivé avant tout envoi. Chaque mail (interne, accusé de réception) est entouré d'un `try/catch` qui note l'erreur dans le journal (`report()`) ; le visiteur reçoit une réponse normale, puisque son message est bien reçu et lisible dans le BO (Messages reçus). Côté formulaire, toute autre erreur, coupure réseau comprise, affiche « L'envoi n'a pas abouti… » au lieu de rien (`FormMixin.js`, qui plantait aussi sans réponse du serveur). Test : `ContactSubmitTest`, en échec sur l'ancien code.</span>
- **F2. MOYENNE : scripts chargés depuis un CDN sans contrôle d'intégrité**. tarteaucitron (site public) et **TinyMCE (BO)** viennent de `cdn.jsdelivr.net` sans attribut `integrity` ; seul jQuery en a un. Si le CDN ou le paquet était compromis, le script s'exécuterait dans le BO avec la session d'un admin. TinyMCE est en plus figé en **7.3.0** (2024). **À faire** : installer TinyMCE et tarteaucitron par npm et les servir avec Vite, ou ajouter `integrity` et `crossorigin`. Profiter de l'occasion pour mettre TinyMCE à jour. · ⏱ 1 h 30
  <span style="color:red">🔴 **Corrigé** (branche `Refonte-Finitions`) : TinyMCE **7.9.3** (au lieu de 7.3.0) et tarteaucitron 1.19.0 s'installent par yarn, avec des versions figées. `vite.config.mjs` copie les deux paquets dans `public/build/vendor/` au build ; pour TinyMCE, seuls les fichiers `.min.js` et les styles sont copiés, soit 3,5 Mo au lieu de 11. Le BO et le site les chargent depuis le site lui-même : plus aucun script tiers en dehors de jQuery, qui a déjà son `integrity`. TinyMCE est déclaré sous licence GPL (`license_key: 'gpl'`, la même licence que la version du CDN), et son bouton publicitaire « Get all features » est retiré. Vérifié dans Chrome : l'éditeur d'article s'initialise en français sans erreur, le bandeau de cookies s'affiche, et aucune requête ne part vers le CDN. Le déploiement ne change pas, puisque `public/build/` s'envoie déjà en entier.</span>
- **F3. MOYENNE : la CSP n'est qu'en observation** (S7). Pour la rendre bloquante, il faut retirer `'unsafe-inline'`, ce qui suppose de déplacer les **757 attributs `style=""`** des vues du BO (reste de la refonte du design) et les scripts en ligne des vues vers des fichiers. **À faire** : relever les écarts dans la console, nettoyer les vues module par module, puis passer en `Content-Security-Policy`. · ⏱ 1,5 j
- **F4. BASSE : code mort et typage**.
  - Trois traits jamais utilisés : `App\Support\Common`, `App\Support\Database\CacheQueryBuilder`, `App\Traits\TraceActivities`.
  - `spatie/laravel-honeypot` est installé, mais son seul usage est commenté (`routes/auth.php`).
  - `welcome.blade.php` n'est jamais affichée.
  - `config/sitemap.php` contient un `// TODO`.
  - Des `console.log` sont commentés dans `SectionProduits.vue` et `SectionMarques.vue`.
  - PHPStan relève **47 erreurs**, surtout des annotations de type ; deux sont réelles mais sans effet aujourd'hui (`PictureController` ligne 271, `Helpers.php` lignes 83 et 103).

  **À faire** : supprimer le code mort et le paquet, puis ramener PHPStan à 0. · ⏱ 1 h 30
  <span style="color:red">🔴 **Corrigé** (branche `Refonte-Finitions`) :
  - supprimés : les 3 traits, `ForgotPassword`, `welcome.blade.php`, `config/sitemap.php` (paquet jamais installé), `config/honeypot.php` et le paquet `spatie/laravel-honeypot`, les anciennes routes d'inscription commentées (`routes/auth.php`), les `console.log` commentés, et 6 fonctions inutilisées de `Helpers.php` ;
  - **PHPStan : 47 → 0 erreur**, et il tourne désormais sur GitHub à chaque push ;
  - les annotations de type héritées de Laravel sont précisées ; les deux contrôleurs (`IconsController`, `TransController`) ne plantent plus si le dossier est vide ; `match` sans cas par défaut corrigé (`Reglages::regles`) ; éléments typés dans les données structurées ; 4 règles d'exclusion périmées retirées de `phpstan.neon`.

  **Trouvé au passage** :
  - **`php artisan db:seed` plantait** : `csvToSql()` utilisait une bibliothèque (`BayAreaWebPro\SimpleCsv`) jamais installée. Elle est remplacée par la lecture CSV de PHP, vérifiée sur `agences.csv` (champs multilignes).
  - **`Helpers.php` n'était chargé qu'en développement** (`autoload-dev`) : un `composer install --no-dev` en prod cassait `/trans` (piège noté dans `Publication.md`). Il est passé dans `autoload`.
  - **5 failles Symfony** (CVE-2026-133743, -133746, -133751, -133754, -133755 : génération d'URL vers un autre hôte, contournement de TLS du mailer) : `composer audit` sur GitHub les a signalées. 14 composants passent de 7.4.22-23 à 7.4.24-25, dans la même version majeure ; `composer audit` ne trouve plus rien.
  - Sur ce poste, Composer échouait sur SSL parce que PHP ne connaît pas les certificats racines de Windows : en lui donnant un export du magasin Windows (`openssl.cafile`), il fonctionne.</span>
- **F5. MOYENNE : aucun test automatique à l'envoi**. Les 120 tests et le build ne tournent que sur le poste. **À faire** : une GitHub Action qui lance `php artisan test`, `yarn build`, `yarn audit` et `composer audit` sur chaque push ; elle couvre aussi le `composer audit` impossible ici. · ⏱ 1 h
  <span style="color:red">🔴 **Fait** (branche `Refonte-Finitions`) : `.github/workflows/tests.yml`. À chaque push et pull request : PHP 8.3 (version minimale du projet) et Node 22, `composer install`, `yarn install --frozen-lockfile`, `yarn build`, `php artisan test` (SQLite en mémoire, sans base ni secret), `composer audit`, `yarn audit --level high`. **Trouvé en préparant le passage sous Linux**, qui distingue majuscules et minuscules contrairement à Windows : `PillarController::destroy` appelait la vue `PillarDelete` pour le fichier `pillarDelete.blade.php`, donc la suppression d'un pilier donnait une erreur 500 sur un serveur Linux. C'est corrigé, et le nouveau test `NomsDesVuesTest` vérifie la casse de chaque `view('…')` ; les imports JS et Vue ont été contrôlés de la même façon, sans écart. `ForgotPassword` (Mailable vide, gabarit Laravel `view.name`) rejoint le code mort de F4.</span>
  <span style="color:red">🔴 **Premier passage sur GitHub en échec, puis corrigé** : les tests lisaient `APP_URL` dans le `.env`, et celui de la CI (copie de `.env.example`) vaut `http://localhost:8888`. `APP_URL` est désormais fixé dans `phpunit.xml`, et les tests passent aussi avec `.env.example`. Les actions sont passées en v5 (Node 24), et les tests en échec s'affichent en annotations, lisibles sans connexion.</span>

### Performance
- **F6. BASSE : poids des images et du CSS**. `public/images` pèse **122 Mo**, dont 24 fichiers de plus de 800 Ko. Le CSS du site public fait 284 Ko, car Vuetify est chargé en entier. **À faire** : conversion en WebP à l'envoi (Intervention Image est installé) et recompression des 24 fichiers lourds ; n'importer que les composants Vuetify utilisés. · ⏱ 1 j

### Dette à planifier
- **F7. Versions majeures disponibles** : Vuetify 4, vue-router 5 et Tailwind 4 (BO). Rien d'urgent, mais Vuetify 3 et Tailwind 3 ne recevront plus que des correctifs. À faire après la mise en ligne, avec F6. · ⏱ 2 j

### Restes des audits précédents (dans le code)
- **R3** : aperçu Google dans les fiches article, produit et marque. **80 titres de produits** dépassent 60 caractères : format « <produit> de la marque <marque> » à revoir (décision).
- **R4** : favicon Cedevium (décision).
- **R11** : offres d'emploi pour Google (`JobPosting`), qui demandent d'abord **une page par offre**. · ⏱ 3 h
- **R7** : robots d'entraînement des IA, autorisés par défaut (décision).
- **P3 (d)** : rendu complet par le serveur, devenu peu utile depuis R6.

### Restes manuels (serveur, comptes, décisions)
- **C1 (urgent, depuis le premier audit)** : changer les secrets exposés (BDD, SMTP, `APP_KEY`, comptes de `users.csv`), puis passer le dépôt en privé ou purger l'historique.
- **S8** : `APP_DEBUG=false` et debugbar coupée sur la préprod.
- **Matomo** : décision RGPD (A, B ou C, `CORRECTIFS-MANUELS.md` §8).
- **Prod** : `LOG_LEVEL=debug` dans `.env.prod`, qui écrit beaucoup et peut noter des données de requêtes ; passer à `warning`.
- **R5, R9, R13** : Search Console et Bing, adresse unique en 301, fiches Google Business Profile, test des résultats enrichis.
- **Déploiement** : les **72 cases** de `CORRECTIFS-MANUELS.md`, dont les migrations, `yarn build`, l'envoi de `public/build/`, la suppression de `public/robots.txt` et `public/sitemap.xml` du serveur, et la vérification de `APP_ENV`.

**Ordre conseillé** :
1. **F1** (perte de messages).
2. **C1** (secrets, manuel).
3. **Mise en préprod** : fusion de `Analyse-Refonte` dans `PREPRODUCTION`, déploiement, recette complète, avec **F5** pour garder les tests à chaque envoi.
4. F2 et S8, puis la mise en prod.
5. F4, F3, F6, F7 et les restes SEO.

⏱ Total code : **≈ 6 j** (F1 à F7 et restes SEO), plus la recette en préprod et les actions manuelles.

Non vérifiés :
- configuration réelle des serveurs ;
- accessibilité (contrastes, navigation au clavier page par page) ;
- performances mesurées (Lighthouse) ;
- dépendances PHP (`composer audit`).
