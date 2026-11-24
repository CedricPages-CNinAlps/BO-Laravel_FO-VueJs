import {createApp} from 'vue'
import {createRouter, createWebHistory} from 'vue-router'
import {createVuetify} from 'vuetify'
import 'vuetify/styles'
import '@mdi/font/css/materialdesignicons.css'
import 'leaflet/dist/leaflet.css'
import axios from 'axios'
import DOMPurify from 'dompurify'
import VueMatomo from 'vue-matomo'
import Front from './Front.vue'
import store from './stores/app.js'
import {loadList} from './stores/lazyList'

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
        {path: '/conditions-generales-utilisation', component: () => import('./components/ConditionsGeneralesUtilisation.vue'), name: 'cgu'},
        {path: '/conditions-generales-ventes-professionnels', component: () => import('./components/ConditionsGeneralesVentesProfessionnels.vue'), name: 'cgv-professionnels'},
        {path: '/conditions-generales-ventes-consommateurs', component: () => import('./components/ConditionsGeneralesVentesConsommateurs.vue'), name: 'cgv-consommateurs'},
        {path: '/actualites/:urlSEO', component: () => import('./components/Article.vue'), name: 'article', props: true, meta: {lists: ['content/articlesList']}},
        {path: '/nos-produits', component: () => import('./components/Catalogue.vue'), name: 'catalogue', props: fromState('brandParamSelectValue', 'categoryParamSelectValue')},
        {path: '/nos-produits/:urlProduct', component: () => import('./components/Produit.vue'), name: 'produit', props: true, meta: {lists: products}},
        {path: '/nos-marques', component: () => import('./components/NosMarques.vue'), name: 'nos-marques'},
        {path: '/nos-marques/:urlBrand', component: () => import('./components/Marque.vue'), name: 'marque', props: true, meta: {lists: products}},
        {path: '/nos-marques/:urlBrand/:urlProduct', component: () => import('./components/ProduitFromMarque.vue'), name: 'produitMarque', props: true, meta: {lists: products}},
        {path: '/nous-rejoindre', component: () => import('./components/Recrutement.vue'), name: 'recrutement', props: true},
        {path: '/shop', component: {render: () => null}}, // lien vers la boutique externe : la route n'affiche rien, comme avant
        {path: '/:pathMatch(.*)*', redirect: '/'},
    ],
});
router.beforeEach((to, from, next) => {
    Promise.all((to.meta.lists || []).map(loadList)).finally(() => next())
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
app.config.globalProperties.$scrollToTop = () => window.scrollTo(0, 0)
// Reproduit l'ancien comportement : un élément passé comme ordonnée revient à remonter en haut de page.
app.config.globalProperties.$jump = () => window.scrollTo(0, 0)
// Remplace this.$vuetify.goTo(0) de Vuetify 2.
app.config.globalProperties.$goTop = () => window.scrollTo({top: 0, behavior: 'smooth'})

app.use(router)
app.use(store)
app.use(createVuetify())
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
