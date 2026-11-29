<template>
    <header class="entete" :class="{'est-defile': defile, 'est-cache': cache && !ouvert, 'menu-ouvert': ouvert}"
            itemscope itemtype="https://schema.org/Organization">
        <span itemprop="name" hidden>Groupe MO</span>
        <p v-if="preprod === 'https://www.preprod.groupe-mo.fr'" class="bandeau-preprod">
            PRÉPRODUCTION — <a href="/bo-groupe-mo" target="_blank">Back-office préprod</a>
        </p>
        <div class="conteneur entete__barre">
            <router-link to="/" class="entete__logo" aria-label="Groupe MO, accueil" itemprop="brand" itemscope
                         itemtype="https://schema.org/Brand" @click="fermer">
                <span class="entete__pastille"><img itemprop="logo" src="/assets/logos/Groupe_MO-fond-sombre.svg" alt="" width="74" height="52"></span>
                <span itemprop="name">Groupe MO</span>
            </router-link>

            <nav class="entete__nav" aria-label="Navigation principale">
                <router-link v-for="tab in liens" :key="tab.id" :to="tab.route">{{ tab.onglet }}</router-link>
            </nav>

            <div class="entete__actions">
                <a v-if="boutique" class="bouton bouton--fantome bouton--petit" :href="witchShop" target="_blank"
                   rel="noopener">{{ boutique.onglet }} <span aria-hidden="true">↗</span></a>
                <router-link v-if="cafe" class="bouton bouton--petit" :to="cafe.route" v-aimant>{{ cafe.onglet }}</router-link>
            </div>

            <button ref="burger" class="burger" type="button" :aria-expanded="String(ouvert)" aria-controls="menu-mobile"
                    :aria-label="ouvert ? 'Fermer le menu' : 'Ouvrir le menu'" @click="basculer"><span></span></button>
        </div>
    </header>

    <!-- hors de l'en-tête : son flou d'arrière-plan et sa translation confineraient un enfant en position fixe -->
    <div ref="menu" class="menu-mobile" :class="{ouvert}" id="menu-mobile" :inert="!ouvert || undefined" data-lenis-prevent>
            <nav aria-label="Navigation mobile">
                <router-link v-for="(tab, i) in liens" :key="tab.id" :to="tab.route" :style="{'--i': i}" @click="fermer">
                    {{ tab.onglet }}
                </router-link>
                <a v-if="boutique" :href="witchShop" target="_blank" rel="noopener" :style="{'--i': liens.length}">
                    {{ boutique.onglet }} ↗
                </a>
            </nav>
        <router-link v-if="cafe" class="bouton" :to="cafe.route" @click="fermer">{{ cafe.onglet }}</router-link>
    </div>
</template>

<script>
import store from "../../stores/app";

const SHOP = '/shop'
const CAFE = '/contact-prenons-un-cafe'

export default {
    name: 'Header',
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
        shop: "https://shop.groupe-mo.fr",
        preshop: "https://preprod-shop.groupe-mo.fr",
        ouvert: false,
        defile: false,
        cache: false,
    }),
    computed: {
        ongletsList() {
            return store.getters['general/ongletsList']
        },
        activateOngletsList() {
            return this.ongletsList.filter(onglet => onglet.visibility === 'on')
        },
        // Onglets saisis dans le BO : la boutique et le contact deviennent des boutons, les autres des liens
        liens() {
            return this.activateOngletsList.filter(tab => tab.route !== SHOP && tab.route !== CAFE)
        },
        boutique() {
            return this.activateOngletsList.find(tab => tab.route === SHOP)
        },
        cafe() {
            return this.activateOngletsList.find(tab => tab.route === CAFE)
        },
        witchShop() {
            return this.preprod === 'https://www.preprod.groupe-mo.fr' ? this.preshop : this.shop
        },
    },
    watch: {
        ouvert(valeur) {
            document.documentElement.classList.toggle('lenis-stopped', valeur) // bloque le défilement derrière le menu
            document.body.style.overflow = valeur ? 'hidden' : ''
            if (valeur) this.$nextTick(() => this.$refs.menu.querySelector('a')?.focus({preventScroll: true}))
        },
        $route() {
            this.ouvert = false
        },
    },
    methods: {
        basculer() {
            this.ouvert = !this.ouvert
        },
        fermer() {
            this.ouvert = false
        },
    },
    mounted() {
        let dernierY = scrollY, attente = false
        this.auDefilement = () => {
            if (attente) return
            attente = true
            requestAnimationFrame(() => {
                const y = scrollY
                this.defile = y > 40
                // se cache en descendant, revient dès qu'on remonte
                if (y > 400 && y > dernierY + 4) this.cache = true
                else if (y < dernierY - 4 || y <= 400) this.cache = false
                dernierY = y
                attente = false
            })
        }
        this.echap = e => {
            if (e.key === 'Escape' && this.ouvert) {
                this.ouvert = false
                this.$refs.burger.focus()
            }
        }
        addEventListener('scroll', this.auDefilement, {passive: true})
        addEventListener('keydown', this.echap)
    },
    beforeUnmount() {
        removeEventListener('scroll', this.auDefilement)
        removeEventListener('keydown', this.echap)
    },
}
</script>

<style scoped>
.entete { position: fixed; inset: 0 0 auto; z-index: 1000; color: var(--blanc); transition: background-color var(--d-moyen), box-shadow var(--d-moyen), transform var(--d-moyen) var(--courbe-sortie); }
.entete__barre { display: flex; align-items: center; gap: var(--e-5); height: 88px; transition: height var(--d-moyen) var(--courbe-sortie); }
.entete__logo { display: flex; align-items: center; gap: var(--e-3); text-decoration: none; font-weight: 800; letter-spacing: -.02em; font-size: 1.15rem; flex-shrink: 0; position: relative; z-index: 2; }
.entete__pastille { display: grid; place-items: center; } /* logo posé sur le fond sombre, version claire du fichier */
.entete__pastille img { height: 52px; width: auto; transition: height var(--d-moyen) var(--courbe-sortie); }
.entete__nav { display: flex; gap: var(--e-1); margin-left: auto; }
.entete__nav a { position: relative; padding: var(--e-2) var(--e-3); border-radius: var(--r-pilule); text-decoration: none; font-weight: 600; font-size: .9375rem; color: rgba(255,255,255,.85); transition: color var(--d-rapide), background-color var(--d-rapide); white-space: nowrap; }
.entete__nav a:hover { color: var(--blanc); background: rgba(255,255,255,.1); }
.entete__nav a.router-link-exact-active::after { content: ""; position: absolute; left: var(--e-3); right: var(--e-3); bottom: 2px; height: 2px; border-radius: 2px; background: var(--degrade); }
.entete__actions { display: flex; align-items: center; gap: var(--e-3); }
.est-defile { background: rgba(var(--encre-rgb),.82); backdrop-filter: saturate(160%) blur(14px); box-shadow: 0 1px 0 rgba(255,255,255,.06); }
.est-defile .entete__barre { height: 68px; }
.est-defile .entete__pastille img { height: 40px; }
.est-cache { transform: translateY(-100%); }
.bandeau-preprod { margin: 0; padding: var(--e-2); text-align: center; background: var(--erreur); font-weight: 700; font-size: var(--t-petit); }

.burger { display: none; width: 48px; height: 48px; border: 0; border-radius: 50%; background: rgba(255,255,255,.1); color: var(--blanc); cursor: pointer; place-items: center; position: relative; z-index: 2; }
.burger span, .burger span::before, .burger span::after { display: block; width: 20px; height: 2px; border-radius: 2px; background: currentColor; position: relative; transition: transform var(--d-moyen) var(--courbe-sortie), background-color var(--d-rapide); }
.burger span::before, .burger span::after { content: ""; position: absolute; left: 0; }
.burger span::before { top: -6px; }
.burger span::after { top: 6px; }
.menu-ouvert .burger span { background: transparent; }
.menu-ouvert .burger span::before { transform: translateY(6px) rotate(45deg); }
.menu-ouvert .burger span::after { transform: translateY(-6px) rotate(-45deg); }

.menu-mobile { position: fixed; inset: 0; z-index: 999; background: var(--encre); color: var(--blanc); padding: 110px var(--gouttiere) var(--e-7); display: flex; flex-direction: column; gap: var(--e-6); overflow-y: auto; clip-path: circle(0% at calc(100% - 44px) 44px); visibility: hidden; transition: clip-path var(--d-lent) var(--courbe-sortie), visibility 0s var(--d-lent); }
.menu-mobile.ouvert { clip-path: circle(150% at calc(100% - 44px) 44px); visibility: visible; transition: clip-path var(--d-lent) var(--courbe-sortie); }
.menu-mobile nav { display: grid; gap: var(--e-1); }
.menu-mobile nav a { font-size: clamp(1.75rem, 7vw, 2.5rem); font-weight: 800; text-decoration: none; letter-spacing: -.03em; opacity: 0; transform: translateY(24px); transition: opacity var(--d-moyen), transform var(--d-lent) var(--courbe-sortie); }
.menu-mobile.ouvert nav a { opacity: 1; transform: none; transition-delay: calc(150ms + var(--i) * 60ms); }
.menu-mobile nav a:hover, .menu-mobile nav a.router-link-exact-active { color: var(--vert-vif); }
.menu-mobile .bouton { align-self: flex-start; }

@media (max-width: 1279px) {
    .entete__nav, .entete__actions .bouton--fantome { display: none; }
    .burger { display: grid; margin-left: auto; }
}
@media (max-width: 599px) {
    .entete__actions { display: none; }
    .entete__logo > span:last-child { display: none; }
}
</style>
