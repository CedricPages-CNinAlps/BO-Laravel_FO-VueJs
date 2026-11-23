# Journal

| Date | Quoi | Détail |
|---|---|---|
| 2026-11-23 | Création branche `Analyse` | Créée depuis `PREPRODUCTION`. Les modifications non commitées existantes (assets, lockfiles, `.htaccess`) ont suivi, sans y toucher. |
| 2026-11-23 | Analyse initiale | CONTEXTE.md, analyse.md (rapport), PLAN.md rédigés. Lecture du code, sans exécution ni tests. |
| 2026-11-23 | Estimations | Temps de développement avec Claude ajoutés à chaque point d'analyse.md, avec un tableau de synthèse par phase. |
| 2026-11-23 | Publication.md | Liste push / ne pas écraser / supprimer pour la prod. Découverte : `users.csv` (hashs) commité, ajouté à C1. |
| 2026-11-23 | Procédure locale | Ajoutée en §7 de Publication.md. Constats : le lock exige PHP 8.1–8.2 (échec en 8.3.1), Docker inutilisable (PHP 7.4, service redis manquant), `USER_RH` absent des .env. |
| 2026-11-23 | PHP local | Publication.md §7 : PHP 8.2.35 (MAMP 5.0.7), la plus récente compatible avec le lock. PHP 8.5 reporté après D1. |
| 2026-11-23 | PHP 8.5.12 retenu | Choix de l'utilisateur. PATH et PHPRC (variables utilisateur) pointés sur MAMP php8.5.12, `fileinfo` activé dans son php.ini. Laravel démarre, mais `composer install` est bloqué par `nette/schema` (< 8.3) tant que D1 n'est pas fait. |
| 2026-11-23 | Branche `correctifs-securite-haute` | C1 (partie code) : secrets et `users.csv` retirés du suivi, `.gitignore` complété. CORRECTIFS-MANUELS.md créé : actions hébergeur, serveur et GitHub à faire à la main (secrets, historique, contrôle des envois C2, vérifs serveur). |
