# Journal

| Date | Quoi | Détail |
|---|---|---|
| 2026-11-23 | Création branche `Analyse` | Créée depuis `PREPRODUCTION`. Les modifications non commitées existantes (assets, lockfiles, `.htaccess`) ont suivi, sans y toucher. |
| 2026-11-23 | Analyse initiale | CONTEXTE.md, analyse.md (rapport), PLAN.md rédigés. Lecture du code, sans exécution ni tests. |
| 2026-11-23 | Estimations | Temps de développement avec Claude ajoutés à chaque point d'analyse.md, avec un tableau de synthèse par phase. |
| 2026-11-23 | Publication.md | Liste push / ne pas écraser / supprimer pour la prod. Découverte : `users.csv` (hashs) commité, ajouté à C1. |
| 2026-11-23 | Procédure locale | Ajoutée en §7 de Publication.md. Constats : le lock exige PHP 8.1–8.2 (échec en 8.3.1), Docker inutilisable (PHP 7.4, service redis manquant), `USER_RH` absent des .env. |
