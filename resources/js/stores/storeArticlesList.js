import axios from 'axios'

export default {
    state: {
        articlesList: [],
    },
    mutations: {
        SET_ARTICLES_LIST(state, articlesList) {
            this.state.articlesList = articlesList
        },
    },
    actions: {
        loadArticlesList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/articlesList').then(articlesListResponse => {
                let articlesList = articlesListResponse.data
                commit('SET_ARTICLES_LIST', articlesList)
            })
        },
    }
}
