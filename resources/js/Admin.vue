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
import MenuHeader from "./components/subcomponents/Header";
import FooterNew from "./components/subcomponents/FooterNew";
import '@mdi/font/css/materialdesignicons.css'

export default {
    data: () => ({
        fab: false
    }),
    components: {
        MenuHeader,
        FooterNew,
    },
    methods: {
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
