import axios from 'axios'

export default {
    state: {
        footerLogosList: [],
    },
    mutations: {
        SET_FOOTER_LOGOS_LIST(state, footerLogosList) {
            this.state.footerLogosList = footerLogosList
        },
    },
    actions: {
        loadFooterLogosList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/footerLogosList').then(footerLogosListResponse => {
                let footerLogosList = footerLogosListResponse.data
                commit('SET_FOOTER_LOGOS_LIST', footerLogosList)
            })
        },
    }
}
