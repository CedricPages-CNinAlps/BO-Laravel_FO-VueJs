import axios from 'axios'

export default {
    state: {
        productsList: [],
    },
    mutations: {
        SET_PRODUCTS_LIST(state, productsList) {
            this.state.productsList = productsList
        },
    },
    actions: {
        loadproductsList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/productsList').then(productsListResponse => {
                let productsList = productsListResponse.data
                commit('SET_PRODUCTS_LIST', productsList)
            })
        },
    }
}
