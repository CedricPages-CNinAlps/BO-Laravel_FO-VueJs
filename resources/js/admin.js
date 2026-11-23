import Vue from 'vue'

Vue.config.devtools = 'production' !== process.env.MIX_APP_ENV
Vue.config.productionTip = false

import VueRouter from 'vue-router'
import Vuex from 'vuex'
import vuetify from '../../src/plugins/vuetify'
import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'
import '@mdi/font/css/materialdesignicons.css'
import 'leaflet/dist/leaflet.css'
import VueMeta from 'vue-meta'

window.Vue = require('vue').default
window.axios = require('axios');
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
document.oncontextmenu = document.body.oncontextmenu = function() {return false;}
Vue.prototype.$scrollToTop = () => window.scrollTo(0, 0)
// Vue.prototype.$jump = (h) => window.scrollTo(0, document.getElementById(h).offsetTop);
Vue.prototype.$jump = (h) => window.scrollTo(0, document.getElementById(h));
// Vue.component('file-upload-component', require('./components/FormulaireContact.vue').default);

const router = new VueRouter({
    mode: 'history',
    routes: [
        {path: '/', component: require('./components/HomePage.vue').default, name: 'home'},
        {path: '/le-groupe', component: require('./components/Groupe.vue').default, name: 'le-groupe'},
        {path: '/actualites', component: require('./components/Actualite.vue').default, name: 'actualite'},
        {path: '/agences', component: require('./components/Agences.vue').default, name: 'agences'},
        {path: '/contact-prenons-un-cafe', component: require('./components/FormulaireContact.vue').default, name: 'contact', props: true},
        {path: '/ouverture-compte-professionnel', component: require('./components/FormulaireOuvertureComptePro.vue').default, name: 'ouverture-compte', props: true},
        {path: '/conditions-generales-utilisation', component: require('./components/ConditionsGeneralesUtilisation.vue').default, name: 'cgu'},
        {path: '/conditions-generales-ventes-professionnels', component: require('./components/ConditionsGeneralesVentesProfessionnels.vue').default, name: 'cgv-professionnels'},
        {path: '/conditions-generales-ventes-consommateurs', component: require('./components/ConditionsGeneralesVentesConsommateurs.vue').default, name: 'cgv-consommateurs'},
        {path: '/actualites/:urlSEO', component: require('./components/Article.vue').default, name: 'article', props: true},
        {path: '/nos-produits', component: require('./components/Catalogue.vue').default, name: 'catalogue', props: true},
        {path: '/nos-produits/:urlProduct', component: require('./components/Produit.vue').default, name: 'produit', props: true},
        {path: '/nos-marques', component: require('./components/NosMarques.vue').default, name: 'nos-marques'},
        {path: '/nos-marques/:urlBrand', component: require('./components/Marque.vue').default, name: 'marque', props: true},
        {path: '/nos-marques/:urlBrand/:urlProduct', component: require('./components/ProduitFromMarque.vue').default, name: 'produitMarque', props: true},
        {path: '/nous-rejoindre', component: require('./components/Recrutement.vue').default, name: 'recrutement', props: true},
        {path: '/shop'},
        {path: '*', redirect: '/'},
    ],
});

import VueMatomo from 'vue-matomo'

require("vue-matomo")
Vue.use(VueMatomo, {
    // Configure your matomo server and site by providing
    host: process.env.MIX_APP_URL,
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
    render: h => h(require('./Admin.vue').default),
});
