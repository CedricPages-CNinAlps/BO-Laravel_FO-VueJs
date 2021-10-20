<template>
    <v-app id="home">

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

        <Slider
            class="slider"
            :products="sliderProductsLimit"
        />

        <BlocContent
            v-for="content in contentsList"
            :key="content.titre_h2"
            v-if="content.header_onglets_id === idPage && content.position === 'top'"
            :content="content.content"
            :title="content.titre_h2"/>

        <LightJumbotron sub-title="Nos derniers actualité"/>

        <v-container class="section-articles">
            <BlocArticleSynthese
                v-for="article in sliderArticlesLimit"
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

        <BlocContent
            v-for="content in contentsList"
            :key="content.titre_h2"
            v-if="content.header_onglets_id === idPage && content.position === 'center'"
            :content="content.content"
            :title="content.titre_h2"/>

        <BlocContent
            v-for="content in contentsList"
            :key="content.titre_h2"
            v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
            :content="content.content"
            :title="content.titre_h2"/>

    </v-app>
</template>

<script>

import Jumbotron from "./subcomponents/Jumbotron";
import LightJumbotron from "./subcomponents/LightJumbotron";
import {mapState} from 'vuex'
import BlocContent from "./subcomponents/BlocContent";
import Slider from "./subcomponents/Slider";
import BlocArticleSynthese from "./subcomponents/BlocArticleSynthese";

export default {
    name: "Home",
    components: {Slider, BlocContent, Jumbotron, LightJumbotron, BlocArticleSynthese},
    data: () => ({
        idPage: 1,
        limitSlider: 4,
        limitArticle: 3,
    }),
    // beforeCreate() {
    //     this.$store.dispatch('loadJumbotronsList');
    //     this.$store.dispatch('loadContentsList');
    //     this.$store.dispatch('loadArticlesList');
    //     this.$store.dispatch('loadProductsList');
    // },
    computed: {
        ...mapState([
            'jumbotronsList',
            'contentsList',
            'articlesList',
            'productsList'
        ]),
        sliderProductsLimit(){
            return this.limitSlider ? this.productsList.slice(0,this.limitSlider) : this.productsList
        },
        sliderArticlesLimit(){
            return this.limitArticle ? this.articlesList.slice(0,this.limitArticle) : this.articlesList
        },
    },
    mounted() {
        // this.$matomo && this.$matomo.trackPageView(this.name);
        // let matomoScript = document.createElement('script')
        // matomoScript.setAttribute('src', 'vue-matomo/dist/vue-matomo.js')
        // document.head.appendChild(matomoScript)
    },
}

</script>

<style lang="scss" scoped>

.section-articles {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}

.slider{
    padding-bottom: 40px;
}

</style>
