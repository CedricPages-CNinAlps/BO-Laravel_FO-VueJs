import Vue from 'vue'

Vue.config.devtools = 'production' !== process.env.MIX_APP_ENV
Vue.config.productionTip = false

// // import axios from 'axios'
// window.axios = require('axios')
// window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
// /**
//  * Next we will register the request interceptor and response interceptor.
//  */
// // Set a getter/setter and listerner to the window.
// window.ajaxRunning = {
//     nbrInternal: 0,
//     nbrListener: function (val) {},
//     set nbr(val) {
//         if (val < 0) {
//             val = 0
//         }
//         this.nbrInternal = val
//         this.nbrListener(val)
//     },
//     get nbr() {
//         return this.nbrInternal
//     },
//     registerListener: function (listener) {
//         this.nbrListener = listener
//     },
// }
//
// // Add a request interceptor
// axios.interceptors.request.use(
//     function (config) {
//         window.ajaxRunning.nbr++
//
//         return config
//     },
//     function (error) {
//         return Promise.reject(error)
//     }
// )
//
// // Add a response interceptor
// axios.interceptors.response.use(
//     function (response) {
//         window.ajaxRunning.nbr--
//
//         return response
//     },
//     function (error) {
//         window.ajaxRunning.nbr--
//
//         return Promise.reject(error)
//     }
// )

import VueRouter from 'vue-router'
import Vuex from 'vuex'
import vuetify from '../../src/plugins/vuetify'
import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'
import '@mdi/font/css/materialdesignicons.css'
import 'leaflet/dist/leaflet.css'

window.Vue = require('vue').default
Vue.use(VueRouter)
Vue.use(Vuex)
Vue.use(Vuetify)
Vue.prototype.$scrollToTop = () => window.scrollTo(0, 0)

const router = new VueRouter({
    mode: 'history',
    routes: [
        {path: '/', component: require('./components/Home.vue').default, name: 'home'},
        {path: '/le-groupe', component: require('./components/Groupe.vue').default, name: 'le-groupe'},
        {path: '/actualite', component: require('./components/Actualite.vue').default, name: 'actualite'},
        {path: '/agences', component: require('./components/Agences.vue').default, name: 'agences'},
        {path: '/contact-prenons-un-cafe', component: require('./components/FormulaireContact.vue').default, name: 'contact'},
        {path: '/conditions-generales-utilisation', component: require('./components/ConditionsGeneralesUtilisation.vue').default, name: 'cgu'},
        {path: '/catalogue', component: require('./components/Catalogue.vue').default, name: 'catalogue'},
        {path: '/actualite/:urlSEO', component: require('./components/Article.vue').default, name: 'article', props: true},
        {path: '/catalogue/produit/:urlProduct', component: require('./components/Produit.vue').default, name: 'produit', props: true},
        {path: '*', redirect: '/'},
    ],
})

// const store = new Vuex.Store({
//     state: {
        // ongletsList: [],
        // jumbotronsList: [],
        // agencesList: [],
        // activitiesList: [],
        // teamsList: [],
        // employeesList: [],
        // chantiersList: [],
        // articlesList: [],
        // footerItemsList: [],
        // footerLogosList: [],
        // footerNetworksList: [],
        // contentsList: [],
        // productsList: [],
        // servicesContactsList: []
    // },
    // mutations: {
        // SET_ONGLETS_LIST(state, ongletsList) {
        //     this.state.ongletsList = ongletsList
        // },
        // SET_JUMBOTRONS_LIST(state, jumbotronsList) {
        //     this.state.jumbotronsList = jumbotronsList
        // },
        // SET_AGENCES_LIST(state, agencesList) {
        //     this.state.agencesList = agencesList
        // },
        // SET_ACTIVITIES_LIST(state, activitiesList) {
        //     this.state.activitiesList = activitiesList
        // },
        // SET_TEAMS_LIST(state, teamsList) {
        //     this.state.teamsList = teamsList
        // },
        // SET_EMPLOYEES_LIST(state, employeesList) {
        //     this.state.employeesList = employeesList
        // },
        // SET_CHANTIERS_LIST(state, chantiersList) {
        //     this.state.chantiersList = chantiersList
        // },
        // SET_ARTICLES_LIST(state, articlesList) {
        //     this.state.articlesList = articlesList
        // },
        // SET_FOOTER_ITEMS_LIST(state, footerItemsList) {
        //     this.state.footerItemsList = footerItemsList
        // },
        // SET_FOOTER_LOGOS_LIST(state, footerLogosList) {
        //     this.state.footerLogosList = footerLogosList
        // },
        // SET_FOOTER_NETWORKS_LIST(state, footerNetworksList) {
        //     this.state.footerNetworksList = footerNetworksList
        // },
        // SET_CONTENTS_LIST(state, contentsList) {
        //     this.state.contentsList = contentsList
        // },
        // SET_PRODUCTS_LIST(state, productsList) {
        //     this.state.productsList = productsList
        // },
        // SET_SERVICES_CONTACTS_LIST(state, servicesContactsList) {
        //     this.state.servicesContactsList = servicesContactsList
        // },
    // },
    // actions: {
    //     loadOngletsList({ commit }) {
    //         axios.get(process.env.MIX_APP_URL + '/ongletsList').then(ongletsListResponse => {
    //             let ongletsList = ongletsListResponse.data
    //             commit('SET_ONGLETS_LIST', ongletsList)
    //         })
    //     },
    //     loadJumbotronsList({ commit }) {
    //         axios.get(process.env.MIX_APP_URL + '/jumbotronsList').then(jumbotronsListResponse => {
    //             let jumbotronsList = jumbotronsListResponse.data
    //             commit('SET_JUMBOTRONS_LIST', jumbotronsList)
    //         })
    //     },
        // loadAgencesList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/agencesList').then(agencesListResponse => {
        //         let agencesList = agencesListResponse.data
        //         commit('SET_AGENCES_LIST', agencesList)
        //     })
        // },
        // loadActivitiesList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/activitiesList').then(activitiesListResponse => {
        //         let activitiesList = activitiesListResponse.data
        //         commit('SET_ACTIVITIES_LIST', activitiesList)
        //     })
        // },
        // loadTeamsList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/teamsList').then(teamsListResponse => {
        //         let teamsList = teamsListResponse.data
        //         commit('SET_TEAMS_LIST', teamsList)
        //     })
        // },
        // loadEmployeesList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/employeesList').then(employeesListResponse => {
        //         let employeesList = employeesListResponse.data
        //         commit('SET_EMPLOYEES_LIST', employeesList)
        //     })
        // },
        // loadChantiersList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/chantiersList').then(chantiersListResponse => {
        //         let chantiersList = chantiersListResponse.data
        //         commit('SET_CHANTIERS_LIST', chantiersList)
        //     })
        // },
        // loadArticlesList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/articlesList').then(articlesListResponse => {
        //         let articlesList = articlesListResponse.data
        //         commit('SET_ARTICLES_LIST', articlesList)
        //     })
        // },
        // loadFooterItemsList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/footerItemsList').then(footerItemsListResponse => {
        //         let footerItemsList = footerItemsListResponse.data
        //         commit('SET_FOOTER_ITEMS_LIST', footerItemsList)
        //     })
        // },
        // loadFooterLogosList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/footerLogosList').then(footerLogosListResponse => {
        //         let footerLogosList = footerLogosListResponse.data
        //         commit('SET_FOOTER_LOGOS_LIST', footerLogosList)
        //     })
        // },
        // loadFooterNetworksList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/footerNetworksList').then(footerNetworksListResponse => {
        //         let footerNetworksList = footerNetworksListResponse.data
        //         commit('SET_FOOTER_NETWORKS_LIST', footerNetworksList)
        //     })
        // },
        // loadContentsList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/contentsList').then(contentsListResponse => {
        //         let contentsList = contentsListResponse.data
        //         commit('SET_CONTENTS_LIST', contentsList)
        //     })
        // },
        // loadProductsList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/productsList').then(productsListResponse => {
        //         let productsList = productsListResponse.data
        //         commit('SET_PRODUCTS_LIST', productsList)
        //     })
        // },
        // loadServicesContactsList({ commit }) {
        //     axios.get(process.env.MIX_APP_URL + '/servicesContactsList').then(servicesContactsListResponse => {
        //         let servicesContactsList = servicesContactsListResponse.data
        //         commit('SET_SERVICES_CONTACTS_LIST', servicesContactsList)
        //     })
        // },
//     },
// })

import VueMatomo from 'vue-matomo'

require("vue-matomo")
Vue.use(VueMatomo, {
    // Configure your matomo server and site by providing
    host: process.env.MIX_APP_URL,
    siteId: 1,
    trackerFileName: 'matomo',
    trackerUrl: '//matomo.groupe-mo.fr/matomo.php',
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
    // store,
    mounted() {
        this.$matomo
    },
    // created(){
    //     this.$store.dispatch('loadJumbotronsList')
    //     this.$store.dispatch('loadContentsList')
    //     this.$store.dispatch('loadArticlesList')
    //     this.$store.dispatch('loadProductsList')
    //     this.$store.dispatch('loadAgencesList')
    //     this.$store.dispatch('loadActivitiesList')
    //     this.$store.dispatch('loadTeamsList')
    //     this.$store.dispatch('loadEmployeesList')
    //     this.$store.dispatch('loadChantiersList')
    //     this.$store.dispatch('loadServicesContactsList')
    //     this.$store.dispatch('loadOngletsList')
    //     this.$store.dispatch('loadFooterItemsList')
    //     this.$store.dispatch('loadFooterLogosList')
    //     this.$store.dispatch('loadFooterNetworksList')
    // },
    render: h => h(require('./Admin.vue').default),
});
