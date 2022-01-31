import axios from 'axios'

export default {
    state:{
        jumbotronsList: [],
    },
    mutations: {
        SET_JUMBOTRONS_LIST (state, jumbotronsList) {
            this.state.jumbotronsList = jumbotronsList
        },
    },
    actions:{
        loadJumbotronsList ({commit}) {
            axios.get(process.env.MIX_APP_URL + '/jumbotronsList')
                .then(jumbotronsListResponse => {
                    let jumbotronsList = jumbotronsListResponse.data
                    commit('SET_JUMBOTRONS_LIST', jumbotronsList)
                })
        },
    },
}
