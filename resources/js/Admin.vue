<template>
    <v-app>
        <menu-header></menu-header>
        <router-view></router-view>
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
        <footer-new></footer-new>
    </v-app>
</template>

<script>
import axios from "axios";
import store from './stores/app.js'
import MenuHeader from "./components/subcomponents/Header";
import FooterNew from "./components/subcomponents/FooterNew";
import '@mdi/font/css/materialdesignicons.css';

export default {
    store,
    metaInfo: {
        htmlAttrs: {
            lang: 'fr-FR'
        },
        meta: [
            {charset: 'utf-8'},
        ]
    },
    data: () => ({
        fab: false,
        api_uri: process.env.MIX_APP_URL + '/',
        loaded: false,
        nbr: {
            loaded: 0,
            total: 0,
        },
        ready: {
            ongletsList: false,
            jumbotronsList: false,
            footerItemsList: false,
            footerLogosList: false,
            footerNetworksList: false,
            activitiesList: false,
            agencesList: false,
            teamsList: false,
            employeesList: false,
            chantiersList: false,
            articlesList: false,
            contentsList: false,
            productsList: false,
            brandsList: false,
            servicesContactsList: false,
            limitsList: false,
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
        storeOngletsList(ongletsList) {
            store.dispatch('general/storeOngletsList', ongletsList)
            this.ready.ongletsList = true
        },
        storeJumbotronsList(jumbotronsList) {
            store.dispatch('general/storeJumbotronsList', jumbotronsList)
            this.ready.jumbotronsList = true
        },
        storeFooterItemsList(footerItemsList) {
            store.dispatch('general/storeFooterItemsList', footerItemsList)
            this.ready.footerItemsList = true
        },
        storeFooterLogosList(footerLogosList) {
            store.dispatch('general/storeFooterLogosList', footerLogosList)
            this.ready.footerLogosList = true
        },
        storeFooterNetworksList(footerNetworksList) {
            store.dispatch('general/storeFooterNetworksList', footerNetworksList)
            this.ready.footerNetworksList = true
        },
        storeLimitsList(limitsList) {
            store.dispatch('general/storeLimitsList', limitsList)
            this.ready.limitsList = true
        },
        storeActivitiesList(activitiesList) {
            store.dispatch('content/storeActivitiesList', activitiesList)
            this.ready.activitiesList = true
        },
        storeAgencesList(agencesList) {
            store.dispatch('content/storeAgencesList', agencesList)
            this.ready.agencesList = true
        },
        storeTeamsList(teamsList) {
            store.dispatch('content/storeTeamsList', teamsList)
            this.ready.teamsList = true
        },
        storeEmployeesList(employeesList) {
            store.dispatch('content/storeEmployeesList', employeesList)
            this.ready.employeesList = true
        },
        storeChantiersList(chantiersList) {
            store.dispatch('content/storeChantiersList', chantiersList)
            this.ready.chantiersList = true
        },
        storeArticlesList(articlesList) {
            store.dispatch('content/storeArticlesList', articlesList)
            this.ready.articlesList = true
        },
        storeContentsList(contentsList) {
            store.dispatch('content/storeContentsList', contentsList)
            this.ready.contentsList = true
        },
        storeProductsList(productsList) {
            store.dispatch('content/storeProductsList', productsList)
            this.ready.productsList = true
        },
        storeBrandsList(brandsList) {
            store.dispatch('content/storeBrandsList', brandsList)
            this.ready.brandsList = true
        },
        storeServicesContactsList(servicesContactsList) {
            store.dispatch('content/storeServicesContactsList', servicesContactsList)
            this.ready.servicesContactsList = true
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
    created:
        async function () {
            this.nbr.total = Object.keys(this.ready).length

            axios.get(this.api_uri + 'ongletsList').then(response => this.storeOngletsList(response.data))
            axios.get(this.api_uri + 'jumbotronsList').then(response => this.storeJumbotronsList(response.data))
            axios.get(this.api_uri + 'footerItemsList').then(response => this.storeFooterItemsList(response.data))

            axios.get(this.api_uri + 'brandsList').then(response => this.storeBrandsList(response.data))
            axios.get(this.api_uri + 'contentsList').then(response => this.storeContentsList(response.data))
            axios.get(this.api_uri + 'agencesList').then(response => this.storeAgencesList(response.data))
            axios.get(this.api_uri + 'limitsList').then(response => this.storeLimitsList(response.data))

            await axios.get(this.api_uri + 'productsList').then(response => this.storeProductsList(response.data))
            await axios.get(this.api_uri + 'articlesList').then(response => this.storeArticlesList(response.data))

            await axios.get(this.api_uri + 'footerLogosList').then(response => this.storeFooterLogosList(response.data))
            await axios.get(this.api_uri + 'footerNetworksList').then(response => this.storeFooterNetworksList(response.data))

            await axios.get(this.api_uri + 'teamsList').then(response => this.storeTeamsList(response.data))
            await axios.get(this.api_uri + 'employeesList').then(response => this.storeEmployeesList(response.data))
            await axios.get(this.api_uri + 'activitiesList').then(response => this.storeActivitiesList(response.data))

            await axios.get(this.api_uri + 'chantiersList').then(response => this.storeChantiersList(response.data))

            await axios.get(this.api_uri + 'servicesContactsList').then(response => this.storeServicesContactsList(response.data))
        },
}
</script>

<style lang="scss">
.v-application {
    font-family: 'Fira Sans', sans-serif !important;
    word-break: break-word !important;

    .body-1 {
        font-family: 'Fira Sans', sans-serif !important;
        word-break: break-word !important;
    }

    .title-team {
        font-family: 'Fira Sans', sans-serif !important;
        word-break: break-word !important;
    }
}

.vue2leaflet-map, .leaflet-container, .leaflet-touch, .leaflet-retina, .leaflet-fade-anim, .leaflet-grab, .leaflet-touch-drag, .leaflet-touch-zoom, .leaflet-popup-content {
    font-family: 'Fira Sans', sans-serif !important;
    word-break: break-word !important;
}

.container {
    //padding: unset !important;
    max-width: 1320px !important;
}

#app > div.v-dialog__content.v-dialog__content--active > div {
    display: contents !important;
}

.v-dialog:not(.v-dialog--fullscreen) {
    max-width: 260px;
}

ul {
    list-style-type: circle;
    margin-left: 30px;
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

/*img{
    display: initial !important;
}*/

table > tbody > tr > td > p {
    text-align: unset !important;
}

table > tbody > tr > td > img {
    display: initial !important;
    padding: 20px;
}

table > tbody > tr > td > a > img {
    box-shadow: 0px 0px 10px currentColor;
    margin-right: auto;
    margin-left: auto;
}

/*.ResponsiveTableCenter, .ResponsiveTableLeft, .ResponsiveTableRight {
    border-style: hidden !important;
    border-width: 0px !important;
}*/

.top-button {
    border: solid 0.2rem;
    border-color: white !important;
    margin-bottom: 50px;
}

a {
    color: inherit !important;
    /* text-decoration: none;*/
}

p {
    font-size: large !important;
    margin: unset !important;
    letter-spacing: 0.02rem !important;
    line-height: 150% !important;
    text-align: justify;
    word-break: break-word !important;
}

.BlocContent > p {
    text-align: justify !important;
}

.detail {
    text-decoration: none;
}

.scroller {
    overflow: hidden;
    height: 90px
}

h1 {
    //padding-bottom: 20px !important;
    //padding-bottom: 140px !important;
    font-weight: bolder !important;
    font-size: 6rem !important;
    line-height: 6rem !important;
    letter-spacing: -.015625em !important;
    display: flex !important;
    justify-content: flex-end !important;
    word-break: break-word !important;
}

h2 {
    text-transform: uppercase !important;
    text-align: center !important;
    font-weight: bold !important;
    font-size: 2.5rem !important;
    line-height: 2.5rem !important;
    letter-spacing: -.008333em !important;
    padding-top: 50px !important;
    word-break: break-word !important;
}

h3 {
    line-height: 2rem !important;
    font-size: 1.5rem !important;
    font-weight: 500 !important;
    letter-spacing: normal !important;
    padding-top: 8px !important;
    padding-bottom: 8px !important;
    word-break: break-word !important;
}

@media (max-width: 1900px) {
    table > tbody > tr > td > a > img {
        //height: 186px !important;
        max-width: 270px !important;
    }
}

@media (max-width: 1268px) {
    h1 {
        font-size: 5.5rem !important;
        line-height: 5.5rem !important;
    }
}

@media (max-width: 1140px) {
    table > tbody > tr > td > a > img {
        //height: 186px !important;
        max-width: 235px !important;
    }
}

@media (max-width: 1050px) {

}

@media (max-width: 960px) {
    h1 {
        padding-bottom: 20px !important;
        font-size: 4.5rem !important;
        line-height: 4.5rem !important;
    }

    table > tbody > tr > td > a > img {
        //height: 186px !important;
        max-width: 200px !important;
    }
}

@media (min-width: 959px) {

    table > tbody > tr > td > a > img {
        //height: 186px !important;
        max-width: 200px !important;
    }
}

@media (max-width: 768px) {
    h1 {
        font-size: 3.5rem !important;
        line-height: 3.5rem !important;
    }

    h2 {
        font-size: 2rem !important;
        line-height: 2rem !important;
    }

    p {
        text-align: left !important;
    }

    table > tbody > tr > td > a > img {
        //height: 186px !important;
        max-width: unset;
    }

    .ResponsiveTableCenter {
        /* border-style: hidden !important;
        border-width: 0px !important;*/

        tbody {
            display: table-row-group !important;
        }

        tr {
            text-align: center !important;
        }

        td {
            display: contents !important;

            p {
                text-align: center !important;
            }
        }
    }

    .ResponsiveTableLeft {
        /* border-style: hidden !important;
        border-width: 0px !important;*/

        tbody {
            display: table-row-group !important;
        }

        tr {
            text-align: center !important;
        }

        td {
            display: contents !important;

            p {
                text-align: left !important;
            }
        }
    }

    .ResponsiveTableRight {
        /* border-style: hidden !important;
        border-width: 0px !important;*/

        tbody {
            display: table-row-group !important;
        }

        tr {
            text-align: center !important;
        }

        td {
            display: contents !important;

            p {
                text-align: right !important;
            }
        }
    }
}

@media (max-width: 576px) {
    .ResponsiveTableCenter {
        /* border-style: hidden !important;
        border-width: 0px !important;*/

        tbody {
            display: table-row-group !important;
        }

        tr {
            text-align: center !important;
        }

        td {
            display: contents !important;

            p {
                text-align: center !important;
            }
        }
    }

    .ResponsiveTableLeft {
        /* border-style: hidden !important;
        border-width: 0px !important;*/

        tbody {
            display: table-row-group !important;
        }

        tr {
            text-align: center !important;
        }

        td {
            display: contents !important;

            p {
                text-align: left !important;
            }
        }
    }

    .ResponsiveTableRight {
        /* border-style: hidden !important;
        border-width: 0px !important;*/

        tbody {
            display: table-row-group !important;
        }

        tr {
            text-align: center !important;
        }

        td {
            display: contents !important;

            p {
                text-align: right !important;
            }
        }
    }
}


@media (max-width: 530px) {
    h1 {
        font-size: 2.5rem !important;
        line-height: 2.5rem !important;
    }

    h2 {
        font-size: 1.75rem !important;
        line-height: 1.75rem !important;
    }

    h3 {
        line-height: 1.5rem !important;
        font-size: 1rem !important;
    }

    p {
        text-align: left;
        padding-right: 10px !important;
        padding-left: 10px !important;
    }

    .scroller {
        height: 100px;
        overflow-y: auto;
        scroll-behavior: auto;
    }

    #style::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar {
        width: 3px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: white;
    }
}

@media (max-width: 400px) {
    h1 {
        font-size: 2.5rem !important;
        line-height: 2.5rem !important;
    }

    h2 {
        font-size: 1.5rem !important;
        line-height: 1.5rem !important;
    }
}
</style>
