export default {
    storeOngletsList(store, ongletsList) {
        store.commit('SET_ONGLETS_LIST', ongletsList)
    },
    storeJumbotronsList(store, jumbotronsList) {
        store.commit('SET_JUMBOTRONS_LIST', jumbotronsList)
    },
    storeLimitsList(store, limitsList) {
        store.commit('SET_LIMITS_LIST', limitsList)
    },
    storeFooterItemsList(store, footerItemsList) {
        store.commit('SET_FOOTER_ITEMS_LIST', footerItemsList)
    },
    storeFooterLogosList(store, footerLogosList) {
        store.commit('SET_FOOTER_LOGOS_LIST', footerLogosList)
    },
    storeFooterNetworksList(store, footerNetworksList) {
        store.commit('SET_FOOTER_NETWORKS_LIST', footerNetworksList)
    },
    storeSearchList(store, searchList) {
        store.commit('SET_SEARCH_LIST', searchList)
    },
}
