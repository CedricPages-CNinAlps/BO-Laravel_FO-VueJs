<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage" />
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionSubTitle Title="3 agences à votre service" />
            <SectionAgency />
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <LightJumbotronGreen sub-title="Les produits du moment"/>
            <Slider class="slider" :products="sliderProductsLimit"/>
            <LightJumbotronBlue sub-title="Le groupe MO"/>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <LightJumbotron sub-title="Nos derniers actualité"/>
            <SectionArticles />
<!--            <div class="section-articles">-->
<!--                <BlocArticleSynthese-->
<!--                    v-for="article in sliderArticlesLimit"-->
<!--                    :key="article.id"-->
<!--                    :article="article"-->
<!--                />-->
<!--            </div>-->
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import BlocContent from './subcomponents/BlocContent'
import Slider from './subcomponents/Slider'
// import BlocArticleSynthese from './subcomponents/BlocArticleSynthese'
import store from "../stores/app";
import SectionSubTitle from "./sections/SectionSubTitle";
import LightJumbotronGreen from './subcomponents/LightJumbotronGreen'
import LightJumbotronBlue from './subcomponents/LightJumbotronBlue'
import SectionAgency from "./sections/SectionAgency";
import SectionArticles from "./sections/SectionArticles";
import SectionJumbotron from "./sections/SectionJumbotron";

export default {
    name: 'Home',
    components: {
        SectionJumbotron,
        SectionArticles,
        SectionAgency,
        SectionSubTitle, Slider, BlocContent, LightJumbotron, LightJumbotronGreen, LightJumbotronBlue},
    data: () => ({
        idPage: 1,
        limitSlider: 6,
        limitArticle: 3,
    }),
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        sliderProductsLimit() {
            return this.limitSlider ? this.productsList.slice(0, this.limitSlider) : this.productsList
        },
        sliderArticlesLimit() {
            return this.limitArticle ? this.articlesList.slice(0, this.limitArticle) : this.articlesList
        },
    },
    created() {
        document.title = 'Groupe MO - Accueil'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Accueil Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retouvez notre histoire, nos meilleurs produits et offres, notre actualité, nous agences sur la région Auvergne-Rhône-Aples et comment nous contacter pour prendre un café avec nous.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe MO')
    }
}
</script>

<style lang="scss" scoped>
</style>
