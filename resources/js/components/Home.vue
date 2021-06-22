<template>
    <v-app id="home">

        <v-container class="col-md-12">
            <Jumbotron
                v-for="jumbotron in jumbotronsList"
                :key="jumbotron.header_onglets_id === 1"
                :teams_id="jumbotron.header_onglets_id"
                :title="jumbotron.title"
                :content="jumbotron.content"
                :img="jumbotron.img"
                :alt="jumbotron.alt"
            ></Jumbotron>

        </v-container>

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
    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";

export default {
    name: "Home",
    Component: {
        Jumbotron
    },
    data: () => ({
        jumbotronsList: {},
    }),
    created() {
        axios.all([
            axios.get('http://127.0.0.1:8000/jumbotronsList'),
        ])
            .then(
                axios.spread((jumbotronsListResponse) => {
                    this.jumbotronsList = jumbotronsListResponse.data;
                })
            )
    },
}
</script>

<style scoped>

</style>
