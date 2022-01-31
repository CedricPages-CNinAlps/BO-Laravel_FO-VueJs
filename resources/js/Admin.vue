<template>
    <v-app>
        <menu-header></menu-header>
        <router-view></router-view>
        <footer-new></footer-new>
        <v-btn
            class="top-button"
            v-scroll="onScroll"
            v-show="fab"
            fab
            dark
            fixed
            bottom
            right
            color="#079e39"
            @click="toTop"
        >
            <v-icon x-large>mdi-chevron-up</v-icon>
        </v-btn>
    </v-app>
</template>

<script>
import Vuex from 'vuex'
import store from './stores/app.js'
import MenuHeader from "./components/subcomponents/Header";
import FooterNew from "./components/subcomponents/FooterNew";
import '@mdi/font/css/materialdesignicons.css'

export default {
    store,
    data: () => ({
        fab: false,
        api_uri: process.env.MIX_APP_URL + '/',
        loaded: false,
        nbr: {
            loaded: 0,
            total: 0,
        },
        ready: {
            activitiesList: false,
        },
    }),
    components: {
        MenuHeader,
        FooterNew,
    },
    watch: {
        ready: {
            deep: true,
            handler: 'isFullLoaded',
        },
    },
    methods: {
        storeActivitiesList(activitiesList) {
            store.dispatch('content/storeActivitiesList', activitiesList)
            this.ready.activitiesList = true
        },
        isFullLoaded() {
            this.nbr.loaded = Object.values(this.ready).reduce((a, item) => a + item, 0)

            if (this.nbr.loaded === this.nbr.total) {
                this.loaded = true
            } else {
                this.loaded = false
            }
        },
        onScroll(e) {
            if (typeof window === 'undefined') return
            const top = window.pageYOffset || e.target.scrollTop || 0
            this.fab = top > 20
        },
        toTop() {
            this.$vuetify.goTo(0)
        },
    },
    mounted() {
        window._paq.push(['trackPageView'])
    },
    created: async function () {
        this.nbr.total = Object.keys(this.ready).length

        await axios.get(this.api_uri + 'activitiesList').then(response => this.storeActivitiesList(response.data))
    }
}
</script>

<style>
ul {
    list-style-type: circle;
    margin-left: 100px;
    margin-top: 10px;
    margin-bottom: 10px;
}

video {
    /*display: flex;
    justify-content: center;
    padding: 20px;*/
    display: block;
    margin-left: auto;
    margin-right: auto;
}

.image {
    display: flex;
    justify-content: center;
    padding: 20px;
}

.top-button {
    border: solid 0.2rem;
    border-color: white !important;
}

a{
    color: inherit !important;
}

</style>
