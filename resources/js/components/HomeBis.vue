<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionSubTitle Title="3 agences à votre service"/>
        <SectionAgency/>
        <SectionContent :idPage="idPage" position="center"/>
        <LightJumbotronGreen sub-title="Les produits du moment"/>
        <V-container>
            <Slider class="slider" :products="sliderProductsLimit"/>
            <LightJumbotronBlue sub-title="Le groupe MO"/>
            <SectionContent :idPage="idPage" position="bottom"/>
            <LightJumbotron sub-title="Nos dernières actualité"/>
            <SectionArticles/>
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
import Slider from './subcomponents/Slider'
// import BlocArticleSynthese from './subcomponents/BlocArticleSynthese'
import store from "../stores/app";
import SectionSubTitle from "./sections/SectionSubTitle";
import LightJumbotronGreen from './subcomponents/LightJumbotronGreen'
import LightJumbotronBlue from './subcomponents/LightJumbotronBlue'
import SectionAgency from "./sections/SectionAgency";
import SectionArticles from "./sections/SectionArticles";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'Home',
    components: {
        SectionContent,
        SectionJumbotron,
        SectionArticles,
        SectionAgency,
        SectionSubTitle, Slider, LightJumbotron, LightJumbotronGreen, LightJumbotronBlue
    },
    data: () => ({
        idPage: 1,
        limitSlider: 6,
        limitArticle: 3,
    }),
    computed: {
        productsList() {
            return store.getters['content/productsList']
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
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe MO, Agence CMO')
    }
}
</script>

<style lang="scss" scoped>
</style>
