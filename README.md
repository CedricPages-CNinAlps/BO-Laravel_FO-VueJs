# Groupe MO : site vitrine et back-office

Site public du Groupe MO (agences CMO Grenoble, DMO Chambéry, EMO Nord Isère) et son back-office de gestion des contenus.

- **Site public** : application Vue 3 + Vuetify 3 (`resources/js/front.js`, composant racine `Front.vue`), qui lit ses données dans `/data/*List`, chacune chargée à sa première lecture (`resources/js/stores/lazyList.js`). Chaque page est un fichier JS à part (`public/js/chunks/`).
- **Back-office** : Laravel 13 (PHP ≥ 8.3) + Blade + Bootstrap/Tailwind, sous `/bo-groupe-mo` (connexion obligatoire, droits par rôle).
- **Base** : MySQL.

Le dossier [`Analyse/`](Analyse/) contient l'analyse du code, le plan de travail, le journal des modifications, la procédure de mise en ligne et la liste des actions manuelles.

## Démarrer en local

Procédure complète (MAMP, PHP, `.env`, base, compte BO) : [Analyse/Publication.md §7](Analyse/Publication.md).

En bref :

```bash
composer install                # PHP 8.3 à 8.5 ; erreur de certificat SSL : voir Publication.md §7
cp .env.example .env            # puis compléter : voir Publication.md §7
php artisan key:generate
yarn install --frozen-lockfile
yarn build                      # ou `yarn dev` (Vite, rechargement à chaud) pendant le développement
```

Le site public est fermé (connexion obligatoire) partout sauf en production : voir `config('groupemo.site_prive')`.

## Commandes utiles

| Besoin | Commande |
|---|---|
| Développer (serveur Vite, rechargement à chaud ; le laisser tourner) | `yarn dev` |
| Compiler (local sans serveur Vite, ou mise en ligne) | `yarn build` |
| Lancer les tests | `php artisan test` |
| Vider les caches | `php artisan optimize:clear` |

## À savoir

- **Fichiers compilés non versionnés** : `public/build/` (JS, CSS et `manifest.json`, produits par `yarn build`, Vite). Pendant `yarn dev`, un fichier `public/hot` redirige les pages vers le serveur Vite : s'il reste après un arrêt brutal, le supprimer, sinon les pages chargent des fichiers introuvables. Après un `git clone`, ou après être passé par une branche ancienne qui les versionnait, il faut recompiler.
- **`public/js/editor.js` est écrit à la main** (configuration TinyMCE du BO) : il n'est pas compilé et reste versionné. Ce n'est pas une copie de `resources/js/editor.js`.
- **Gestionnaire JS : Yarn** (`yarn.lock`). Ne pas utiliser `npm install`, qui créerait un `package-lock.json` concurrent.
- **Secrets hors dépôt** : `.env`, `structure-robots/.env.*` et `database/seeders/data/users.csv` ne sont pas versionnés. Les garder ailleurs que dans le dépôt.
- **Un seul fichier de routes** (`routes/web.php`) pour tous les environnements.
- **Droits du BO** : matrice rôles × modules dans `config/groupemo.php`. Toute nouvelle page du BO doit y être ajoutée, sinon elle est refusée à tous.

## Mise en ligne

Liste des fichiers à envoyer, à ne pas écraser et à supprimer : [Analyse/Publication.md](Analyse/Publication.md).
