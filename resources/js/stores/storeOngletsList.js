// const state = () => ({
//     ongletsList: [],
// })
//
// const actions = {
//     loadOngletsList({commit}) {
//         axios.get(process.env.MIX_APP_URL + '/ongletsList')
//             .then(ongletsListResponse => {
//                 let ongletsList = ongletsListResponse.data
//                 commit('SET_ONGLETS_LIST', ongletsList)
//             })
//     },
// }
//
// const mutations = {
//     SET_ONGLETS_LIST(state, ongletsList) {
//         this.state.ongletsList = ongletsList
//     }
// }
//
// export default {
//     namespaced: true,
//     state,
//     actions,
//     mutations
// }

export default {
    state: {
        ongletsList: [],
    },
    mutations: {
        SET_ONGLETS_LIST(state, ongletsList) {
            this.state.ongletsList = ongletsList
        },
    },
    actions: {
        loadOngletsList({commit}) {
            axios.get(process.env.MIX_APP_URL + '/ongletsList')
                .then(ongletsListResponse => {
                    let ongletsList = ongletsListResponse.data
                    commit('SET_ONGLETS_LIST', ongletsList)
                })
        },
    },
}
