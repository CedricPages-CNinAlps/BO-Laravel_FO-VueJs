<template>
    <v-app>
        <a class="lien-evitement" href="#contenu">Aller au contenu</a>
        <div class="progression" aria-hidden="true"></div>
        <menu-header></menu-header>
        <main id="contenu" tabindex="-1">
            <router-view v-slot="{ Component, route }">
                <transition name="page" mode="out-in">
                    <component :is="Component" :key="route.path"/>
                </transition>
            </router-view>
        </main>
        <footer-new></footer-new>
        <button class="haut" :class="{visible: haut}" type="button" aria-label="Revenir en haut de la page" @click="$goTop()">
            <svg class="anneau" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="23"/></svg>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
        </button>
    </v-app>
</template>

<script>
import MenuHeader from "./components/subcomponents/Header";
import FooterNew from "./components/subcomponents/FooterNew";
import {demarrerDefilement} from "./design/animations";

export default {
    components: {MenuHeader, FooterNew},
    data: () => ({
        haut: false,
    }),
    // P1 : plus de chargement global au démarrage, chaque liste est chargée à sa première lecture (stores/lazyList.js).
    mounted() {
        demarrerDefilement()
        let attente = false
        this.auDefilement = () => {
            if (attente) return
            attente = true
            requestAnimationFrame(() => {
                const max = document.documentElement.scrollHeight - innerHeight
                // --progression : barre de lecture en haut de page et anneau du bouton « haut »
                document.documentElement.style.setProperty('--progression', max > 0 ? (scrollY / max).toFixed(4) : 0)
                this.haut = scrollY > innerHeight * .8
                attente = false
            })
        }
        addEventListener('scroll', this.auDefilement, {passive: true})
    },
    beforeUnmount() {
        removeEventListener('scroll', this.auDefilement)
    },
}
</script>

<style>
.haut { position: fixed; right: var(--e-5); bottom: var(--e-5); z-index: 1005; width: 52px; height: 52px; border: 0; border-radius: 50%; background: var(--encre); color: var(--blanc); cursor: pointer; display: grid; place-items: center; box-shadow: var(--o-2); opacity: 0; transform: translateY(20px) scale(.8); pointer-events: none; transition: opacity var(--d-moyen), transform var(--d-moyen) var(--courbe-sortie); }
.haut.visible { opacity: 1; transform: none; pointer-events: auto; }
.haut > * { grid-area: 1 / 1; }
.haut .anneau { width: 52px; height: 52px; transform: rotate(-90deg); }
.haut .anneau circle { fill: none; stroke: var(--vert-vif); stroke-width: 3; stroke-dasharray: 145; stroke-dashoffset: calc(145 - 145 * var(--progression, 0)); }
#contenu:focus { outline: none; box-shadow: none; }
</style>
