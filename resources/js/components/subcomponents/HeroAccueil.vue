<template>
    <!-- Héros de l'accueil : titre et photo saisis dans le BO (Jumbotron de la page 1), fond animé aux couleurs du logo -->
    <section class="heros" aria-labelledby="titre-heros">
        <HeroAurore/>
        <div class="conteneur heros__grille">
            <div>
                <span v-if="magasins" class="badge badge--verre" v-revele><span class="point-vivant"></span> {{ magasins }} magasins en Isère et Savoie</span>
                <h1 id="titre-heros" v-titre:degrade="jumbotron ? jumbotron.title : ''"></h1>
                <div class="heros__chapeau" v-revele="3">
                    <span v-if="jumbotron && jumbotron.content && jumbotron.content !== 'NULL'" v-safe-html="jumbotron.content"></span>
                    <template v-else>{{ $texte('accueil.heros.chapeau') }}</template>
                </div>
                <div class="actions heros__actions" v-revele="4">
                    <a class="bouton" href="#services" v-aimant>Découvrir nos services <span class="fleche" aria-hidden="true">→</span></a>
                    <router-link class="bouton bouton--fantome" to="/agences">Trouver une agence</router-link>
                </div>
            </div>
            <div v-if="jumbotron" class="heros__media" v-revele="2">
                <div class="heros__photo" v-revele:image @mouseenter="glisser" @mouseleave="recentrer">
                    <img ref="photo" :src="jumbotron.img" :alt="jumbotron.alt" fetchpriority="high">
                </div>
                <div class="heros__flottant heros__flottant--1">
                    <span class="heros__icone" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v8H3zM14 10h4l3 3v2h-7"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                    </span>
                    <span><strong>{{ $texte('accueil.heros.pastille1_fort') }}</strong>{{ $texte('accueil.heros.pastille1') }}</span>
                </div>
                <div class="heros__flottant heros__flottant--2">
                    <span class="heros__icone heros__icone--orange" aria-hidden="true">☕</span>
                    <span><strong>{{ $texte('accueil.heros.pastille2_fort') }}</strong>{{ $texte('accueil.heros.pastille2') }}</span>
                </div>
            </div>
        </div>
        <a class="defiler" href="#services" aria-label="Faire défiler vers nos services"><span></span>Défiler</a>
    </section>
</template>

<script>
import store from "../../stores/app"
import HeroAurore from "../../design/HeroAurore.vue"
import {estCalme} from "../../design/animations"

// Balayage de la photo au survol : elle glisse vers un coin, puis l'autre, et revient au centre
const CENTRE = {objectPosition: '50% 50%'}
// vitesse constante : mouvement linéaire, chaque étape dure en proportion de la distance (½, 1, ½ diagonale)
const BALAYAGE = [CENTRE, {objectPosition: '0% 0%', offset: .25}, {objectPosition: '100% 100%', offset: .75}, CENTRE]

export default {
    name: 'HeroAccueil',
    components: {HeroAurore},
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        jumbotron() {
            return this.jumbotronsList.find(jumbotron => jumbotron.header_onglets_id === 1)
        },
        agencesList() {
            return store.getters['content/agencesList']
        },
        magasins() {
            return this.agencesList.filter(agence => agence.address !== '').length
        },
    },
    methods: {
        // part de la position actuelle (retour en cours éventuel), puis boucle tant que la souris reste dessus
        glisser() {
            const img = this.$refs.photo
            if (!img || estCalme()) return
            const depart = {objectPosition: getComputedStyle(img).objectPosition}
            this.balayage?.cancel()
            this.balayage = img.animate([depart, ...BALAYAGE.slice(1)], {duration: 14000, easing: 'linear'})
            this.balayage.onfinish = () => {
                this.balayage = img.animate(BALAYAGE, {duration: 14000, easing: 'linear', iterations: Infinity})
            }
        },
        // la souris sort : la photo revient en douceur au centre
        recentrer() {
            const img = this.$refs.photo
            if (!img || !this.balayage) return
            const depart = {objectPosition: getComputedStyle(img).objectPosition}
            this.balayage.onfinish = null
            this.balayage.cancel()
            this.balayage = img.animate([depart, CENTRE], {duration: 900, easing: 'cubic-bezier(.2, .8, .2, 1)'})
        },
    },
    beforeUnmount() {
        this.balayage?.cancel()
    },
}
</script>

<style scoped>
.heros { position: relative; min-height: min(100svh, 980px); display: grid; align-items: center; padding: 140px 0 var(--e-9); color: var(--blanc); overflow: hidden; isolation: isolate;
    background: radial-gradient(60% 70% at 15% 85%, rgba(0,179,108,.35), transparent 60%), radial-gradient(50% 60% at 85% 10%, rgba(220,88,41,.35), transparent 60%), var(--encre); }
.heros__grille { display: grid; grid-template-columns: 1.1fr .9fr; gap: var(--e-8); align-items: center; }
.v-application .heros h1 { font-size: var(--t-display); letter-spacing: -.04em; margin: var(--e-5) 0; }
.heros__chapeau { font-size: var(--t-lead); color: rgba(255,255,255,.78); max-width: 36rem; }
.heros__actions { margin-top: var(--e-7); }
.heros__media { position: relative; align-self: stretch; } /* même hauteur que le bloc de texte */
.heros__photo { position: absolute; inset: 0; /* hors calcul de hauteur : la photo suit le texte sans l'agrandir */ border-radius: var(--r-grand); overflow: hidden; box-shadow: var(--o-3); }
/* photo plein cadre ; au survol elle glisse seule dans le cadre pour montrer ce qui dépasse, et s'arrête là où elle est quand la souris sort */
.heros__photo img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 50% 50%; }
.heros__flottant { position: absolute; display: flex; align-items: center; gap: var(--e-3); padding: var(--e-3) var(--e-4); border-radius: var(--r-moyen); background: rgba(255,255,255,.95); color: var(--encre); box-shadow: var(--o-3); font-size: var(--t-petit); font-weight: 600; animation: flotte 6s ease-in-out infinite; }
.heros__flottant strong { display: block; font-size: 1.25rem; font-weight: 800; }
.heros__flottant--1 { left: -12%; bottom: 14%; }
.heros__flottant--2 { right: -6%; top: 10%; animation-delay: -3s; }
.heros__icone { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--vert-pale); color: var(--vert); flex-shrink: 0; }
.heros__icone--orange { background: var(--orange-pale); color: var(--orange-texte); }
@keyframes flotte { 50% { transform: translateY(-12px); } }
.defiler { position: absolute; left: 50%; bottom: var(--e-6); translate: -50% 0; display: grid; justify-items: center; gap: var(--e-2); font-size: .75rem; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.6); text-decoration: none; }
.defiler span { width: 26px; height: 42px; border: 2px solid rgba(255,255,255,.4); border-radius: 14px; position: relative; }
.defiler span::after { content: ""; position: absolute; left: 50%; top: 8px; width: 4px; height: 8px; margin-left: -2px; border-radius: 2px; background: var(--blanc); animation: molette 1.8s var(--courbe-sortie) infinite; }
@keyframes molette { 0% { opacity: 0; transform: translateY(-4px); } 30% { opacity: 1; } 100% { opacity: 0; transform: translateY(14px); } }
@media (max-width: 959px) {
    .heros__grille { grid-template-columns: 1fr; }
    .heros__media { max-width: 420px; }
    .heros__photo { position: relative; aspect-ratio: 4 / 5; } /* empilé : plus de bloc voisin, format portrait */
    .heros__flottant--1 { left: -4%; }
    .heros__flottant--2 { right: -4%; }
    .defiler { display: none; }
}
@media (prefers-reduced-motion: reduce) { .heros__flottant, .defiler span::after { animation: none; } }
</style>
