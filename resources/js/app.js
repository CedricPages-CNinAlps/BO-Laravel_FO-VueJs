// require('./bootstrap')
// require('alpinejs')

// import Vue from 'vue'
//
// Vue.config.devtools = 'production' !== process.env.MIX_APP_ENV
//
// import VueRouter from 'vue-router'
// import vuetify from '../../src/plugins/vuetify'
// import Vuetify from 'vuetify'
// import 'vuetify/dist/vuetify.min.css'
// import '@mdi/font/css/materialdesignicons.css'
//
// import 'leaflet/dist/leaflet.css'
//
// window.Vue = require('vue').default
// Vue.use(VueRouter)
// Vue.use(Vuetify)
// Vue.config.productionTip = false
// Vue.prototype.$scrollToTop = () => window.scrollTo(0, 0)
//
// Vue.component('menu-header', require('./components/subcomponents/Header').default)
// Vue.component('menu-footer', require('./components/subcomponents/Footer').default)
// Vue.component('menu-bis', require('./components/subcomponents/FooterNew').default)
//
// // import Home from './components/Home'
// // import Groupe from './components/Groupe'
// // import Actualite from './components/Actualite'
// // import Agences from './components/Agences'
// // import Contact from "./components/Contact";
// // import FormulaireContact from './components/FormulaireContact'
// // import Article from './components/Article'
// // import Produit from './components/Produit'
// // import Catalogue from './components/Catalogue'
//
// import axios from 'axios'
// import Vuex, { mapState } from 'vuex'
//
// const routes = [
//     {
//         path: '/',
//         component: require('./components/Home.vue').default,
//         name: 'home',
//     },
//     { path: '/le-groupe', component: require('./components/Groupe.vue').default, name: 'le-groupe' },
//     { path: '/actualite', component: require('./components/Actualite.vue').default, name: 'actualite' },
//     { path: '/agences', component: require('./components/Agences.vue').default, name: 'agences' },
//     { path: '/contact-prenons-un-cafe', component: require('./components/FormulaireContact.vue').default, name: 'contact' },
//     { path: '/catalogue', component: require('./components/Catalogue.vue').default, name: 'catalogue' },
//     { path: '/actualite/:urlSEO', component: require('./components/Article.vue').default, name: 'article', props: true },
//     { path: '/catalogue/produit/:urlProduct', component: require('./components/Produit.vue').default, name: 'produit', props: true },
//
//     // <router-link :to="{ name: 'dashboard' }" exact>Tableau de bord</router-link>
// ]
//
// const router = new VueRouter({ routes })
//
// const store = new Vuex.Store({
//     state: {
//         ongletsList: [],
//         jumbotronsList: [],
//         agencesList: [],
//         activitiesList: [],
//         teamsList: [],
//         employeesList: [],
//         chantiersList: [],
//         articlesList: [],
//         footerItemsList: [],
//         footerLogosList: [],
//         footerNetworksList: [],
//         contentsList: [],
//         productsList: [],
//     },
//     mutations: {
//         SET_ONGLETS_LIST(state, ongletsList) {
//             this.state.ongletsList = ongletsList
//         },
//         SET_JUMBOTRONS_LIST(state, jumbotronsList) {
//             this.state.jumbotronsList = jumbotronsList
//         },
//         SET_AGENCES_LIST(state, agencesList) {
//             this.state.agencesList = agencesList
//         },
//         SET_ACTIVITIES_LIST(state, activitiesList) {
//             this.state.activitiesList = activitiesList
//         },
//         SET_TEAMS_LIST(state, teamsList) {
//             this.state.teamsList = teamsList
//         },
//         SET_EMPLOYEES_LIST(state, employeesList) {
//             this.state.employeesList = employeesList
//         },
//         SET_CHANTIERS_LIST(state, chantiersList) {
//             this.state.chantiersList = chantiersList
//         },
//         SET_ARTICLES_LIST(state, articlesList) {
//             this.state.articlesList = articlesList
//         },
//         SET_FOOTER_ITEMS_LIST(state, footerItemsList) {
//             this.state.footerItemsList = footerItemsList
//         },
//         SET_FOOTER_LOGOS_LIST(state, footerLogosList) {
//             this.state.footerLogosList = footerLogosList
//         },
//         SET_FOOTER_NETWORKS_LIST(state, footerNetworksList) {
//             this.state.footerNetworksList = footerNetworksList
//         },
//         SET_CONTENTS_LIST(state, contentsList) {
//             this.state.contentsList = contentsList
//         },
//         SET_PRODUCTS_LIST(state, productsList) {
//             this.state.productsList = productsList
//         },
//     },
//     actions: {
//         loadOngletsList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/ongletsList').then(ongletsListResponse => {
//                 let ongletsList = ongletsListResponse.data
//                 commit('SET_ONGLETS_LIST', ongletsList)
//             })
//         },
//         loadJumbotronsList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/jumbotronsList').then(jumbotronsListResponse => {
//                 let jumbotronsList = jumbotronsListResponse.data
//                 commit('SET_JUMBOTRONS_LIST', jumbotronsList)
//             })
//         },
//         loadAgencesList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/agencesList').then(agencesListResponse => {
//                 let agencesList = agencesListResponse.data
//                 commit('SET_AGENCES_LIST', agencesList)
//             })
//         },
//         loadActivitiesList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/activitiesList').then(activitiesListResponse => {
//                 let activitiesList = activitiesListResponse.data
//                 commit('SET_ACTIVITIES_LIST', activitiesList)
//             })
//         },
//         loadTeamsList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/teamsList').then(teamsListResponse => {
//                 let teamsList = teamsListResponse.data
//                 commit('SET_TEAMS_LIST', teamsList)
//             })
//         },
//         loadEmployeesList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/employeesList').then(employeesListResponse => {
//                 let employeesList = employeesListResponse.data
//                 commit('SET_EMPLOYEES_LIST', employeesList)
//             })
//         },
//         loadChantiersList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/chantiersList').then(chantiersListResponse => {
//                 let chantiersList = chantiersListResponse.data
//                 commit('SET_CHANTIERS_LIST', chantiersList)
//             })
//         },
//         loadArticlesList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/articlesList').then(articlesListResponse => {
//                 let articlesList = articlesListResponse.data
//                 commit('SET_ARTICLES_LIST', articlesList)
//             })
//         },
//         loadFooterItemsList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/footerItemsList').then(footerItemsListResponse => {
//                 let footerItemsList = footerItemsListResponse.data
//                 commit('SET_FOOTER_ITEMS_LIST', footerItemsList)
//             })
//         },
//         loadFooterLogosList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/footerLogosList').then(footerLogosListResponse => {
//                 let footerLogosList = footerLogosListResponse.data
//                 commit('SET_FOOTER_LOGOS_LIST', footerLogosList)
//             })
//         },
//         loadFooterNetworksList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/footerNetworksList').then(footerNetworksListResponse => {
//                 let footerNetworksList = footerNetworksListResponse.data
//                 commit('SET_FOOTER_NETWORKS_LIST', footerNetworksList)
//             })
//         },
//         loadContentsList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/contentsList').then(contentsListResponse => {
//                 let contentsList = contentsListResponse.data
//                 commit('SET_CONTENTS_LIST', contentsList)
//             })
//         },
//         loadProductsList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/productsList').then(productsListResponse => {
//                 let productsList = productsListResponse.data
//                 commit('SET_PRODUCTS_LIST', productsList)
//             })
//         },
//     },
// })
//
// // import VueMatomo from 'vue-matomo'
// // Vue.use(VueMatomo, {
// //     // Configure your matomo server and site by providing
// //     host: process.env.MIX_APP_URL,
// //     siteId: 1,
// //     trackerFileName: 'matomo',
// //     trackerUrl: 'matomo.groupe-mo.fr/matomo.php',
// //     router: router,
// //     enableLinkTracking: true,
// //     requireConsent: false,
// //     trackInitialView: true,
// //     disableCookies: false,
// //     requireCookieConsent: false,
// //     enableHeartBeatTimer: false,
// //     heartBeatTimerInterval: 15,
// //     debug: false,
// //     userId: undefined,
// //     // cookieDomain: undefined,
// //     domains: undefined,
// //     preInitActions: [],
// //     trackSiteSearch: false,
// // })
//
// // if ((undefined !== window.front || 'undefined' !== window.front) && 'true' === window.front) {
//     const app = new Vue({
//         el: '#app',
//         store,
//         router: router,
//         vuetify,
//         created() {
//             this.$store.dispatch('loadJumbotronsList')
//             this.$store.dispatch('loadContentsList')
//             this.$store.dispatch('loadArticlesList')
//             this.$store.dispatch('loadProductsList')
//             this.$store.dispatch('loadAgencesList')
//             this.$store.dispatch('loadActivitiesList')
//             this.$store.dispatch('loadTeamsList')
//             this.$store.dispatch('loadEmployeesList')
//             this.$store.dispatch('loadChantiersList')
//             // if(localStorage.getItem('products')){
//             //     this.productsList = JSON.parse(localStorage.getItem('products'))
//             // }
//         },
//         // watch: {
//         //     productsList : function () {
//         //         localStorage.setItem('products', JSON.stringify(this.productsList))
//         //     }
//         // },
//         computed: {
//             ...mapState(['jumbotronsList', 'contentsList', 'articlesList', 'productsList', 'agencesList', 'chantiersList', 'activitiesList', 'teamsList', 'employeesList']),
//             sliderProductsLimit() {
//                 return this.limitSlider ? this.productsList.slice(0, this.limitSlider) : this.productsList
//             },
//             sliderArticlesLimit() {
//                 return this.limitArticle ? this.articlesList.slice(0, this.limitArticle) : this.articlesList
//             },
//         },
//     })
// // }
