import axios from 'axios'

export default {
    state: {
        teamsList: [],
    },
    mutations: {
        SET_TEAMS_LIST(state, teamsList) {
            this.state.teamsList = teamsList
        },
    },
    actions: {
        loadTeamsList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/teamsList').then(teamsListResponse => {
                let teamsList = teamsListResponse.data
                commit('SET_TEAMS_LIST', teamsList)
            })
        },
    }
}
