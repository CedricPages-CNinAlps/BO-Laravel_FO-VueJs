<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionSubTitle Title="3 agences à votre service"/>
        <SectionAgency/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionTitre2Separation subTitle="Les produits du moment"/>
        <Slider class="slider" :products="sliderProductsLimit"/>
        <v-container>
            <LightJumbotronBlue sub-title="Le groupe MO"/>
        </v-container>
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
    </div>
</template>

<script>
// import BlocArticleSynthese from './subcomponents/BlocArticleSynthese'
import LightJumbotron from './subcomponents/LightJumbotron'
import Slider from './subcomponents/Slider'
import store from "../stores/app";
import SectionSubTitle from "./sections/SectionSubTitle";
import LightJumbotronBlue from './subcomponents/LightJumbotronBlue'
import SectionAgency from "./sections/SectionAgency";
import SectionArticles from "./sections/SectionArticles";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";
import SectionTitre2Separation from "./sections/SectionTitre2Separation";

let title = ''
let meta = []

export default {
    name: 'Home',
    components: {
        SectionTitre2Separation,
        SectionContent,
        SectionJumbotron,
        SectionArticles,
        SectionAgency,
        SectionSubTitle,
        Slider,
        LightJumbotron,
        LightJumbotronBlue
    },
    data: () => ({
        idPage: 1,
        limitSlider: 6,
        limitArticle: 3,
    }),
    // metaInfo: {
    //     title: 'Accueil',
    //     titleTemplate: 'Groupe MO - %s',
    //     meta: [
    //         {name: 'title', content: 'Test Accueil Groupe MO'},
    //         {name: 'description',content: 'Test Bienvenue sur le site du Groupe MO, retouvez notre histoire, nos meilleurs produits et offres, notre actualité, nous agences sur la région Auvergne-Rhône-Aples et comment nous contacter pour prendre un café avec nous.'
    //         },
    //         {name: 'keywords', content: 'Test Accueil, Groupe MO, Agence CMO'}
    //     ],
    // },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        articlesList() {
            return store.getters['content/articlesList']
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
