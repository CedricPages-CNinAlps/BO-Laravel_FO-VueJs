import axios from 'axios'

export default {
    state:{
        ongletsList: [],
    },
    mutations: {
        SET_ONGLETS_LIST (state, ongletsList) {
            this.state.ongletsList = ongletsList
        },
    },
    actions:{
        loadOngletsList ({commit}) {
            axios.get('http://127.0.0.1:8000/ongletsList')
                .then(ongletsListResponse => {
                    let ongletsList = ongletsListResponse.data
                    commit('SET_ONGLETS_LIST', ongletsList)
                })
        },
    },
}
