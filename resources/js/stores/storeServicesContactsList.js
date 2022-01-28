import axios from 'axios'

export default {
    state: {
        servicesContactsList: [],
    },
    mutations: {
        SET_SERVICES_CONTACTS_LIST(state, servicesContactsList) {
            this.state.servicesContactsList = servicesContactsList
        },
    },
    actions: {
        loadservicesContactsList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/servicesContactsList').then(servicesContactsListResponse => {
                let servicesContactsList = servicesContactsListResponse.data
                commit('SET_SERVICES_CONTACTS_LIST', servicesContactsList)
            })
        },
    }
}
