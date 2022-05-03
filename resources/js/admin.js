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
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
};

// export const EventBus = new Vue();

Vue.use(VueRouter)
Vue.use(Vuex)
Vue.use(Vuetify)
Vue.use(VueMeta)
Vue.prototype.$scrollToTop = () => window.scrollTo(0, 0)

const router = new VueRouter({
    mode: 'history',
    routes: [
        {path: '/', component: require('./components/HomePage.vue').default, name: 'home'},
        {path: '/le-groupe', component: require('./components/Groupe.vue').default, name: 'le-groupe'},
        {path: '/actualites', component: require('./components/Actualite.vue').default, name: 'actualite'},
        {path: '/agences', component: require('./components/Agences.vue').default, name: 'agences'},
        {
            path: '/contact-prenons-un-cafe',
            component: require('./components/FormulaireContact.vue').default,
            name: 'contact',
            props: true
        },
        {
            path: '/conditions-generales-utilisation',
            component: require('./components/ConditionsGeneralesUtilisation.vue').default,
            name: 'cgu'
        },
        {
            path: '/actualites/:urlSEO',
            component: require('./components/Article.vue').default,
            name: 'article',
            props: true
        },
        {
            path: '/nos-produits',
            component: require('./components/Catalogue.vue').default,
            name: 'catalogue',
            props: true
        },
        {
            path: '/nos-produits/produit/:urlProduct',
            component: require('./components/Produit.vue').default,
            name: 'produit',
            props: true
        },
        {path: '/nos-marques', component: require('./components/NosMarques.vue').default, name: 'nos-marques'},
        {
            path: '/nos-marques/:urlBrand',
            component: require('./components/Marque.vue').default,
            name: 'marque',
            props: true
        },
        {
            path: '/nos-marques/:urlBrand/:urlProduct',
            component: require('./components/ProduitFromMarque.vue').default,
            name: 'produitMarque',
            props: true
        },
        {path: '*', redirect: '/'},
    ],
})

import VueMatomo from 'vue-matomo'

require("vue-matomo")
Vue.use(VueMatomo, {
    // Configure your matomo server and site by providing
    host: process.env.MIX_APP_URL,
    // siteId: 1,

    // trackerFileName: 'matomo',
    // trackerUrl: '//matomo.groupe-mo.fr/matomo.php',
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

require = require('esm')(module);
module.exports = {
    pluginOptions: {
        sitemap: {
            baseURL: process.env.MIX_APP_URL,
            router,
        }
    }
}

const app = new Vue({
    el: '#app',
    vuetify,
    router,
    mounted() {
        this.$matomo
    },
    render: h => h(require('./Admin.vue').default),
});
