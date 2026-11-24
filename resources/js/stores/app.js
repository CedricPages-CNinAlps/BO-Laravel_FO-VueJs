import {createStore} from 'vuex'
import Content from './content/index'
import General from './general/index'

export default createStore({
    modules: {
        content: Content,
        general: General,
    },
})
