import axios from 'axios'

export default {
    state: {
        footerNetworksList: [],
    },
    mutations: {
        SET_FOOTER_NETWORKS_LIST(state, footerNetworksList) {
            this.state.footerNetworksList = footerNetworksList
        },
    },
    actions: {
        loadFooterNetworksList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/footerNetworksList').then(footerNetworksListResponse => {
                let footerNetworksList = footerNetworksListResponse.data
                commit('SET_FOOTER_NETWORKS_LIST', footerNetworksList)
            })
        },
    }
}
