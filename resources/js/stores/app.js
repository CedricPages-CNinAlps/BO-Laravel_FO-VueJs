import Vue from 'vue'
import Vuex from 'vuex'
import Content from './content/index'
import General from './general/index'


// Ici et pas dans front.js : les import sont évalués avant le code de front.js (Refonte-Vite).
Vue.use(Vuex)

export default new Vuex.Store({
    modules: {
        content: Content,
        general: General,
    },
})
