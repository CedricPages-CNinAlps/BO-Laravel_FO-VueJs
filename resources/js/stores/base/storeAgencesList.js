import axios from 'axios'

export default {
    state: {
        agencesList: [],
        },
    mutations: {
        SET_AGENCES_LIST(state, agencesList) {
            this.state.agencesList = agencesList
        },
    },
    actions: {
        loadAgencesList({commit}) {
            axios.get(process.env.MIX_APP_URL + '/agencesList').then(agencesListResponse => {
                let agencesList = agencesListResponse.data
                commit('SET_AGENCES_LIST', agencesList)
            })
        },
    }
}
