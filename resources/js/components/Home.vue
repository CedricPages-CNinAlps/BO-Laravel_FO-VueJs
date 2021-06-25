<template>
    <v-app id="home">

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

            <BlocAgence v-for="agence in agencesList"
                        :key="agence.id"
                        :agencyLocalisation="agence.name"
                        :agencyImg="agence.logo"
                        :agencyAlt="agence.alt"/>

        </v-container>

        <LightJumbotron sub-title="Nos derniers activités"/>

    </v-app>
</template>

<script>

import Jumbotron from "./subcomponents/Jumbotron";
import LightJumbotron from "./subcomponents/LightJumbotron";
import {mapState} from 'vuex'

export default {
    name: "Home",
    components: {Jumbotron, LightJumbotron},
    data: () => ({
        idPage: 1,
    }),
    mounted () {
        this.$store.dispatch('loadJumbotronsList')
    },
    computed: {
        ...mapState([
            'jumbotronsList',
        ])
    }
}
</script>

<style lang="scss" scoped>

</style>
