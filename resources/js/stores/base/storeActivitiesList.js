const state = () => ({
    activitiesList: [],
})

const actions = {
    loadActivitiesList({ commit }) {
        axios.get(process.env.MIX_APP_URL + '/activitiesList').then(activitiesListResponse => {
            let activitiesList = activitiesListResponse.data
            commit('SET_ACTIVITIES_LIST', activitiesList)
        })
    },
}

const mutations = {
    SET_ACTIVITIES_LIST(state, activitiesList) {
        this.state.activitiesList = activitiesList
    },
}

export default {
    namespaced: true,
    state,
    // actions,
    mutations
}

// window.axios = require('axios')
//
// export default {
//     state: {
//         activitiesList: [],
//     },
//     mutations: {
//         SET_ACTIVITIES_LIST(state, activitiesList) {
//             this.state.activitiesList = activitiesList
//         },
//     },
//     actions: {
//         loadActivitiesList({ commit }) {
//             axios.get(process.env.MIX_APP_URL + '/activitiesList').then(activitiesListResponse => {
//                 let activitiesList = activitiesListResponse.data
//                 commit('SET_ACTIVITIES_LIST', activitiesList)
//             })
//         },
//     }
// }
