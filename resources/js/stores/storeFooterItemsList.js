import axios from 'axios'

export default {
    state: {
        footerItemsList: [],
    },
    mutations: {
        SET_FOOTER_ITEMS_LIST(state, footerItemsList) {
            this.state.footerItemsList = footerItemsList
        },
    },
    actions: {
        loadFooterItemsList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/footerItemsList').then(footerItemsListResponse => {
                let footerItemsList = footerItemsListResponse.data
                commit('SET_FOOTER_ITEMS_LIST', footerItemsList)
            })
        },
    }
}
