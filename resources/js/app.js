import Vue from "vue";
import VueRouter from 'vue-router'

require('./bootstrap');

require('alpinejs');

window.Vue = require('vue').default;
Vue.use(VueRouter)

Vue.component('example-component', require('./components/ExampleComponent.vue').default);

const routes = [
];

const router = new VueRouter({routes});

const app = new Vue({
    el: '#app',
    router : router,
});
