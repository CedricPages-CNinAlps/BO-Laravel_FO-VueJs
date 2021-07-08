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

        <BlocContent />

        <v-container class="section-articles">

            <BlocArticleSynthese
                v-for="article in articlesList"
                :key="article.id"
                :title="article.name"
                :abstract="article.abstract"
                :content="article.content"
                :img="article.img"
                :alt="article.alt"
                :id="article.id"
                :url-s-e-o="article.urlSEO"
            />
        </v-container>

    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";
import {mapState} from "vuex";
import BlocArticleSynthese from "./subcomponents/BlocArticleSynthese";
import BlocText from "./subcomponents/BlocContent";

export default {
    name: "Actualite",
    components: {BlocContent, BlocArticleSynthese, Jumbotron},
    data: () => ({
        idPage: 3,
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList');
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
