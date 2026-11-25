# Refonte du design — proposition (branche `Refonte-Design`, 2026-11-25)

> **Statut (2026-11-25) : validée et appliquée au site public** sur la branche `Refonte-Design` (étapes L0 à L5, voir § 6). Le back-office (L6) reste à faire. La maquette se trouve dans
> `Analyse/maquette-design/` et s'ouvre d'un double-clic sur `index.html` (aucun serveur ni dépendance).
> Ajouter `?calme` à l'adresse pour la voir sans animation.

| Fichier | Contenu |
|---|---|
| `maquette-design/index.html` | Accueil complet : héros animé, services, chiffres, valeurs, agences, marques, actualités, appel à l'action, pied de page |
| `maquette-design/page.html` | Modèle de page intérieure (« Le groupe ») : en-tête de page, fil d'Ariane, texte du BO, équipe filtrable, formulaire |
| `maquette-design/systeme.html` | Système de design : couleurs et contrastes, typographie, espaces, boutons, cartes, champs, mouvement, **back-office**, règles |
| `maquette-design/tokens.css` | Jetons de design : **la source unique**, reprise telle quelle dans `resources/css/tokens.css` |
| `maquette-design/composants.css` | Composants communs (bouton, carte, titre de section, en-tête, pied de page, champs, texte riche…) |
| `maquette-design/animations.js` | Animations en JS natif (référence de comportement pour les directives et composables Vue) |
| `maquette-design/fonts/` | Plus Jakarta Sans variable (latin et latin étendu, licence OFL) |

---

## 1. État des lieux (mesuré dans le code au 2026-11-25)

| Constat | Mesure | Conséquence |
|---|---|---|
| Couleur principale illisible en texte | `#079e39` sur blanc : **3,52:1**, sous le seuil AA de 4,5:1 ; utilisée **97 fois** (texte, icônes, boutons à texte blanc) | Non conforme à l'accessibilité (RGAA / WCAG AA) |
| Plusieurs verts et gris concurrents | `#079e39`, `#11a84b`, `#036358`, `green darken-3` (29 fois), `#eef1f1`, `#f5f5f5`, `grey-lighten-4`… | Teintes qui varient d'une page à l'autre |
| Police répétée partout | `font-family: 'Fira Sans'` écrit **126 fois** | Une police définie une seule fois suffit |
| Police chargée depuis Google | `Fira-Sans-Font.css` → `fonts.gstatic.com` | Adresse IP des visiteurs transmise à Google (RGPD) |
| Surcharges forcées | **251 `!important`** dans le front | Chaque correction en appelle une autre |
| Points de rupture | **~30 valeurs différentes** (220, 300, 344, 374, 440, 530, 822, 1268, 1699 px…) | Rendu imprévisible entre deux tailles d'écran |
| Styles en ligne | **173 attributs `style="…"`** dans 45 composants | Impossible à uniformiser sans les sortir |
| Composants en double | 5 en-têtes de page (`Jumbotron`, `JumbotronArticle`, `JumbotronBrand`, `JumbotronProduct`, `LightJumbotron`) ; 12 des 17 `Bloc*.vue` sont des cartes | Le même élément est stylé 5 ou 12 fois |
| Texte non sélectionnable | `* { user-select: none }` dans `Front.vue` | Impossible de copier une adresse, un téléphone ou une référence produit |
| Texte justifié, titres alignés à droite | `p { text-align: justify }`, `h1 { justify-content: flex-end; font-size: 6rem }` | Lecture difficile, titres énormes sur mobile |
| Icônes | Police `@mdi/font` complète (**373 Ko** en woff2, plus le CSS) pour **11 icônes** utilisées | Poids inutile |
| Back-office à part | Blade + Tailwind + **Bootstrap 5 + jQuery**, police **Nunito**, accents **indigo** (Breeze) | Deux identités visuelles et deux frameworks CSS |
| Logo | Logo Cedevium Services (`4c5c013`) : texte bleu nuit sur fond transparent | Illisible tel quel sur un fond sombre → placé dans une pastille blanche |

## 2. Direction graphique : « Bâtisseurs »

Une identité **sombre, chaleureuse et vivante**, tirée du logo :

- **Encre** (`#15132E`, le bleu nuit du logo) pour les grandes zones : héros, chiffres, pied de page. Le site gagne en contraste et en caractère. Les photos de chantier (oranges, jaunes) ressortent.
- **Vert action** (`#00875A`) : un seul vert, pour tout ce qui se clique. Il reste dans la famille du vert historique mais passe le contraste AA (4,55:1).
- **Dégradé signature du logo** (rouge → jaune → vert → cyan → violet), **toujours dosé** : un mot du titre, le trait sous l'onglet actif, la barre de lecture, le liseré du pied de page, le fond animé du héros.
- **Une seule police**, Plus Jakarta Sans (variable 200–800, ~49 Ko), géométrique et chaleureuse, avec des titres très gras et serrés. Elle est hébergée sur le site.
- **Formes douces** : boutons en pilule, cartes à 16 px, médias à 28 px, ombres teintées encre (jamais noires).
- **Rythme** : sections alternant blanc, `--fond` et encre ; marges fluides de 64 à 128 px ; contenu sur 1 280 px maximum.

Détail des jetons (valeurs, contrastes, usages) : `maquette-design/systeme.html` et `tokens.css`.

## 3. Uniformisation : une source, des composants uniques

### 3.1 Les jetons alimentent tout

```
resources/css/tokens.css  ──►  thème Vuetify (createVuetify({ theme, defaults }))      → site public
                          ──►  tailwind.config.js (theme.extend.colors = var(--…))     → back-office
                          ──►  composants Vue / Blade (var(--…) uniquement)
```

- Vuetify : thème `groupeMo` (primary = `--vert`, secondary = `--encre`, etc.) et **`defaults`** globaux (`VBtn: { rounded: 'pill', variant: 'flat' }`, `VCard: { rounded: 'lg', elevation: 0 }`, `VTextField: { variant: 'outlined', density: 'comfortable' }`). Les 29 `color="green darken-3"` et autres disparaissent.
- Tailwind (BO) : `colors`, `fontFamily`, `borderRadius` et `boxShadow` pointent vers les mêmes variables.

### 3.2 Correspondance ancien → nouveau

| Aujourd'hui | Demain |
|---|---|
| `Jumbotron`, `JumbotronArticle`, `JumbotronBrand`, `JumbotronProduct`, `LightJumbotron` | **`PageHero`** (variantes : `accueil`, `page`, `fiche`) |
| `SectionSubTitle` + `h2` en capitales | **`SectionTitre`** (sur-titre + titre + chapeau, gauche ou centré) |
| `BlocActivity`, `BlocHomeActivity`, `BlocAgence`, `BlocAgenceDetail`, `BlocArticle`, `BlocCategoriesHome`, `BlocJobOffer`, `BlocMarque`, `BlocPillars`, `BlocProduit`, `BlocProduitFromMarque`, `BlocTeam` | **`BaseCarte`** (slots média / corps / pied, options `incline`, `sombre`) + gabarits de grille |
| `BlocCounter`, `BlocBisCounter`, `SectionCounter` | **`SectionChiffres`** (une seule version) |
| `Slider`, `SliderBrands`, `SectionSliderBrands`, `CarrouselBrandFilter` | **`BandeauDefilant`** (marques) + carrousel Vuetify habillé pour les produits |
| `v-btn` gris « elevated » + icône verte (menu) | **en-tête** : barre de navigation + menu mobile plein écran |
| `FooterNew` | **`PiedDePage`** (même structure, nouveau style) |
| HTML du BO affiché par `v-safe-html` (styles en ligne CKEditor) | conteneur **`.prose`** : un seul habillage pour tous les contenus saisis |
| `BlocMap` (Leaflet) | même carte Leaflet, **tuiles sombres + repères animés** |
| Formulaires contact / compte pro / candidature | **mêmes champs** (48 px, libellé visible, erreur reliée au champ) |

### 3.3 Règles de code (vérifiées en revue)

1. Aucune couleur, taille ou durée en dur dans un composant : uniquement des jetons.
2. Zéro `!important` ; styles `scoped` ; la typographie vient de la base.
3. Quatre points de rupture, ceux de Vuetify (600, 960, 1 280, 1 920 px). Titres en `clamp()`.
4. Zéro `style="…"` dans les gabarits.
5. Texte aligné à gauche et sélectionnable ; `user-select: none` retiré.
6. Icônes : `@mdi/js` (SVG, seulement les 11 utilisées) avec le jeu `mdi-svg` de Vuetify, à la place de `@mdi/font`.

## 4. Animations : ce qui bouge, comment, avec quoi

Principe : **une animation sert à guider l'œil ou à confirmer une action**, jamais à faire attendre. On anime uniquement `transform` et `opacity`. Il y a un seul canvas WebGL (le héros de l'accueil). Tout se met en pause hors écran et tout est coupé si le visiteur règle son système sur « réduire les animations ».

| Élément | Effet | Outil en production | Dans la maquette |
|---|---|---|---|
| Héros de l'accueil | Fond « aurore » animé aux couleurs du logo, qui suit doucement la souris ; grain léger | shader WebGL natif (`design/HeroAurore.vue`, repli sur un dégradé CSS si WebGL est absent) | idem |
| Titres | Apparition mot par mot, montée masquée | directive `v-titre` (découpage JS + CSS) | idem |
| Mot clé du titre | Dégradé du logo qui glisse lentement | CSS `@keyframes` | idem |
| Photo du héros | Rideau qui se lève, puis parallaxe au défilement | `v-revele:image` (CSS `clip-path`) + parallaxe JS | idem |
| Pastilles flottantes | Lévitation lente | CSS | idem |
| Défilement de la page | Défilement fluide, ancres comprises | **Lenis** (désactivé si mouvements réduits) | non simulé |
| En-tête | Transparent sur le héros, puis verre dépoli et compact ; se cache en descendant, revient en remontant | CSS + petit composable Vue | idem |
| Barre de lecture | Fine barre au dégradé en haut de page | CSS (variable `--progression`) | idem |
| Menu mobile | Ouverture circulaire depuis le bouton, liens en cascade | CSS `clip-path` | idem |
| Bandeau de services | Texte qui défile en continu, incliné | CSS `@keyframes` | idem |
| Sections et cartes | Apparition au défilement, en cascade | **directive `v-revele`** (IntersectionObserver) | idem |
| Cartes produits / marques / équipe | Inclinaison 3D et reflet au survol (ordinateur seulement) | directive `v-incline` | idem |
| Toutes les cartes | Zoom lent de l'image, ombre qui monte, trait au dégradé qui se dessine | CSS | idem |
| Boutons | Remplissage qui glisse, flèche qui avance ; boutons principaux « aimantés » | CSS + petit composable | idem |
| Chiffres clés | Compteurs de 0 à la valeur à l'arrivée à l'écran | directive `v-compteur` | idem |
| Valeurs | Titre collant à gauche, liste qui défile à droite ; icône qui pivote au survol | CSS `position: sticky` | idem |
| Agences | Repères qui pulsent, trajet animé entre les deux magasins, badge « Ouvert » vivant (calculé selon les horaires) | CSS / SVG sur la carte Leaflet | SVG statique |
| Marques | Logos en défilement continu, gris → couleur au survol, pause au survol | CSS | idem |
| Filtre d'équipe et catalogue | Indicateur d'onglet qui glisse, cartes qui se réordonnent | **`<TransitionGroup>`** de Vue (technique FLIP) | JS natif |
| Changement de page | Fondu et légère montée entre deux routes | **`<Transition>`** autour de `<router-view>` | — |
| Bloc « Prenons un café » | Halo conique du dégradé qui tourne lentement | CSS | idem |
| Retour en haut | Bouton avec anneau de progression de lecture | CSS + SVG | idem |
| Back-office | Retours d'action seulement : survol des lignes, interrupteurs, notifications | CSS / Tailwind | idem |

**Bibliothèques ajoutées** : `lenis` 1.3.28 seulement (défilement fluide), plus `@fontsource-variable/plus-jakarta-sans` 5.3.0 (police auto-hébergée) et `@mdi/js` 7.4.47 (icônes SVG). Anime.js, Atropos et OGL, envisagés d'abord, ont été écartés à l'application : chacun ne remplaçait que quelques dizaines de lignes (Atropos impose en plus une structure HTML à 4 niveaux). Toutes les animations sont dans `resources/js/design/animations.js` (directives `v-revele`, `v-titre`, `v-incline`, `v-aimant`, `v-compteur`) et `design/HeroAurore.vue`. Retirés : `@mdi/font` (~373 Ko), Fira Sans chez Google, et Tailwind + Bootstrap du site public (le BO les garde).

**Écartées** : Vanta.js (three.js, ~600 Ko, pour un effet que fait OGL), ShaderGradient (React seulement), Curtains.js (abandonné), particles.js (abandonné), et tsParticles (un second effet de fond chargerait trop la page). HyperFrames reste possible plus tard pour une **vidéo de présentation** du groupe générée à partir de ces pages.

## 5. Accessibilité et performance : objectifs

- Contraste AA partout (vérifié par jeton dans `systeme.html`) ; focus visible ; cibles ≥ 44 px ; lien d'évitement ; `aria-current` sur la navigation ; menu mobile fermable par Échap.
- `prefers-reduced-motion` : durées à 0, fond du héros figé, Lenis non lancé, compteurs affichés directement.
- Le contenu reste lisible sans JavaScript ni WebGL. Les chiffres sont écrits dans le HTML.
- Objectif Lighthouse mobile : **Performance ≥ 90, Accessibilité ≥ 95**. Images en `loading="lazy"` sous la ligne de flottaison. Police préchargée. Un seul canvas, à densité de pixels plafonnée.

## 6. Mise en œuvre proposée (sur `Refonte-Design`, un commit par lot)

| Lot | Contenu | Risque |
|---|---|---|
| **L0 Fondations** | `tokens.css`, police auto-hébergée (`@fontsource-variable/plus-jakarta-sans`), thème et `defaults` Vuetify, `@mdi/js`, base typographique. Suppression de `Fira-Sans-Font.css`, de `user-select: none` et des surcharges globales `h1`/`h2`/`p` de `Front.vue` | Moyen : touche toutes les pages, à vérifier visuellement |
| **L1 Coquille** | En-tête, menu mobile, pied de page, retour en haut, barre de lecture, transition de page, Lenis, directive `v-revele` | Faible |
| **L2 Composants** | `PageHero`, `SectionTitre`, `BaseCarte`, `SectionChiffres`, `BandeauDefilant`, `.prose`, champs | Moyen : remplace 5 + 12 composants |
| **L3 Accueil** | Héros WebGL, sections dans l'ordre de la maquette ; les blocs de contenu du BO (`SectionContent`) gardent leurs emplacements | Moyen |
| **L4 Pages** | Le groupe, marques et fiche marque, catalogue et fiche produit, actualités et article, agences (Leaflet habillé), recrutement, CGU / CGV | Moyen : nombreuses pages |
| **L5 Formulaires** | Contact, ouverture de compte pro, candidature : mêmes champs, mêmes messages d'erreur | Faible ; les tests existants doivent rester verts |
| **L6 Back-office** | Tailwind lit les jetons, police commune, menu latéral encre ; Bootstrap et jQuery retirés si les vues le permettent (sinon lot séparé) | Élevé si jQuery est retiré : beaucoup de scripts en ligne |
| **L7 Vérification** | Captures avant/après (bureau et mobile), Lighthouse, test avec mouvements réduits et sans WebGL, recherche des derniers `!important`, `style=` et couleurs en dur | — |

## 7. Décisions à prendre avant de coder

1. **Direction générale** : la valider telle quelle (fond encre, dégradé du logo, Plus Jakarta Sans) ou demander une variante (plus claire, ou en gardant Fira Sans).
2. **Logo** : garder celui de Cedevium Services dans une pastille blanche, ou prévoir une version claire (texte blanc) pour les fonds sombres.
3. **Niveau d'animation** : celui de la maquette, ou plus sobre (sans fond WebGL ni inclinaison 3D).
4. **Back-office** : l'inclure dans ce chantier (L6), ou en faire une branche à part (`Refonte-Design-BO`).
5. **Textes** : les accroches de la maquette (« Tout ce qu'il faut pour que le chantier avance »…) sont des propositions. Les textes définitifs restent modifiables dans le BO.
