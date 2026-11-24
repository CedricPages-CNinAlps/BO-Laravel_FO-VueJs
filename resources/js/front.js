import Vue from 'vue'

Vue.config.devtools = 'production' !== import.meta.env.MIX_APP_ENV
Vue.config.productionTip = false

import VueRouter from 'vue-router'
import Vuex from 'vuex'
import vuetify from '../../src/plugins/vuetify'
import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'
import '@mdi/font/css/materialdesignicons.css'
import 'leaflet/dist/leaflet.css'
import VueMeta from 'vue-meta'
import axios from 'axios'
import Front from './Front.vue'
import {loadList} from './stores/lazyList'

window.Vue = Vue
window.axios = axios
window.axios.defaults.headers.common = {
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').getAttribute('content')
};

// export const EventBus = new Vue();

Vue.use(VueRouter)
Vue.use(Vuex)
Vue.use(Vuetify)
Vue.use(VueMeta)

// C6 : le HTML saisi dans le BO est nettoyé avant affichage (scripts, on*=, javascript: retirés).
// À utiliser à la place de v-html partout.
import DOMPurify from 'dompurify'
DOMPurify.addHook('afterSanitizeAttributes', node => {
    if (node.getAttribute('target') === '_blank') {
        node.setAttribute('rel', 'noopener noreferrer')
    }
})
const setSafeHtml = (el, binding) => {
    el.innerHTML = DOMPurify.sanitize(binding.value == null ? '' : String(binding.value), {ADD_ATTR: ['target']})
}
Vue.directive('safe-html', {bind: setSafeHtml, update: setSafeHtml})
Vue.prototype.$scrollToTop = () => window.scrollTo(0, 0)
// Vue.prototype.$jump = (h) => window.scrollTo(0, document.getElementById(h).offsetTop);
Vue.prototype.$jump = (h) => window.scrollTo(0, document.getElementById(h));
// Vue.component('file-upload-component', require('./components/FormulaireContact.vue').default);

// P4 : chaque page est un fichier JS à part (public/build/assets/), téléchargé à la première visite de la route.
// P1 : listes à charger avant d'afficher la page (les pages de détail les lisent dès leur création).
const products = ['content/productsList', 'content/brandsList']

const router = new VueRouter({
    mode: 'history',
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
        {path: '/nos-produits', component: () => import('./components/Catalogue.vue'), name: 'catalogue', props: true},
        {path: '/nos-produits/:urlProduct', component: () => import('./components/Produit.vue'), name: 'produit', props: true, meta: {lists: products}},
        {path: '/nos-marques', component: () => import('./components/NosMarques.vue'), name: 'nos-marques'},
        {path: '/nos-marques/:urlBrand', component: () => import('./components/Marque.vue'), name: 'marque', props: true, meta: {lists: products}},
        {path: '/nos-marques/:urlBrand/:urlProduct', component: () => import('./components/ProduitFromMarque.vue'), name: 'produitMarque', props: true, meta: {lists: products}},
        {path: '/nous-rejoindre', component: () => import('./components/Recrutement.vue'), name: 'recrutement', props: true},
        {path: '/shop'},
        {path: '*', redirect: '/'},
    ],
});
router.beforeEach((to, from, next) => {
    Promise.all((to.meta.lists || []).map(loadList)).finally(() => next())
})

import VueMatomo from 'vue-matomo'

Vue.use(VueMatomo, {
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

const app = new Vue({
    el: '#app',
    vuetify,
    router,
    mounted() {
        this.$matomo
    },
    render: h => h(Front),
});
