<template>
    <div class="header">

        <v-container>
            <v-row no-gutters style="flex-wrap: wrap; justify-content: center">
                <!--                <v-col style="min-width: 120px" class="flex-grow-0 flex-shrink-0">-->
                <router-link to="/">
                    <v-img alt="Groupe MO Logo" class="shrink logo-groupe" contain src="/assets/logos/Groupe_MO.png"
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
        <v-toolbar flat light color="white darken-3" class="hidden-sm-and-up" style="max-width: 370px !important" >
            <v-dialog v-model="drawer" fullscreen hide-overlay transition="dialog-bottom-transition" style="max-width: 370px !important" >
                <v-app-bar-nav-icon dark slot="activator"></v-app-bar-nav-icon>
                <v-card style="max-width: 370px !important">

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

                    <router-link to="/"
                                 class="logo-mobile">
                        <v-img @click.native="drawer = !drawer"
                               alt="Groupe MO Logo" contain
                               src="/assets/logos/Groupe_MO.png"
                               transition="scale-transition" width="100"/>
                    </router-link>

                    <v-list>
                        <v-list-item-title style="max-width: 370px !important">
                            <v-list-item-content>
                                <v-btn style="margin: 10px"
                                       flat color="light"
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

<<<<<<< HEAD

.logo-groupe{
    width: 200px;
}

=======
>>>>>>> main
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

<<<<<<< HEAD
@media (max-width: 1315px) {
=======
.logo-mobile{
    flex-wrap: wrap;
    justify-content: center;
}

@media (max-width: 640px) {
>>>>>>> main
    .burger-icon {
        display: block;
    }

    .navigation {
        display: none;
    }

    .logo-groupe{
        width: 150px;
    }
}

</style>
