import Vue from "vue";
import VueRouter from 'vue-router'

import vuetify from "../../src/plugins/vuetify";
import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'

require('./bootstrap');

require('alpinejs');

window.Vue = require('vue').default;
Vue.use(VueRouter)
Vue.use(Vuetify)

Vue.component('example-component', require('./components/ExampleComponent.vue').default);

import Home from "./components/Home";
import Groupe from "./components/Groupe";
import Actualite from "./components/Actualite";
import Agences from "./components/Agences";
import Contact from "./components/Contact";
import Article from "./components/Article";

const routes = [
    {path: '/', component: Home},
    {path: '/le-groupe', component: Groupe},
    {path: '/actualite', component: Actualite},
    {path: '/agences', component: Agences},
    {path: '/contact', component: Contact},
    {path: '/actualite/:title',name:"article", component:Article, props: true}
];

const router = new VueRouter({routes});

const opts = {}
export default new Vuetify(opts)

const app = new Vue({
    el: '#app',
    router : router,
    vuetify
});
