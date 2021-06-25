import Vue from "vue";
import Vuex from 'vuex'
import axios from "axios"

Vue.use(Vuex, axios)

export default new Vuex.Store({
    state:{
        jumbotronsList: [],
        agencesList: [],
        activitiesList: [],
        teamsList: [],
        employeesList: [],
        chantiersList: [],
    },
    actions:{
        loadJumbotronsList ({commit}) {
            axios.get('http://127.0.0.1:8000/jumbotronsList')
                .then(jumbotronsListResponse => {
                    let jumbotronsList = jumbotronsListResponse.data
                    commit('SET_JUMBOTRONS_LIST', jumbotronsList)
                    })
        },
        loadAgencesList ({commit}) {
            axios.get('http://127.0.0.1:8000/agencesList')
                .then(agencesListResponse => {
                    let agencesList = agencesListResponse.data
                    commit('SET_AGENCES_LIST', agencesList)
                })
        },
        loadActivitiesList ({commit}) {
            axios.get('http://127.0.0.1:8000/activitiesList')
                .then(activitiesListResponse => {
                    let activitiesList = activitiesListResponse.data
                    commit('SET_ACTIVITIES_LIST', activitiesList)
                })
        },
        loadTeamsList ({commit}) {
            axios.get('http://127.0.0.1:8000/teamsList')
                .then(teamsListResponse => {
                    let teamsList = teamsListResponse.data
                    commit('SET_TEAMS_LIST', teamsList)
                })
        },
        loadEmployeesList ({commit}) {
            axios.get('http://127.0.0.1:8000/employeesList')
                .then(employeesListResponse => {
                    let employeesList = employeesListResponse.data
                    commit('SET_EMPLOYEES_LIST', employeesList)
                })
        },
        loadChantiersList ({commit}) {
            axios.get('http://127.0.0.1:8000/chantiersList')
                .then(chantiersListResponse => {
                    let chantiersList = chantiersListResponse.data
                    commit('SET_CHANTIERS_LIST', chantiersList)
                })
        },
    },
    mutations: {
        SET_JUMBOTRONS_LIST (state, jumbotronsList) {
            this.state.jumbotronsList = jumbotronsList
        },
        SET_AGENCES_LIST (state, agencesList) {
            this.state.agencesList = agencesList
        },
        SET_ACTIVITIES_LIST (state, activitiesList) {
            this.state.activitiesList = activitiesList
        },
        SET_TEAMS_LIST (state, teamsList) {
            this.state.teamsList = teamsList
        },
        SET_EMPLOYEES_LIST (state, employeesList) {
            this.state.employeesList = employeesList
        },
        SET_CHANTIERS_LIST (state, chantiersList) {
            this.state.chantiersList = chantiersList
        },
    }
})
