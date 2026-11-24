import axios from 'axios'

const requests = {}

// P1 : une liste /data/<nom> n'est demandée qu'une fois, au premier composant (ou à la première route) qui la lit,
// donc seulement sur les pages qui l'affichent ; elle reste ensuite en mémoire.
// 'content/productsList' → GET /data/productsList, rangé dans le module content du store.
export function loadList(path) {
    if (!requests[path]) {
        const [namespace, name] = path.split('/')
        requests[path] = axios.get(process.env.MIX_APP_URL + '/data/' + name).then(response =>
            // require à l'exécution : app.js importe ce fichier (import circulaire sinon)
            require('./app').default.commit(namespace + '/SET_LIST', {name, list: response.data})
        )
    }
    return requests[path]
}

// Les composants lisent toujours store.getters['<module>/<nom>'] : la lecture déclenche le chargement.
export function lazyGetters(namespace, names) {
    const getters = {}
    names.forEach(name => {
        getters[name] = state => {
            loadList(namespace + '/' + name)
            return state[name]
        }
    })
    return getters
}

export const SET_LIST = (state, {name, list}) => {
    state[name] = list
}
