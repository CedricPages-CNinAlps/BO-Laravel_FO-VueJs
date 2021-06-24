<template>
    <v-app id="home">
        <h1 class="text-h1 active mb-1 py-16 transition-swing"
        >Home page {{ header }}</h1>

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content" />

        <v-container class="col-md-8">
            <h1 class="text-h1 active mb-1 py-16 transition-swing"
            >Home page</h1>
            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>
        </v-container>

        <LightJumbotron sub-title="Nos derniers activités"/>

    </v-app>
</template>

<script>

import Jumbotron from "./subcomponents/Jumbotron";
import LightJumbotron from "./subcomponents/LightJumbotron";

export default {
    name: "Home",
    components: {Jumbotron, LightJumbotron},
    // props:{
    //     jumbotronsList: Object,
    // },
    // data: () => ({
    //     idPage: 1,
    // }),
    // created() {
    //     this.jumbotronsList = appels()
    // },
    data: () => ({
        header: this.$store.state.toto,
        idPage: 1,
        jumbotronsList: {},
    }),
    created() {
        axios.all([
            axios.get('http://127.0.0.1:8000/jumbotronsList'),
        ])
            .then(
                axios.spread((
                    jumbotronsListResponse,
                ) => {
                    this.jumbotronsList = jumbotronsListResponse.data;
                })
            )
    },
}
</script>

<style lang="scss" scoped>

</style>
