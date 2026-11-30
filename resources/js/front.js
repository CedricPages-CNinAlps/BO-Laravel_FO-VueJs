import {createApp} from 'vue'
import {createRouter, createWebHistory} from 'vue-router'
import {createVuetify} from 'vuetify'
import {aliases, mdi} from 'vuetify/iconsets/mdi-svg'
import 'vuetify/styles'
import '../css/vuetify-reset-v3.css' // F7 : remise à zéro de Vuetify 3
import '@fontsource-variable/plus-jakarta-sans/wght.css'
import 'leaflet/dist/leaflet.css'
import '../css/front.css'
import axios from 'axios'
import DOMPurify from 'dompurify'
import VueMatomo from 'vue-matomo'
import Front from './Front.vue'
import store from './stores/app.js'
import {loadList} from './stores/lazyList'
import animations, {defilerVers} from './design/animations'

window.axios = axios
window.axios.defaults.headers.common = {
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').getAttribute('content')
};

// P4 : chaque page est un fichier JS à part (public/build/assets/), téléchargé à la première visite de la route.
// P1 : listes à charger avant d'afficher la page (les pages de détail les lisent dès leur création).
const products = ['content/productsList', 'content/brandsList']
// Router 4 ne transmet plus les paramètres absents de l'URL : les liens les passent dans history.state (option state).
const fromState = (...keys) => () => Object.fromEntries(keys.map(key => [key, window.history.state?.[key] ?? null]))

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {path: '/', component: () => import('./components/HomePage.vue'), name: 'home'},
        {path: '/le-groupe', component: () => import('./components/Groupe.vue'), name: 'le-groupe'},
        {path: '/actualites', component: () => import('./components/Actualite.vue'), name: 'actualite'},
        {path: '/agences', component: () => import('./components/Agences.vue'), name: 'agences'},
        {path: '/contact-prenons-un-cafe', component: () => import('./components/FormulaireContact.vue'), name: 'contact', props: true},
        {path: '/ouverture-compte-professionnel', component: () => import('./components/FormulaireOuvertureComptePro.vue'), name: 'ouverture-compte', props: true},
        {path: '/conditions-generales-utilisation', component: () => import('./components/PageLegaleSite.vue'), name: 'cgu', props: {slug: 'conditions-generales-utilisation'}},
        {path: '/conditions-generales-ventes-professionnels', component: () => import('./components/PageLegaleSite.vue'), name: 'cgv-professionnels', props: {slug: 'conditions-generales-ventes-professionnels'}},
        {path: '/conditions-generales-ventes-consommateurs', component: () => import('./components/PageLegaleSite.vue'), name: 'cgv-consommateurs', props: {slug: 'conditions-generales-ventes-consommateurs'}},
        {path: '/actualites/:urlSEO', component: () => import('./components/Article.vue'), name: 'article', props: true, meta: {lists: ['content/articlesList']}},
        {path: '/nos-produits', component: () => import('./components/Catalogue.vue'), name: 'catalogue', props: fromState('brandParamSelectValue', 'categoryParamSelectValue')},
        {path: '/nos-produits/:urlProduct', component: () => import('./components/Produit.vue'), name: 'produit', props: true, meta: {lists: products}},
        {path: '/nos-marques', component: () => import('./components/NosMarques.vue'), name: 'nos-marques'},
        {path: '/nos-marques/:urlBrand', component: () => import('./components/Marque.vue'), name: 'marque', props: true, meta: {lists: products}},
        // Refonte-Design : une seule fiche produit (le lien retour mène à la marque quand on vient d'elle)
        {path: '/nos-marques/:urlBrand/:urlProduct', component: () => import('./components/Produit.vue'), name: 'produitMarque', props: true, meta: {lists: products}},
        {path: '/nous-rejoindre', component: () => import('./components/Recrutement.vue'), name: 'recrutement', props: true},
        {path: '/shop', component: {render: () => null}}, // lien vers la boutique externe : la route n'affiche rien, comme avant
        {path: '/:pathMatch(.*)*', redirect: '/'},
    ],
});
router.beforeEach((to, from, next) => {
    Promise.all((to.meta.lists || []).map(loadList)).finally(() => next())
})
// Chaque nouvelle page s'ouvre en haut (défilement fluide Lenis ou natif)
// Refonte-BO (B4) : titre et description des pages fixes, saisis dans le BO (window.seoSite, posé par home.blade.php).
// Articles, marques et produits posent les leurs dans leur composant.
router.afterEach(to => {
    const seo = (window.seoSite || {})[to.path.replace(/^\/|\/$/g, '')]
    if (!seo) return
    const prefixe = import.meta.env.MIX_APP_URL === 'https://www.preprod.groupe-mo.fr' ? 'Preprod Groupe MO - ' : 'Groupe MO - '
    document.title = prefixe + seo.titre
    for (const selecteur of ['meta[name="title"]', 'meta[property="og:title"]']) document.querySelector(selecteur)?.setAttribute('content', prefixe + seo.titre)
    for (const selecteur of ['meta[name="description"]', 'meta[property="og:description"]']) document.querySelector(selecteur)?.setAttribute('content', seo.description)
})
router.afterEach((to, from) => {
    if (to.path !== from.path) defilerVers(0, {immediat: true})
})

const app = createApp(Front)
app.config.devtools = 'production' !== import.meta.env.MIX_APP_ENV

// C6 : le HTML saisi dans le BO est nettoyé avant affichage (scripts, on*=, javascript: retirés).
// À utiliser à la place de v-html partout.
DOMPurify.addHook('afterSanitizeAttributes', node => {
    if (node.getAttribute('target') === '_blank') {
        node.setAttribute('rel', 'noopener noreferrer')
    }
})
const setSafeHtml = (el, binding) => {
    el.innerHTML = DOMPurify.sanitize(binding.value == null ? '' : String(binding.value), {ADD_ATTR: ['target']})
}
app.directive('safe-html', {mounted: setSafeHtml, updated: setSafeHtml})
// Refonte-BO (B2) : textes des pages saisis dans le BO (window.textesSite, posé par home.blade.php). {n} = nombre calculé.
app.config.globalProperties.$texte = (cle, n) => String((window.textesSite || {})[cle] ?? '').replace('{n}', n ?? '')
app.config.globalProperties.$scrollToTop = () => defilerVers(0, {immediat: true})
// Reproduit l'ancien comportement : un élément passé comme ordonnée revient à remonter en haut de page.
app.config.globalProperties.$jump = () => defilerVers(0, {immediat: true})
// Remplace this.$vuetify.goTo(0) de Vuetify 2.
app.config.globalProperties.$goTop = () => defilerVers(0)

// Refonte-Design : thème et réglages par défaut des composants Vuetify, alignés sur resources/css/tokens.css
// Vuetify exige des couleurs hexadécimales : lues dans les réglages du BO (<style id="reglages-design">), sinon celles de tokens.css.
const jeton = (nom, defaut) => getComputedStyle(document.documentElement).getPropertyValue(nom).trim() || defaut
const [action, encre, bouton] = [jeton('--vert', '#00875a'), jeton('--encre', '#15132e'), jeton('--bouton-fond', '#00875a')]
const champ = {variant: 'outlined', color: 'primary', density: 'comfortable', rounded: 'lg'}
const vuetify = createVuetify({
    theme: {
        defaultTheme: 'groupeMo',
        themes: {
            groupeMo: {
                dark: false,
                colors: {
                    primary: bouton, secondary: encre, background: '#ffffff', surface: '#ffffff',
                    error: '#c62828', success: action, warning: '#b9461c', info: encre,
                },
            },
        },
    },
    icons: {defaultSet: 'mdi', aliases, sets: {mdi}},
    // F7 : points de rupture de Vuetify 3, gardés (voir resources/css/vuetify-settings.scss)
    display: {thresholds: {md: 960, lg: 1280, xl: 1920, xxl: 2560}},
    defaults: {
        VTextField: champ, VTextarea: champ, VAutocomplete: champ, VSelect: champ,
        VCheckbox: {color: 'primary', density: 'comfortable'},
        VBtn: {color: 'primary', rounded: 'pill', variant: 'flat', class: 'text-none font-weight-bold'},
        VPagination: {color: 'primary', activeColor: 'primary', rounded: 'circle', density: 'comfortable'},
        VCard: {rounded: 'lg', elevation: 0},
        VAlert: {rounded: 'lg', variant: 'tonal'},
    },
})

app.use(router)
app.use(store)
app.use(vuetify)
app.use(animations)
app.use(VueMatomo, {
    // Configure your matomo server and site by providing
    host: import.meta.env.MIX_APP_URL,
    siteId: 3,
    router: router,
    enableLinkTracking: true,
    requireConsent: false,
    trackInitialView: true,
    disableCookies: false,
    requireCookieConsent: false,
    enableHeartBeatTimer: false,
    heartBeatTimerInterval: 15,
    debug: false,
    userId: undefined,
    domains: undefined,
    preInitActions: [],
    trackSiteSearch: false,
})
app.mount('#app')
