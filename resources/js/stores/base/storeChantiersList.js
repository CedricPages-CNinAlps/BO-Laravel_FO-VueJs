import axios from 'axios'

export default {
    state: {
        chantiersList: [],
    },
    mutations: {
        SET_CHANTIERS_LIST(state, chantiersList) {
            this.state.chantiersList = chantiersList
        },
    },
    actions: {
        loadChantiersList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/chantiersList').then(chantiersListResponse => {
                let chantiersList = chantiersListResponse.data
                commit('SET_CHANTIERS_LIST', chantiersList)
            })
        },
    }
}
