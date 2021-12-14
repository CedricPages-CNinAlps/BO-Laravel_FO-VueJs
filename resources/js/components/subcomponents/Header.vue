<template>
    <div class="header">
        <v-container
            style="display: flex !important; flex-direction: column !important; align-items: center !important">
            <v-row no-gutters itemscope itemtype="https://schema.org/Brand">
                <!--                <v-col style="min-width: 120px" class="flex-grow-0 flex-shrink-0">-->
                <router-link to="/" itemprop="targetUrl">
                    <v-img itemprop="logo" alt="Groupe MO Logo" class="shrink logo-groupe" contain src="/assets/logos/Groupe_MO.png"
                           transition="scale-transition"/>
                </router-link>
                <!--                </v-col>-->
                <!--                <v-col cols="1" style="min-width: 100px; max-width: 100%" class="flex-grow-1 flex-shrink-0"></v-col>-->
                <!--                <v-col style="min-width: 120px" class="flex-grow-0 flex-shrink-1">-->
                <!--                    <router-link to="/agences">-->
                <!--                        <v-img-->
                <!--                            alt="Localisation agences Groupe MO"-->
                <!--                            class="shrink"-->
                <!--                            contain-->
                <!--                            src="/assets/icons/meeting-point.svg"-->
                <!--                            transition="scale-transition"-->
                <!--                            width="130"-->
                <!--                        />-->
                <!--                    </router-link>-->
                <!--                </v-col>-->
            </v-row>
        </v-container>

        <v-toolbar flat class="nav-toolbar"
        >
            <!--MENU DESKTOP-->
            <v-app-bar-nav-icon @click=" drawer = !drawer " x-large
                                class="green--text burger-icon"></v-app-bar-nav-icon>
            <v-spacer></v-spacer>
            <v-btn color="light"
                   class="navigation"
                   v-for="tab in ongletsList"
                   :key="tab.id"
                   :to="tab.route"
            >
                <v-icon
                    color="#079e39"
                    class="pr-5"
                    large
                >
                    {{ tab.icon }}
                </v-icon>
                {{ tab.onglet }}
            </v-btn>
            <v-spacer></v-spacer>
        </v-toolbar>

        <!--            MENU MOBILE-->
        <v-toolbar light color="white darken-3" class="hidden-sm-and-up" style="max-width: 370px !important">
            <v-dialog v-model="drawer" hide-overlay transition="dialog-bottom-transition white"
                      style="max-width: 370px !important">
                <v-app-bar-nav-icon dark v-slot:activator="scope"></v-app-bar-nav-icon>
                <v-card style="max-width: 370px !important" v-on="scope">


                    <v-row
                        class="pa-6"
                    >
                        <v-spacer></v-spacer>
                        <router-link to="/">
                            <v-img
                                @click.native="drawer = !drawer"
                                alt="Groupe MO Logo" class="shrink"
                                contain src="/assets/logos/Groupe_MO.png"
                                transition="scale-transition" width="100"></v-img>
                        </router-link>
                        <v-spacer></v-spacer>
                    </v-row>

                    <v-list>
                        <v-list-item-title style="max-width: 370px !important">
                            <v-list-item-content>
                                <v-btn style="margin: 10px"
                                       color="light"
                                       @click.native="drawer = !drawer"
                                       v-for="tab in ongletsList"
                                       :key="tab.id"
                                       :to="tab.route">
                                    <v-icon
                                        right
                                        color="#079e39"
                                        class="pr-5"
                                    >
                                        {{ tab.icon }}
                                    </v-icon>
                                    {{ tab.onglet }}
                                    <!--                    <span>Sign Out</span>-->
                                </v-btn>
                            </v-list-item-content>
                        </v-list-item-title>
                    </v-list>
                </v-card>
            </v-dialog>

        </v-toolbar>

    </div>
</template>

<script>
import {mapState} from 'vuex'
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: 'Header',
    data: () => ({
        // ongletsList: {},
        drawer: false,
        scope: '',
        icons: {
            iconfont: 'mdi', // default - only for display purposes
        },
    }),
    mounted() {
        this.$store.dispatch('loadOngletsList')
    },
    computed: {
        ...mapState(['ongletsList']),
    },
    // created() {
    //     ongletsList.forEach(item => {
    //         let $onglet = item['onglet']
    //         return $onglet
    //     })
    //
    //     document.title = this.$onglet
    //     document.querySelector('meta[name="title"]').setAttribute('content', this.$onglet)
    //     document.querySelector('meta[name="description"]').setAttribute('content', 'description ' + this.$onglet)
    //     document.querySelector('meta[name="keywords"]').setAttribute('content', '')
    // }
    // created() {
    //     axios.all([
    //         axios.get('http://127.0.0.1:8000/ongletsList')
    //     ])
    //         .then(
    //             axios.spread((ongletsListResponse) => {
    //                 this.ongletsList = ongletsListResponse.data;
    //             })
    //         )
    // },
}
</script>

<style lang="scss" scoped>

.navigation {
    margin-right: 30px;
    margin-left: 30px;
    margin-bottom: 10px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    align-content: center;
    font-weight: bold;
    text-decoration: none;
    background-color: transparent;

    /*:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b !important;
        background-color: #00a12c2a;
        padding: 10px;
    }*/

    .btn-navigation {
        background-color: transparent;
    }
}

.logo-groupe {
    width: 200px;
}

.nav-toolbar {
    margin-top: 20px;
    display: flex;
    align-items: center;
    flex-direction: column;
    align-content: center;
}

.burger-icon {
    display: none;
}


@media (max-width: 1315px) {

    .logo-mobile {
        flex-wrap: wrap;
        justify-content: center;
    }

    .burger-icon {
        display: block;
    }

    .navigation {
        display: none;
    }

    .logo-groupe {
        width: 150px;
    }
}

</style>
