<template>
    <v-app id="actualite">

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
            >Notre actualité</h1>
            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>
        </v-container>
    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";
import {mapState} from "vuex";

export default {
    name: "Actualite",
    components: {Jumbotron},
    data: () => ({
        idPage: 3,
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList')
    },
    computed: {
        ...mapState([
            'jumbotronsList'
        ])
    }
}
</script>

<style scoped>

</style>
