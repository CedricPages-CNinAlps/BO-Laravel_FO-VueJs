import Vue from "vue";
import Store from "./Store"

import VueRouter from 'vue-router'

import vuetify from "../../src/plugins/vuetify";
import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'
import '@mdi/font/css/materialdesignicons.css'

// import { Icon } from "leaflet";
import "leaflet/dist/leaflet.css";

// const opts = {}
// export default new Vuetify(opts)

require('./bootstrap');
require('alpinejs');

window.Vue = require('vue').default;
Vue.use(VueRouter)
Vue.use(Vuetify)
Vue.config.productionTip = false
Vue.prototype.$scrollToTop = () => window.scrollTo(0,0)

Vue.component('menu-header', require('./components/subcomponents/Header').default);
Vue.component('menu-footer', require('./components/subcomponents/Footer').default);

import Home from "./components/Home";
import Groupe from "./components/Groupe";
import Actualite from "./components/Actualite";
import Agences from "./components/Agences";
import Contact from "./components/Contact";
import Article from "./components/Article";
import Produit from "./components/Produit";
import Catalogue from "./components/Catalogue";

const routes = [
    {path: '/', component: Home},
    {path: '/le-groupe', component: Groupe},
    {path: '/actualite', component: Actualite},
    {path: '/agences', component: Agences},
    {path: '/contact', component: Contact},
    {path: '/catalogue-produit', component: Catalogue},
    {path: '/actualite/:id/:urlSEO',name:"article", component:Article, props: true},
    {path: '/produit/:id/:url_title',name:"produit", component:Produit, props: true}
];

const router = new VueRouter({routes});

// delete Icon.Default.prototype._getIconUrl;
//
// Icon.Default.mergeOptions({
//     iconRetinaUrl: require("leaflet/dist/images/marker-icon-2x.png"),
//     iconUrl: require("leaflet/dist/images/marker-icon.png"),
//     shadowUrl: require("leaflet/dist/images/marker-shadow.png")
// });

const app = new Vue({
    el: '#app',
    store : Store,
    router : router,
    vuetify
});
