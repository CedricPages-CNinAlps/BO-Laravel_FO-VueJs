import Vue from "vue";
import Vuex from 'vuex'
import axios from "axios"
// import all from "axios"

Vue.use(Vuex, axios)

export default new Vuex.Store({
    state:{
        toto : 'Test 123...'
    },
    actions:{

    },
    mutations: {

    }
})
