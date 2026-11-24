# Correctifs manuels

Actions que le code ne peut pas faire. Elles se font chez l'hébergeur, sur le serveur, ou sur GitHub.
Les références (C1, C2…) renvoient à [analyse.md](analyse.md). Cocher au fur et à mesure et noter la date dans [JOURNAL.md](JOURNAL.md).

**Ordre impératif :** §1 (changer les secrets) avant §2 (historique). Purger l'historique sans changer les secrets ne protège rien, car ils ont pu être copiés.

---

## 1. C1 : changer les secrets exposés (urgent)

Fichiers en cause dans l'historique public : `structure-robots/.env.prod`, `.env.preprod`, `.env.local`, `.env.bak`, `.env.save`.
Secrets **réellement renseignés**, en prod et en preprod : `DB_PASSWORD`, `MAIL_PASSWORD`, `APP_KEY`. Les clés AWS, Pusher et Redis sont vides : rien à faire de ce côté.

### 1.1 Mot de passe de la base de données (prod puis preprod)
- [ ] Espace client de l'hébergeur → Bases de données → utilisateur MySQL de la **prod** → changer le mot de passe (long, aléatoire, généré par le gestionnaire de mots de passe).
- [ ] Sur le serveur, dans le `.env` de prod : mettre à jour `DB_PASSWORD`.
- [ ] Même chose pour la **preprod**, avec un mot de passe **différent**.
- [ ] Si `config:cache` est actif sur le serveur (voir §4) : lancer `php artisan config:clear` puis `php artisan config:cache`, sinon l'ancien mot de passe reste en cache.
- [ ] Vérifier que le site s'affiche (prod et preprod).
- [ ] Vérifier chez l'hébergeur que MySQL n'accepte **pas** de connexion depuis l'extérieur (accès distant désactivé ou limité à des IP).

### 1.2 Mot de passe SMTP
- [ ] Changer le mot de passe du compte mail utilisé par `MAIL_USERNAME`, dans le webmail ou l'espace client de l'hébergeur.
- [ ] Mettre à jour `MAIL_PASSWORD` dans le `.env` de prod et de preprod, puis vider le cache de config comme au §1.1.
- [ ] Tester le formulaire de contact : le mail doit bien arriver.
- [ ] Regarder dans les éléments envoyés et les journaux SMTP de l'hébergeur s'il y a eu des envois suspects.

### 1.3 `APP_KEY`
⚠️ Effets : toutes les sessions sont déconnectées et les cookies chiffrés deviennent invalides. Le site ne chiffre pas de données en base avec cette clé (aucun `encrypt()` ni cast `encrypted` dans le code), donc **aucune donnée n'est perdue**.
- [ ] Sur le serveur de **prod** : `php artisan key:generate --force`. La commande réécrit `APP_KEY` dans `.env`.
- [ ] Vider puis reconstruire le cache de config (§1.1).
- [ ] Même chose en **preprod**. Les deux clés doivent être **différentes**.
- [ ] Se reconnecter au BO pour vérifier.

### 1.4 Comptes du BO exposés (`users.csv`)
`database/seeders/data/users.csv` contenait l'email et le hash du mot de passe de 3 comptes. Un hash bcrypt peut être cassé si le mot de passe est faible.
- [ ] Dans le BO, faire changer le mot de passe de ces 3 comptes. La liste est dans le fichier local `database/seeders/data/users.csv`, qui n'est plus versionné.
- [ ] Si l'un de ces mots de passe sert ailleurs (messagerie, hébergeur…), le changer aussi.

---

## 2. C1 : historique git (une fois le §1 terminé)

Les fichiers ne sont plus suivis depuis le commit `16a0570` (branche `correctifs-securite-haute`), mais ils restent lisibles dans les anciens commits sur GitHub. Il faut choisir **une** option.

### Option A : passer le dépôt en privé (simple, 2 min)
- [ ] GitHub → dépôt `BO-Laravel_FO-VueJs` → Settings → General → Danger Zone → **Change visibility** → Private.
- Limite : ce qui a déjà été copié ou indexé reste dehors. C'est pour ça que le §1 est obligatoire dans tous les cas.

### Option B : purger l'historique (complet, environ 30 min, irréversible)
À faire avec Claude, en séance, car c'est une opération destructive.
- [ ] Prévenir toute personne qui a un clone du dépôt : elle devra **recloner**.
- [ ] Faire une sauvegarde : `git clone --mirror` dans un dossier à part.
- [ ] Lancer `git filter-repo` sur `structure-robots/.env*` et `database/seeders/data/users.csv`.
- [ ] Faire un force-push de **toutes** les branches et des tags (133 branches locales et distantes à ce jour : faire le ménage avant, voir D7).
- [ ] Demander à GitHub Support de purger les vues en cache des anciens commits.

---

## 3. C2 : vérifier les fichiers déjà envoyés en prod

Avant le correctif, `/store_file` acceptait n'importe quel fichier et le rangeait dans `public/`, donc accessible et exécutable.
- [ ] Sur le serveur de prod, lister `public/uploads/filereceived/`, par FTP ou en SSH avec `ls -la public/uploads/filereceived/`.
- [ ] Chercher les fichiers suspects : extensions `.php`, `.phtml`, `.phar`, `.htaccess`, `.js`, `.html`, `.svg`, ou une double extension du type `cv.pdf.php`.
- [ ] Si un fichier suspect est trouvé : **ne pas l'ouvrir dans le navigateur**. Le télécharger pour analyse, le supprimer du serveur, puis consulter les logs d'accès de l'hébergeur pour savoir s'il a été appelé. Dans ce cas, considérer le serveur comme compromis : en parler avant toute autre action.
- [ ] Au déploiement du correctif C2 : envoyer `public/uploads/filereceived/.htaccess` (bloque tout accès direct au dossier) et créer `storage/app/filereceived/` (inscriptible). Les nouveaux envois y sont rangés.
- [ ] Après le déploiement, vérifier que `https://<domaine>/uploads/filereceived/<un fichier existant>` renvoie **403**, et que le pictogramme PDF du BO (Archives contacts) ouvre bien le fichier.
- Les anciens CV n'ont **pas** besoin d'être déplacés : le BO les lit encore dans l'ancien dossier, via une route protégée.

---

## 4. C3 : après le déploiement du formulaire de contact

Le visiteur ne reçoit plus une copie de son message, seulement un accusé de réception au texte fixe. Le message complet part à `VAR_MAIL_WEB` (destinataire principal), avec en copie cachée le service choisi, comme avant.
- [ ] Vérifier que `VAR_MAIL_WEB` est bien renseigné dans le `.env` de prod, sinon le message complet ne part vers personne.
- [ ] Envoyer un message de test depuis le site : il doit arriver à `VAR_MAIL_WEB` et au service choisi, et l'accusé de réception à l'adresse saisie.
- [ ] Si les services veulent répondre directement : le bouton « Répondre » vise bien le visiteur (en-tête Reply-To).
- [ ] Prévenir les services : au-delà de 5 envois en 10 minutes depuis la même adresse IP, le formulaire refuse temporairement. Une entreprise dont tous les postes sortent par une seule IP peut être concernée.

## 5. C4 : valider la matrice des droits du BO

Les droits sont maintenant vérifiés côté serveur, d'après une matrice unique : `config/groupemo.php` (clé `permissions`). Un refus renvoie une erreur **403**. La matrice reprend ce que montraient les vues et le menu.

| Module | Lecture | Création / modification | Suppression |
|---|---|---|---|
| Contenus : activités, agences, marques, chantiers, contenus, page d'accueil, jumbotrons, piliers, actualités, produits, vidéos | tous | super, admin, éditeur | super, admin |
| Médiathèque images | tous | super, admin, éditeur, rh | super, admin, rh |
| Équipes, salariés, offres d'emploi | tous | super, admin, éditeur, rh | super, admin, rh |
| Header, footer (logos, réseaux) | super, admin | super, admin | super, admin |
| Services contacts | super, admin, commerce | super, admin | super, admin |
| Archives contacts | super, admin, commerce, rh | — | super, admin |
| Utilisateurs | super, admin | super, admin | super, admin |
| Mes informations, mot de passe | chacun pour **son** compte uniquement | | |

Comptes utilisateurs : un super admin gère tous les comptes sauf les super admins ; un admin gère tous les comptes sauf les super admins et les admins. Le rôle `superAdmin` ne peut être attribué par personne depuis le BO.

**Écarts avec les vues, à confirmer :**
- [ ] Le rôle **rh** voyait un bouton « Supprimer » sur les contenus du site (marques, produits, vidéos…) alors qu'il ne peut ni les créer ni les modifier, et qu'ils n'apparaissent pas dans son menu. Ce droit est **retiré**.
- [ ] Un **admin** pouvait nommer un autre compte admin, mais ne pouvait plus le gérer ensuite. Ce droit est **retiré** : seul un super admin nomme des admins.
- [ ] La **lecture** des contenus reste ouverte à tous les rôles, comme avant, même pour les modules absents de leur menu. À restreindre ?
- [ ] Le rôle **rh** accède aux archives contacts : il voit le détail de **tous** les contacts, pas seulement ceux du recrutement. C'était déjà le cas, sauf dans la liste. À restreindre ?

Au déploiement :
- [ ] Ajouter `USER_RH='rh'` dans le `.env` de prod (absent jusqu'ici ; `config/groupemo.php` prend `rh` par défaut, mais les vues lisent encore `env('USER_RH')`).
- [ ] Lancer `php artisan config:clear`, puis `config:cache` si la prod l'utilise : `config/groupemo.php` est un nouveau fichier.
- [ ] Se connecter avec un compte de chaque rôle et vérifier son menu.

## 6. C6 : après le déploiement

- [ ] Envoyer `public/images/import/.htaccess` sur le serveur (sans toucher aux images du dossier).
- [ ] Vérifier que le module Apache `mod_headers` est actif : `curl -I https://<domaine>/images/import/brands/<un fichier>.svg` doit afficher `Content-Security-Policy: default-src 'none'…`. Sinon, demander à l'hébergeur d'activer `mod_headers`.
- [ ] Parcourir le site public : pages produits, marques, articles, offres d'emploi, CGU/CGV, footer. La mise en forme (gras, listes, tableaux, liens, couleurs) doit être identique. Seuls disparaissent les scripts et attributs `on…=`, absents de la base au 2026-11-23.
- [ ] Les liens « nouvel onglet » (`target="_blank"`, 55 en base) doivent toujours s'ouvrir dans un nouvel onglet.

## 7. C7 : après le déploiement

Les éléments hors ligne ne sont plus envoyés au navigateur. Ce qui était déjà invisible à l'écran le reste. Seule différence visible : l'adresse directe d'un article, d'une marque ou d'un produit hors ligne n'affiche plus son contenu.
- [ ] Vérifier la page d'accueil (sections produits, marques, actualités, catégories), le menu, les pages Équipe et Recrutement.
- [ ] Si un contenu hors ligne doit rester accessible par lien direct (aperçu avant publication…), le signaler : il faudra une autre solution qu'une liste publique.

## 8. C8 : Matomo et RGPD (décision à prendre)

Le site charge Matomo **deux fois** :
1. Par **tarteaucitron** (`home.blade.php`), seulement après consentement, vers `matomo.groupe-mo.fr`, site 3 (site 5 en preprod).
2. Par **vue-matomo** (`resources/js/front.js`), **sans consentement et avec cookies** (`requireConsent: false`, `disableCookies: false`), vers `MIX_APP_URL` (`https://www.groupe-mo.fr/matomo.js`). Cette adresse renvoie **403** au 2026-11-23 : en prod, ce second traceur ne fonctionne sans doute pas du tout.

À choisir :
- [ ] **A. Retirer vue-matomo** et garder tarteaucitron seul. Conforme, mais le suivi ne voit plus les changements de page internes au site Vue : seule la première page de chaque visite serait comptée.
- [ ] **B. Corriger vue-matomo en mode exempté CNIL** : `host` vers `https://matomo.groupe-mo.fr`, `disableCookies: true`, retirer le job `matomo` de tarteaucitron (sinon double comptage). Il faut aussi, côté serveur Matomo, anonymiser les IP et respecter les autres conditions de l'exemption (finalité de mesure d'audience uniquement, pas de recoupement). Statistiques complètes sans bannière pour Matomo.
- [ ] **C. Corriger vue-matomo en le soumettant au consentement** : `host` corrigé, `requireConsent: true`, consentement transmis par tarteaucitron. Statistiques seulement pour les visiteurs qui acceptent.

Google Analytics (`gtag`) reste soumis au consentement par tarteaucitron : rien à changer.

## 9. Vérifications sur le serveur

- [ ] **C5** : regarder si `bootstrap/cache/config.php` existe sur le serveur **avant** de déployer, et noter le résultat dans JOURNAL.md. S'il existe, la prod tourne aujourd'hui avec des rôles et des adresses de service à `null` (tout le monde voit tout dans le BO, et le formulaire de contact peut planter sur une copie cachée vide). Depuis le correctif C5, `config:cache` est sans danger : le lancer après chaque modification du `.env` (`php artisan config:cache`).
- [ ] Vérifier dans le `.env` de prod que toutes les adresses `VAR_MAIL_*` sont renseignées : une adresse vide fait échouer l'envoi du formulaire (erreur 500) pour le service concerné.
- [ ] Supprimer du serveur le dossier `structure-robots/` et les copies `.env.*` à la racine, s'ils y sont (voir [Publication.md](Publication.md) §4).
- [ ] Vérifier que `https://<domaine>/.env` et `https://<domaine>/structure-robots/.env.prod` renvoient bien une erreur 403 ou 404.


## 10. D1 back : Laravel 13 (branche `Refonte-Laravel13`)

- [ ] Sur l'hébergeur, passer PHP en **8.3 ou plus** *avant* d'envoyer ce code : Laravel 13 ne démarre pas en dessous. Extensions nécessaires : `gd` ou `imagick` (selon `IMAGE_DRIVER`), `fileinfo`, `pdo_mysql`, `mbstring`, `openssl`.
- [ ] Envoyer le nouveau `vendor/` (ou lancer `composer install --no-dev --optimize-autoloader` sur le serveur), puis `php artisan migrate --force` : la migration `2026_11_24_000000_upgrade_activity_log_table_to_v4` ajoute les colonnes `event` et `batch_uuid`, sans lesquelles activitylog v4 ne peut rien enregistrer. Aujourd'hui, aucun code n'écrit dans le journal : les traits `Common` et `TraceActivities` ne sont utilisés nulle part, et la table est vide en local.
- [ ] Supprimer `bootstrap/cache/packages.php` et `services.php` sur le serveur s'ils y sont (`php artisan optimize:clear` le fait) : ils citent des paquets retirés.
- [ ] Après déploiement, envoyer une image depuis le BO (Images → Ajouter) pour contrôler le redimensionnement en `imagick`, que je n'ai pas pu tester en local.
- [ ] Reconstruire l'image Docker (`.docker/php/Dockerfile`, PHP 8.3) si elle sert encore : elle n'a pas été construite, Docker Desktop était arrêté.

## 11. D1 front : Vite (branche `Refonte-Vite`)

- [ ] Au déploiement, envoyer `public/build/` en entier (produit par `yarn build`) ; ne jamais envoyer `public/hot`. Les anciens `public/js/front.js`, `public/js/backoffice.js`, `public/js/chunks/`, `public/css/app.css` et `public/mix-manifest.json` ne servent plus et peuvent être supprimés du serveur (garder `public/js/editor.js`).
- [ ] Le BO charge jQuery 3.6.4 depuis jsDelivr (avec contrôle d’intégrité), comme TinyMCE : si la prod bloque les CDN, il faudra l'héberger dans `public/js/`.
- [ ] Vérifier dans Matomo la part de visiteurs sur des navigateurs antérieurs à 2020 (IE11, iOS 13 ou moins) : le site ne les vise plus. S'il y en a, ajouter `@vitejs/plugin-legacy`.
- [ ] Constat sans rapport avec Vite (déjà vrai avant) : vue-matomo charge `matomo.js` depuis l'adresse du site (`MIX_APP_URL`) et non depuis le serveur Matomo. Il reçoit donc une page HTML (« Unexpected token '<' ») et ne suit pas les changements de page. À traiter avec C8 (§8).

## 12. D1 front : Vue 3 + Vuetify 3 (branche `Refonte-Vue3`)

- [ ] Après déploiement, faire le tour du site public sur un vrai téléphone et un ordinateur, avec les vraies images (absentes en local, elles n'ont pas pu être comparées) : logo de l'en-tête, cartes agences, marques et produits, carrousels.
- [ ] Tester sur la prod : « Demander un devis » depuis un produit, « Nous contacter » depuis une agence et « Postuler » depuis une offre d'emploi, qui doivent pré-remplir le formulaire de contact (ces données passent maintenant par `history.state`). La fenêtre d'une offre d'emploi n'a pas pu être testée : aucune offre en ligne dans la base locale.
- [ ] Constat sans rapport avec la migration (déjà vrai avant) : le formulaire « Ouverture de compte » passe une chaîne (« Administration ») là où la liste attend un tableau (avertissement Vue dans la console).

## 13. Ménage npm (branche `Refonte-NPM`)

- [ ] Après déploiement, ouvrir les menus « Médias » et « Équipes » du BO, et le menu replié sur téléphone : ils passent de Bootstrap 4 (CDN) à Bootstrap 5.
- [ ] Sur le serveur, `yarn install` puis `yarn build` (le `yarn.lock` a été régénéré).

## 14. N1 et N2 (branche `Analyse-Securite-N1-N2`)

- [ ] Envoyer `public/videos/.htaccess` sur le serveur, sans toucher aux vidéos du dossier.
- [ ] Lister `public/videos/` sur le serveur et chercher des fichiers à l'extension inattendue (`.html`, `.htm`, `.svg`, `.pht`, `.shtml`, double extension) : ils ont pu être envoyés avant le correctif. Ne pas les ouvrir dans le navigateur ; les télécharger pour analyse puis les supprimer.
- [ ] Les images supprimées avant ce correctif ont pu effacer le fichier d'une autre (N2) : parcourir la médiathèque du BO à la recherche de vignettes cassées.

## 15. P3 : méta par URL

- [ ] Après déploiement, coller l'adresse d'un article et d'un produit dans l'inspecteur de publication de LinkedIn (https://www.linkedin.com/post-inspector/) ou le débogueur de partage de Facebook : le titre, la description et l'image doivent être ceux de la page, plus « Accueil Groupe MO ». Ces outils gardent l'ancien aperçu en cache : demander un nouveau passage.
- [ ] Dans la Search Console de Google, inspecter une URL de produit : le titre indexé doit être le bon.

## 16. N5 : sitemap

- [ ] Après déploiement, soumettre de nouveau `https://<domaine>/sitemap.xml` dans la Search Console de Google (Sitemaps) et vérifier qu'il est lu sans erreur. Les anciennes « pages » qui étaient des images disparaîtront d'elles-mêmes.

## 17. N12 : table `images`

- [ ] Au déploiement, `php artisan migrate --force` supprime la table `images` de l'ancien module, **seulement si elle est vide**. Si la commande affiche « la table `images` n'est pas vide, elle est conservée », regarder son contenu (`SELECT * FROM images`) avant de la supprimer à la main : le site n'utilise que `pictures`.
