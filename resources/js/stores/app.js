import Vuex from 'vuex'
import Content from './content/index'
import General from './general/index'


export default new Vuex.Store({
    modules: {
        content: Content,
        general: General,
    },
})
