// import Vue from "vue";
// import Vuex from 'vuex'
// import axios from "axios"
//
// Vue.use(Vuex, axios)
//
// export default new Vuex.Store({
//     state:{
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
//         productsList: []
//     },
//     mutations: {
//         SET_ONGLETS_LIST (state, ongletsList) {
//             this.state.ongletsList = ongletsList
//         },
//         SET_JUMBOTRONS_LIST (state, jumbotronsList) {
//             this.state.jumbotronsList = jumbotronsList
//         },
//         SET_AGENCES_LIST (state, agencesList) {
//             this.state.agencesList = agencesList
//         },
//         SET_ACTIVITIES_LIST (state, activitiesList) {
//             this.state.activitiesList = activitiesList
//         },
//         SET_TEAMS_LIST (state, teamsList) {
//             this.state.teamsList = teamsList
//         },
//         SET_EMPLOYEES_LIST (state, employeesList) {
//             this.state.employeesList = employeesList
//         },
//         SET_CHANTIERS_LIST (state, chantiersList) {
//             this.state.chantiersList = chantiersList
//         },
//         SET_ARTICLES_LIST (state, articlesList) {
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
//     actions:{
//         loadOngletsList ({commit}) {
//             axios.get('http://127.0.0.1:8000/ongletsList')
//                 .then(ongletsListResponse => {
//                     let ongletsList = ongletsListResponse.data
//                     commit('SET_ONGLETS_LIST', ongletsList)
//                 })
//         },
//         loadJumbotronsList ({commit}) {
//             axios.get('http://127.0.0.1:8000/jumbotronsList')
//                 .then(jumbotronsListResponse => {
//                     let jumbotronsList = jumbotronsListResponse.data
//                     commit('SET_JUMBOTRONS_LIST', jumbotronsList)
//                 })
//         },
//         loadAgencesList ({commit}) {
//             axios.get('http://127.0.0.1:8000/agencesList')
//                 .then(agencesListResponse => {
//                     let agencesList = agencesListResponse.data
//                     commit('SET_AGENCES_LIST', agencesList)
//                 })
//         },
//         loadActivitiesList ({commit}) {
//             axios.get('http://127.0.0.1:8000/activitiesList')
//                 .then(activitiesListResponse => {
//                     let activitiesList = activitiesListResponse.data
//                     commit('SET_ACTIVITIES_LIST', activitiesList)
//                 })
//         },
//         loadTeamsList ({commit}) {
//             axios.get('http://127.0.0.1:8000/teamsList')
//                 .then(teamsListResponse => {
//                     let teamsList = teamsListResponse.data
//                     commit('SET_TEAMS_LIST', teamsList)
//                 })
//         },
//         loadEmployeesList ({commit}) {
//             axios.get('http://127.0.0.1:8000/employeesList')
//                 .then(employeesListResponse => {
//                     let employeesList = employeesListResponse.data
//                     commit('SET_EMPLOYEES_LIST', employeesList)
//                 })
//         },
//         loadChantiersList ({commit}) {
//             axios.get('http://127.0.0.1:8000/chantiersList')
//                 .then(chantiersListResponse => {
//                     let chantiersList = chantiersListResponse.data
//                     commit('SET_CHANTIERS_LIST', chantiersList)
//                 })
//         },
//         loadArticlesList ({commit}) {
//             axios.get('http://127.0.0.1:8000/articlesList')
//                 .then(articlesListResponse => {
//                     let articlesList = articlesListResponse.data
//                     commit('SET_ARTICLES_LIST', articlesList)
//                 })
//         },
//         loadFooterItemsList ({commit}) {
//             axios.get('http://127.0.0.1:8000/footerItemsList')
//                 .then(footerItemsListResponse => {
//                     let footerItemsList = footerItemsListResponse.data
//                     commit('SET_FOOTER_ITEMS_LIST', footerItemsList)
//                 })
//         },
//         loadFooterLogosList ({commit}) {
//             axios.get('http://127.0.0.1:8000/footerLogosList')
//                 .then(footerLogosListResponse => {
//                     let footerLogosList = footerLogosListResponse.data
//                     commit('SET_FOOTER_LOGOS_LIST', footerLogosList)
//                 })
//         },
//         loadFooterNetworksList ({commit}) {
//             axios.get('http://127.0.0.1:8000/footerNetworksList')
//                 .then(footerNetworksListResponse => {
//                     let footerNetworksList = footerNetworksListResponse.data
//                     commit('SET_FOOTER_NETWORKS_LIST', footerNetworksList)
//                 })
//         },
//         loadContentsList ({commit}) {
//             axios.get('http://127.0.0.1:8000/contentsList')
//                 .then(contentsListResponse => {
//                     let contentsList = contentsListResponse.data
//                     commit('SET_CONTENTS_LIST', contentsList)
//                 })
//         },
//         loadProductsList ({commit}) {
//             axios.get('http://127.0.0.1:8000/productsList')
//                 .then(productsListResponse => {
//                     let productsList = productsListResponse.data
//                     commit('SET_PRODUCTS_LIST', productsList)
//                 })
//         },
//     },
// })
