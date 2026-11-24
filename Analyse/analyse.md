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
| **Total** | | **≈ 25 à 30 j** |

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
  <span style="color:green">🟢 **Reste à faire, en manuel** : toujours lancer `yarn prod` avant un envoi en prod (Publication.md §1). Après un `git clone` ou un passage par une ancienne branche, recompiler (`yarn dev`).</span>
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
  <span style="color:green">🟢 **Reste à faire, en manuel** : au déploiement, envoyer aussi `public/js/chunks/` avec `front.js` et `mix-manifest.json` (Publication.md).</span>

## 5. Points positifs
- Structure BO homogène : une fois un module compris, on les comprend tous.
- Gestion des URL supprimées (`DeletedUrl`) pour le SEO, sitemap, honeypot, activitylog.
- Outillage présent (Makefile, Docker, PHPStan, CS-Fixer) même s'il est peu exploité.
- Règles de commit documentées.

## 6. Deuxième audit (2026-11-23, après les correctifs C1 à D6)

Points nouveaux, absents de la première analyse. Vérifiés dans le code ou sur la base locale. Tous sont <span style="color:green">🟢 **à faire**</span>.

### À corriger en priorité
- **N1. HAUTE : l'envoi de vidéos permet d'exécuter du code** (`VideoController::store`). Vidéo et image d'aperçu sont enregistrées dans `public/videos/` avec **l'extension donnée par le client** (seul le contenu est contrôlé). Un compte éditeur peut envoyer une vraie vidéo nommée `x.php`, qu'Apache exécute via `/videos/x.php`. Même faille que C2, côté BO. **À faire** : `hashName()` (nom aléatoire, extension tirée du contenu) et `.htaccess` qui interdit PHP dans `public/videos/`. · ⏱ 30 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Securite-N1-N2`). Vidéo et aperçu nommés par `hashName()` : 40 caractères aléatoires, extension tirée du contenu (une vraie vidéo nommée `piege.html` devient `….mp4`). Nuance : Laravel refusait déjà les extensions PHP (`php`, `phtml`, `phar`…) dans les règles `mimes`/`mimetypes` ; restaient `.html` (XSS stockée sur le domaine), `.pht`, `.shtml`, `.svg`… `public/videos/.htaccess` interdit en plus tout script dans le dossier (anciens fichiers compris) et protège les aperçus SVG comme C6. `Name_Rewriting` (copie oubliée en B3) supprimé.</span>
- **N2. HAUTE : supprimer une image peut effacer le fichier d'une autre** (`PictureController::destroy`). Le fichier est supprimé par son **nom** dans tous les dossiers d'import, sans vérifier qu'une autre image l'utilise. Cas réels en base : 651/652, 653/654, 655/656 partagent chacune leur fichier. **À faire** : supprimer `public_path($picture->path)` seulement si aucune autre ligne n'a le même `path`. · ⏱ 20 min  
  <span style="color:red">🔴 **Corrigé** (branche `Analyse-Securite-N1-N2`). Seul le fichier de l'image (`path`) est effacé, et seulement si aucune autre ligne ni aucune vidéo (aperçu) ne l'utilise. **Même défaut trouvé dans `VideoController::destroy`** : l'aperçu d'une vidéo peut être une image de la médiathèque (`/images/import/post-articles/…`, cas réels en base), qu'il effaçait ; il n'efface plus que les aperçus envoyés avec la vidéo (`/videos/…`). Tests : `MediaFilesTest` (3 cas).</span>
- **N3. MOYENNE : deux envois d'image dans la même seconde s'écrasent** (`PictureController::store`, nom = `date('YmdHis')`). Un double-clic crée deux lignes pour un seul fichier : c'est l'origine des doublons de N2. **À faire** : ajouter une partie aléatoire au nom. · ⏱ 10 min
- **N4. MOYENNE : la description d'une image n'est jamais enregistrée** (`Picture::$fillable` = `name`, `image`). Le formulaire envoie `detail`, ignoré en silence, alors que le BO affiche « mise à jour avec succès ». **À faire** : `detail` à la place de `image` dans `$fillable`. · ⏱ 5 min
- **N5. MOYENNE : le sitemap publie les contenus hors ligne** (`SitemapsController`, `Modele::all()`). Brouillons, 93 marques et 72 images masquées sont proposés à Google, qui indexe des pages désormais vides (C7). **À faire** : `Modele::visible()->get()`. · ⏱ 15 min
- **N6. MOYENNE : cookie de session de prod sans l'option `Secure`** (`SESSION_SECURE_COOKIE=false` dans `.env.prod`). Le cookie part en clair sur la première requête `http://`, avant la redirection HTTPS. **À faire** (manuel, serveur) : `SESSION_SECURE_COOKIE=true` puis `php artisan config:cache`. Garder `false` en local (MAMP en `http`). · ⏱ 5 min

### À corriger ensuite
- **N7. Modification d'image ou de vidéo** (`PictureController::update`, `VideoController::update`) : `update($request->all())` écrirait le **chemin temporaire PHP** d'un fichier envoyé. Branche inactive aujourd'hui (champ fichier commenté), mais piégée. **À faire** : `$request->only('name', 'detail')`. · ⏱ 10 min
- **N8. Aucun test sur l'envoi et la suppression d'images et de vidéos** : N1 à N4 n'ont été trouvés qu'à la lecture. **À faire** : un test par cas, sur le modèle de `ContactUploadTest`. · ⏱ 1 h
- **N9. Changement de mot de passe à 6 caractères** (`NewPasswordController::changePassword`, `min:6`) alors que la création de compte exige `Password::defaults()` (8). **À faire** : même règle partout. · ⏱ 5 min
- **N10. 6 méthodes `…LimitUpdate` identiques** (`LimitController`), qui ne diffèrent que par la page de retour ; route `post-update` déclarée 3 fois. **À faire** : une méthode, `return back()`. · ⏱ 20 min
- **N11. Appel `save-form` inutile à chaque contact** (`FormMixin.js`, `ContactSaveController::create`) : n'enregistre rien (code commenté), refusé aux visiteurs en prod (route du BO), et fait une vérification DNS. `submit` fait le vrai travail. **À faire** : supprimer l'appel, la route et la méthode. · ⏱ 15 min
- **N12. Code mort : `ImageController`, `ImageRepository`, modèle `Image`** (133 lignes) : aucune route, table `images` absente de la base. **À faire** : supprimer, avec une migration pour la table. · ⏱ 15 min

### Confort
- **N13. Références d'offres d'emploi en double possibles** (`JobController`, `'MO-'.date('dmYis')` sans l'heure). **À faire** : `date('dmYHis')`. · ⏱ 2 min
- **N14. Restes** : `HomeController` charge `HeaderOnglet::all()` sans s'en servir (une requête par page publique) ; `VideoController::Name_Rewriting`, 5ᵉ copie du code des slugs oubliée en B3, disparaît avec N1. · ⏱ 10 min

⏱ Total du deuxième audit : **≈ 3 h 30**. Non vérifiés : composants Vue en détail, `public/js/editor.js`, vues Blade une par une, configuration réelle du serveur de prod.
