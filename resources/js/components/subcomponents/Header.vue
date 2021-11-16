<template>
    <v-app class="header">

        <v-container>
            <v-row no-gutters style="flex-wrap: wrap">
                <v-col style="min-width: 100px" class="flex-grow-0 flex-shrink-0">
                    <router-link to="/">
                        <v-img alt="Groupe MO Logo" class="shrink" contain src="/assets/logos/Groupe_MO.png"
                               transition="scale-transition" width="150"/>
                    </router-link>
                </v-col>
                <v-col cols="1" style="min-width: 100px; max-width: 100%" class="flex-grow-1 flex-shrink-0"></v-col>
                <v-col style="min-width: 100px" class="flex-grow-0 flex-shrink-1">
                    <router-link to="/agences">
                        <v-img
                            alt="Localisation agences Groupe MO"
                            class="shrink"
                            contain
                            src="/assets/icons/meeting-point.svg"
                            transition="scale-transition"
                            width="130"
                        />
                    </router-link>
                </v-col>
            </v-row>
        </v-container>

        <v-toolbar flat app
                   class="nav-toolbar"
        >
            <!--MENU DESKTOP-->
            <v-app-bar-nav-icon @click=" drawer = !drawer " x-large
                                class="green--text burger-icon"></v-app-bar-nav-icon>
            <v-spacer></v-spacer>
            <v-btn flat color="light"
                   class="navigation"
                   v-for="tab in ongletsList"
                   :key="tab.id"
                   :to="tab.route"
                   v-text="tab.onglet">
                <!--                    <span>Sign Out</span>-->
            </v-btn>
            <v-spacer></v-spacer>
        </v-toolbar>

        <!--            <v-navigation-drawer app v-model="drawer" class="indigo">-->
        <!--                <p>test</p>-->
        <!--            </v-navigation-drawer>-->

        <!--        <v-layout row justify-center>-->

        <!--&lt;!&ndash;            MENU DESKTOP&ndash;&gt;-->
        <!--            <v-toolbar flat light color="white darken-1" class="hidden-xs-and-down">-->
        <!--                <v-spacer></v-spacer>-->
        <!--                <v-toolbar-items>-->
        <!--                    <v-btn-->
        <!--                        v-for="tab in ongletsList"-->
        <!--                        :key="tab.id"-->
        <!--                        :to="tab.route"-->
        <!--                        v-text="tab.onglet"-->
        <!--                        flat-->
        <!--                    ></v-btn>-->
        <!--                </v-toolbar-items>-->
        <!--                <v-spacer></v-spacer>-->
        <!--            </v-toolbar>-->


        <!--            MENU MOBILE-->
        <v-toolbar flat light color="white darken-3" class="hidden-sm-and-up">
            <v-spacer></v-spacer>
            <v-dialog v-model="drawer" fullscreen hide-overlay transition="dialog-bottom-transition">
                <v-app-bar-nav-icon dark slot="activator"></v-app-bar-nav-icon>
                <v-card>
                    <v-toolbar flat color="light darken-2">
                        <v-spacer></v-spacer>
                        <v-btn icon @click.native="drawer = !drawer">
                            <v-icon x-large>mdi-close</v-icon>
                        </v-btn>
                    </v-toolbar>

                    <router-link to="/"
                                 class="logo-mobile">
                        <v-img @click.native="drawer = !drawer"
                               alt="Groupe MO Logo" contain
                               src="/assets/logos/Groupe_MO.png"
                               transition="scale-transition" width="100"/>
                    </router-link>

                    <v-list>
                        <v-list-item-title>
                            <v-list-item-content>
                                <v-btn style="margin: 10px"
                                       flat color="light"
                                       @click.native="drawer = !drawer"
                                       v-for="tab in ongletsList"
                                       :key="tab.id"
                                       :to="tab.route"
                                       v-text="tab.onglet">
                                    <!--                    <span>Sign Out</span>-->
                                </v-btn>
                            </v-list-item-content>
                        </v-list-item-title>
                    </v-list>
                </v-card>
            </v-dialog>

        </v-toolbar>

        <!--        </v-layout>-->

        <!--        <v-app-bar shrink-on-scroll max-height="222">-->
        <!--            <v-container>-->
        <!--                <v-row no-gutters style="flex-wrap: wrap">-->
        <!--                    <v-col cols="2" style="min-width: 100px" class="flex-grow-0 flex-shrink-0">-->
        <!--                        <router-link to="/">-->
        <!--                            <v-img alt="Groupe MO Logo" class="shrink mr-2" contain src="/assets/logos/Groupe_MO.png" transition="scale-transition" width="150" />-->
        <!--                        </router-link>-->
        <!--                    </v-col>-->
        <!--                    <v-col cols="1" style="min-width: 100px; max-width: 100%" class="flex-grow-1 flex-shrink-0"> </v-col>-->
        <!--                    <v-col cols="2" style="min-width: 100px" class="flex-grow-0 flex-shrink-1">-->
        <!--                        <router-link to="/agences">-->
        <!--                            <v-img-->
        <!--                                alt="Localisation agences Groupe MO"-->
        <!--                                class="shrink mr-2"-->
        <!--                                contain-->
        <!--                                src="/assets/icons/meeting-point.svg"-->
        <!--                                transition="scale-transition"-->
        <!--                                width="130"-->
        <!--                            />-->
        <!--                        </router-link>-->
        <!--                    </v-col>-->
        <!--                </v-row>-->
        <!--            </v-container>-->

        <!--            <template v-slot:extension>-->
        <!--                <v-tabs>-->
        <!--                    <v-spacer></v-spacer>-->
        <!--                    <router-link class="navigation" v-for="tab in ongletsList" :key="tab.id" :to="tab.route">-->
        <!--                        <v-tab v-text="tab.onglet"> </v-tab>-->
        <!--                    </router-link>-->
        <!--                    <v-spacer></v-spacer>-->
        <!--                </v-tabs>-->
        <!--            </template>-->
        <!--        </v-app-bar>-->
    </v-app>
</template>

<script>
import {mapState} from 'vuex'
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: 'Header',
    data: () => ({
        //     ongletsList: {}
        drawer: false,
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
.header {
    max-height: 224px;
}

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

    :hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b !important;
        background-color: #00a12c2a;
        padding: 10px;
    }

    .btn-navigation {
        background-color: transparent;
    }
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

.logo-mobile{
    flex-wrap: wrap;
    justify-content: center;
}

@media (max-width: 640px) {
    .burger-icon {
        display: block;
    }

    .navigation {
        display: none;
    }
}

</style>
