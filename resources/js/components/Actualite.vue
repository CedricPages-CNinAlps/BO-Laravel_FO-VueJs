<template>
    <v-app id="actualite">

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

<!--        <v-container class="col-md-8">-->
<!--            <h1 class="text-h1 active mb-1 py-16 transition-swing"-->
<!--            >Notre actualité</h1>-->
<!--            <v-card class="card">-->
<!--                <v-card-title class="card-header">Example Component</v-card-title>-->

<!--                <v-card-text class="card-body">-->
<!--                    I'm an example component test.-->
<!--                </v-card-text>-->
<!--            </v-card>-->
<!--        </v-container>-->

        <v-container class="section-articles">

            <BlocArticleSynthese
                v-for="article in articlesList"
                :key="article.id"
                :title="article.name"
                :abstract="article.abstract"
                :img="article.img"
                :alt="article.alt"
            />
        </v-container>

    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";
import {mapState} from "vuex";
import BlocArticleSynthese from "./subcomponents/BlocArticleSynthese";

export default {
    name: "Actualite",
    components: {BlocArticleSynthese, Jumbotron},
    data: () => ({
        idPage: 3,
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList'),
            this.$store.dispatch('loadArticlesList')
    },
    computed: {
        ...mapState([
            'jumbotronsList',
            'articlesList'
        ])
    }
}
</script>

<style lang="scss" scoped>
.section-articles{
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}
</style>
