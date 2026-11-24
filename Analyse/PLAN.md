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
- [ ] **PROCHAINE ÉTAPE : revue du design du site, pour une belle refonte** *(demandée le 2026-11-24)*. Partir de `Analyse` (code à jour : Laravel 13, Vue 3 + Vuetify 3, Vite), sur une branche dédiée. Commencer par un état des lieux visuel (captures bureau et mobile des pages publiques et du BO), puis proposer une direction graphique avant de coder. Le logo du groupe est déjà celui de Cedevium Services (`4c5c013`).
- [x] Démo au contenu fictif : branche `Demo-Contenu-Fictif`, à garder séparée (voir JOURNAL.md, 2026-11-24).
