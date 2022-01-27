import axios from 'axios'

export default {
    state: {
        contentsList: [],
    },
    mutations: {
        SET_CONTENTS_LIST(state, contentsList) {
            this.state.contentsList = contentsList
        },
    },
    actions: {
        loadcontentsList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/contentsList').then(contentsListResponse => {
                let contentsList = contentsListResponse.data
                commit('SET_CONTENTS_LIST', contentsList)
            })
        },
    }
}
