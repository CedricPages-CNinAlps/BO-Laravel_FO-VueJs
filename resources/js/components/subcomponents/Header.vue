<template>
    <v-app class="header">
        <v-app-bar
            shrink-on-scroll
            max-height="222">

            <v-container>
                <v-row
                    no-gutters
                    style="flex-wrap: wrap"
                >
                    <v-col
                        cols="2"
                        style="min-width: 100px;"
                        class="flex-grow-0 flex-shrink-0"
                    >
                        <router-link to="/">
                            <v-img
                                alt="Groupe MO Logo"
                                class="shrink mr-2"
                                contain
                                src="/assets/logos/Groupe_MO.png"
                                transition="scale-transition"
                                width="150"
                            />
                        </router-link>
                    </v-col>
                    <v-col
                        cols="1"
                        style="min-width: 100px; max-width: 100%;"
                        class="flex-grow-1 flex-shrink-0"
                    >
                    </v-col>
                    <v-col
                        cols="2"
                        style="min-width: 100px;"
                        class="flex-grow-0 flex-shrink-1"
                    >
                        <router-link to="/agences">
                            <v-img
                                alt="Localisation agences Groupe MO"
                                class="shrink mr-2"
                                contain
                                src="/assets/icons/meeting-point.svg"
                                transition="scale-transition"
                                width="130"
                            />
                        </router-link>
                    </v-col>
                </v-row>
            </v-container>

            <template v-slot:extension>
                <v-tabs>
                    <v-spacer></v-spacer>
                    <router-link class="navigation"
                                 v-for="tab in ongletsList"
                                 :key="tab.id"
                                 :to="tab.route">
                        <v-tab
                            v-text="tab.onglet">
                        </v-tab>
                    </router-link>
                    <v-spacer></v-spacer>
                </v-tabs>
            </template>
        </v-app-bar>
    </v-app>
</template>

<script>

import {mapState} from "vuex";

export default {
    name: "Header",
    // data: () => ({
    //     ongletsList: {}
    // }),
    mounted() {
        this.$store.dispatch('loadOngletsList')
    },
    computed: {
        ...mapState([
            'ongletsList'
        ])
    }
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
    width: 120px;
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
        color: #11A84B !important;
        background-color: #00A12C2A;
        padding: 10px;
    }

    .btn-navigation {
        background-color: transparent;
    }
}
</style>
