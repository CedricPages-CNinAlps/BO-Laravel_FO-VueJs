import state from './state'
import {lazyGetters, SET_LIST} from '../lazyList'

export default {
    state,
    mutations: {SET_LIST},
    getters: lazyGetters('general', Object.keys(state)),
    namespaced: true,
}
