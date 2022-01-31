import state from './state'
import mutations from './mutations'
import getters from './getter'
import actions from './actions'

export default {
    state,
    mutations,
    actions,
    getters,
    strict: true,
    namespaced: true,
}
