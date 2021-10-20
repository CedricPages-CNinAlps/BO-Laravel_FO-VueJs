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

        <v-container class="section-articles">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"/>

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
import BlocContent from "./subcomponents/BlocContent";

export default {
    name: "Actualite",
    components: {BlocContent, BlocArticleSynthese, Jumbotron},
    data: () => ({
        idPage: 4,
    }),
    computed: {
        ...mapState([
            'jumbotronsList',
            'articlesList',
            'contentsList',
        ])
    },
    mounted() {
        this.$matomo && this.$matomo.trackPageView(this.name);
        // let matomoScript = document.createElement('script')
        // matomoScript.setAttribute('src', 'vue-matomo/dist/vue-matomo.js')
        // document.head.appendChild(matomoScript)
    },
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
