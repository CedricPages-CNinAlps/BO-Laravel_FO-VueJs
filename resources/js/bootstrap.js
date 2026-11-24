// Bootstrap 5 (menus déroulants et menu replié du BO). jQuery n'est pas dans ce bundle : chargé avant,
// en script classique, dans layouts/app.blade.php, car les scripts en ligne des vues du BO l'utilisent dès le chargement.
import 'bootstrap'
import axios from 'axios'

window.axios = axios

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
