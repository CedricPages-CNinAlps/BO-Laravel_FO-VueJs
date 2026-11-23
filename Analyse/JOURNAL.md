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
| 2026-11-23 | C2 | `/store_file` : validation (pdf, jpg, png, doc, docx, 2 Mo max), stockage dans `storage/app/filereceived` sous un nom aléatoire, 5 envois par minute maximum. **Faille en plus de l'analyse** : `submit` joignait au mail n'importe quel chemin passé dans `filename` (`../../.env`), et l'envoyait à l'adresse saisie ; seul un nom produit par `store_file` est maintenant accepté. Le BO lit les fichiers via `contactsaved/file/{id}` (anciens envois compris), et un `.htaccess` bloque `public/uploads/filereceived/`. Front : envoi du fichier, **puis** du formulaire. Tests : `tests/Feature/ContactUploadTest.php` (5 OK). Constat : `RefreshDatabase` est inutilisable, car la migration `header_onglets` appelle `date()` sans nom de colonne. |
| 2026-11-23 | C3 | `/submit` : 5 envois max par IP en 10 minutes, honeypot `website` (réponse 200 sans envoi). Le message complet part à `VAR_MAIL_WEB` (et non plus à l'adresse saisie), avec en copie cachée le service choisi comme avant ; le visiteur ne reçoit qu'un accusé au texte fixe. `ProtectAgainstSpam` (spatie) non retenu : il exige un champ horodaté chiffré généré par Blade, incompatible avec le formulaire Vue. Tests : `tests/Feature/ContactSubmitTest.php` (3 OK). |
