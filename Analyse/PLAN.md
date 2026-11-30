# Plan d'évolution

Ordre : d'abord ce qui est exploitable aujourd'hui, ensuite ce qui fiabilise, enfin ce qui modernise.
Les références (C1, B2…) renvoient à [analyse.md](analyse.md). Les phases sont à ajuster quand l'évolution visée sera précisée.

## Phase 0 : Urgences sécurité (avant toute autre chose)
- [ ] **C1** Changer les secrets exposés : mot de passe BDD prod et preprod, SMTP, `APP_KEY`. *(action côté hébergeur, hors code)*
- [x] **C1** *(code ; reste l'historique, voir CORRECTIFS-MANUELS.md)* Retirer `structure-robots/.env.*` du suivi, compléter `.gitignore`, purger l'historique ou passer le dépôt en privé.
- [x] **C2** *(code, branche `correctifs-securite-haute`)* Sécuriser `/store_file` : validation type/taille, stockage hors `public/`, nom aléatoire, throttle. Vérifier qu'aucun fichier suspect n'est déjà présent dans `public/uploads/filereceived/` en prod.
- [x] **C3** *(code, branche `correctifs-securite-haute`)* Throttle et honeypot sur `/submit`, et plus de mail libre envoyé à l'adresse saisie.
- [x] **C4** *(code, branche `correctifs-securite-haute` ; matrice à valider, voir CORRECTIFS-MANUELS.md §5)* Autorisation côté serveur : middleware de rôle sur les routes BO, contrôle de propriété sur « mes informations ».
- [x] **B1** *(version prod déplacée dans `structure-robots/`, version locale non versionnée)* Décider du sort de `public/.htaccess` (restaurer ou non) avant de commiter le working tree.

## Phase 0 bis : sécurité moyenne (branche `correctifs-securite-moyenne`)
- [x] **C6** XSS stockée : DOMPurify à l'affichage (`v-safe-html`), message du visiteur échappé dans le mail, CSP sur les SVG, dossier d'envoi des images validé.
- [x] **C7** Listes publiques `/data/*List` limitées aux éléments en ligne.
- [x] **C8** `changePassword` sous `auth`, liste blanche des pièces jointes, clic droit réactivé. **Reste Matomo** : décision RGPD, voir CORRECTIFS-MANUELS.md §8.

## Phase 1 : Fiabiliser
- [x] **C5** *(code, branche `correctifs-securite-haute`)* Vérifier en prod si `config:cache` est actif, puis remplacer les `env()` par `config('groupemo.*')`.
- [x] **C7** *(branche `correctifs-securite-moyenne` ; colonnes : rien de sensible, reporté à P1)* Filtrer `visibility` côté serveur dans les endpoints `/data/*List`.
- [x] **B2** *(branche `correctifs-bugs-et-fragilités`)* `findOrFail` partout.
- [x] **B4** *(branche `correctifs-bugs-et-fragilités` ; `validate()` dans chaque méthode plutôt que 20 FormRequest)* Validation sur les créations et modifications du BO.
- [x] **D4** *(branche `correctifs-dette-technique` ; 67 tests, `php artisan test`)* Tests de base : contact (envoi, validation), upload, rôles, visibilité.
- [x] **D2/B3** *(branche `correctifs-bugs-et-fragilités` ; format historique conservé plutôt que `Str::slug()`)* Factoriser `Url_Rewriting` avec `Str::slug()` et un suffixe incrémental sans limite.

## Phase 2 : Moderniser (à arbitrer selon l'évolution visée)
- [x] **D1** *(branche `Refonte-Laravel13` ; Laravel 13, PHP ≥ 8.3, décision du 2026-11-24)* Passer à PHP 8.2+ et Laravel 10, puis 11 (montée par étapes de version).
- [x] **D1** Front : Vue 2 → Vue 3 + Vuetify 3 (ou retrait de Vuetify), Mix → Vite. *(branches `Refonte-Vite`, `Refonte-Vue3` et `Refonte-NPM`)*
- [x] **P1/P4** *(branche `Analyse-Performance` ; listes chargées à leur première lecture, une page = un fichier JS)* Charger les données à la demande, par page, et découper le bundle par route.
- [x] **P2** *(branche `Analyse-Performance` ; `Picture::forPicker()`)* Ne charger que les images utiles dans les formulaires du BO.
- [x] **P3** *(branche `Analyse-Securite-N1-N2` ; méta par URL côté Laravel : titre, description, og:*, canonical)* Évaluer SSR/prérendu (ou retour au Blade) pour le SEO.
- [x] **D2** *(branches `correctifs-dette-technique` et `Analyse-Securite-N1-N2`)* Contrôleurs : bascule de visibilité, libellés et listes de dossiers factorisés. Vues : 7 composants Blade communs (`components/bo/`), −1 118 lignes.
- [x] **D3** *(branche `correctifs-dette-technique` ; visibilité centralisée, pas de migration booléenne)* Conventions de nommage et visibilité.
- [x] **D5** *(branche `correctifs-dette-technique` ; `config('groupemo.site_prive')`)* Un seul `routes/web.php` piloté par la config, au lieu de fichiers échangés.
- [x] **D6** *(branche `correctifs-dette-technique` ; `yarn.lock` seul, README)* Ne plus commiter `public/js` / `public/css`, et construire au déploiement.
- [x] **D7** ~~Faire le ménage dans les branches~~ **annulé** (choix : garder tout l'historique) ; vrai README écrit avec D6.

## Évolution demandée
- [x] **Refonte du design** *(demandée le 2026-11-24, appliquée le 2026-11-25)* : branche `Refonte-Design`. Proposition `Analyse/DESIGN.md` + maquette, puis L0 à L6 appliqués au site public et au BO. **Reste** : vérification par l'utilisateur sur http://localhost, styles en ligne des vues du BO, contenu TinyMCE, fusion dans `Analyse-Refonte`.
- [x] Démo au contenu fictif : branche `Demo-Contenu-Fictif`, à garder séparée (voir JOURNAL.md, 2026-11-24).
- [x] **Onglet « Charte graphique » du BO** *(demandé le 2026-11-29, commit `2cf1698`)* : polices, tailles des titres et textes, couleurs, boutons, réglables par le super admin et l'admin ; valeurs de départ = `CharteGraphique.pdf`. Migration lancée.

## Phase 3 : Renforcer formulaires et BO (troisième audit, analyse.md §7)
- [x] **S6** *(Refonte-BO, B7)* `password.confirm` sur le changement d'email (« mes informations », `user/*`).
- [ ] **S8** *(manuel, serveur ; copie locale `structure-robots/.env.preprod` corrigée)* Préprod : `APP_DEBUG=false`, debugbar coupée.
- [x] **S5** *(Refonte-BO, B7)* Validation des fiches utilisateur (email requis, unique).
- [x] **S1** *(Refonte-BO, B6)* Longueurs maximales et listes fermées sur le formulaire de contact.
- [x] **S3** *(Refonte-BO, B6 (purge quotidienne))* Ménage planifié des fichiers reçus orphelins.
- [x] **S7** *(Refonte-BO, middleware `EnTetesSecurite`)* En-têtes de sécurité globaux (HSTS, X-Frame-Options, nosniff, Referrer-Policy, CSP Report-Only).
- [x] **S9** *(Refonte-BO, B6)* Archives filtrées par service selon le rôle (commercial / RH).
- [x] **S2** *(Refonte-BO, B6 ; délai minimal de 3 s par jeton chiffré)* Limite d'accusés de réception par adresse email, délai minimal de remplissage.
- [x] **S4** *(Refonte-BO, B6 (24 mois par défaut, réglable))* *(durée à décider)* Purge RGPD des messages archivés.
- [x] **S10** *(Refonte-BO, B7 ; session chiffrée par défaut)* Limite de connexion par email seul, TOTP pour les admins, session chiffrée.
- [x] **S11** *(Refonte-BO, B6 ; `routes/admin-bo.php` supprimé)* Supprimer `routes/admin-bo.php`, parenthèses du filtre « Objet ».
- [x] **Refonte du back-office** *(demandée le 2026-11-29, branche `Refonte-BO`, commit `f5f807f`)* : « tout faire depuis le BO ». Proposition [REFONTE-BO.md](REFONTE-BO.md) + maquette `maquette-bo/`, 10 lots B0 à B9. 2FA facultative par QR code ; `/nos-produits` n'est plus redirigé vers la boutique (`7bcdc52`).

## Phase 4 : Référencement, moteurs génératifs et microdonnées (quatrième audit, analyse.md §8)
- [x] **R1** *(Refonte-SEO)* `robots.txt` servi par Laravel selon l'environnement (chemins relatifs, bon domaine du sitemap) ; `X-Robots-Tag: noindex` en préprod.
- [x] **R2** *(Refonte-SEO)* Vrai 404 pour les adresses inconnues.
- [x] **R10** *(Refonte-SEO)* Retirer les microdonnées fausses des composants Vue.
- [x] **R11** *(Refonte-SEO)* JSON-LD écrit par Laravel : Organization, WebSite, BreadcrumbList, Article, Product, Brand, JobPosting.
- [x] **R12** *(Refonte-SEO)* Une fiche `LocalBusiness` par agence (adresse, GPS, téléphone, horaires).
- [x] **R6** *(Refonte-SEO)* Contenu texte de chaque page écrit dans le HTML servi, lisible par les robots des IA.
- [x] **R3** *(Refonte-SEO : écran et compteur ; Refonte-Finitions : aperçu dans les fiches, titres produits raccourcis)* Écran « Contrôle SEO » dans le BO, aperçu Google dans les fiches article, produit et marque.
- [x] **R7** *(Refonte-SEO ; Refonte-Finitions : décision « autorisés », blocage réglable dans le BO, Réglages généraux)* Règles pour les robots des IA (recherche autorisée ; entraînement à trancher).
- [x] **R8** *(Refonte-SEO)* `/llms.txt` généré depuis la base.
- [x] **R4** *(Refonte-SEO ; Refonte-Finitions : favicon du Groupe MO rétabli)* Nettoyage des balises : `keywords`, `og:type` des articles, image de partage par défaut, `theme-color`, favicon à confirmer.
- [ ] **R5, R9, R13** *(manuel)* Search Console et Bing, adresse unique en 301, informations des agences identiques partout, validation des résultats enrichis.

## Phase 5 : Ce qui reste (cinquième analyse, analyse.md §9)
- [x] **F1** *(Refonte-Finitions)* Enregistrer le message de contact avant les mails ; erreur d'envoi notée au journal et signalée au visiteur.
- [ ] **C1** *(manuel, urgent)* Secrets exposés, puis dépôt privé ou historique purgé.
- [ ] **Mise en préprod** : fusionner `Analyse-Refonte` dans `PREPRODUCTION` (77 commits, 9 migrations), déployer, recette complète.
- [x] **F5** *(Refonte-Finitions ; + casse des vues sous Linux)* GitHub Action : tests, build, `yarn audit`, `composer audit` à chaque push.
- [x] **F2** *(Refonte-Finitions ; TinyMCE 7.9.3)* TinyMCE et tarteaucitron servis par Vite (ou `integrity`), TinyMCE à jour.
- [ ] **S8**, `LOG_LEVEL=warning`, Matomo *(manuel, décision)*.
- [x] **F4** *(Refonte-Finitions ; + db:seed réparé, Helpers en autoload, 5 failles Symfony corrigées)* Code mort (3 traits, `spatie/laravel-honeypot`, `welcome.blade.php`), PHPStan à 0.
- [x] **F3** *(Refonte-Finitions ; CSP appliquée sur les scripts par nonce, styles en ligne gardés ; TinyMCE 8, tarteaucitron 1.38)* Styles et scripts en ligne du BO retirés, CSP bloquante.
- [x] **F6** *(Refonte-Finitions ; CSS 289 → 55 Ko, WebP à l'envoi, commande images:optimiser à lancer sur le serveur)* Images en WebP, Vuetify importé à la demande.
- [x] **F7** *(Refonte-Finitions ; Vuetify 4, vue-router 5, Tailwind retiré : sortie figée)* Vuetify 4, vue-router 5, Tailwind 4.
- [ ] **Restes SEO** : une page par offre d'emploi + `JobPosting` *(aperçu Google, titres des produits, favicon et R7 faits sur Refonte-Finitions)*.
