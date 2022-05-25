<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage"/>
        <SectionCategoriesProducts />
        <SectionAgency/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionSlider :limit="true" style="background-color: #EEF1F1"/>
        <SectionActivity/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionSliderBrands :limit="true" style="background-color: #EEF1F1"/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionArticles :limit="true"/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
    </div>
</template>

<script>
import SectionSubTitle from "./sections/SectionSubTitle";
import SectionAgency from "./sections/SectionAgency";
import SectionArticles from "./sections/SectionArticles";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";
import SectionSlider from "./sections/SectionSlider";
import SectionActivity from "./sections/SectionActivity";
import store from "../stores/app";
import SectionSliderBrands from "./sections/SectionSliderBrands";
import BlocCategoriesHome from "./subcomponents/BlocCategoriesHome";
import SectionCategoriesProducts from "./sections/SectionCategoriesProducts";

export default {
    name: 'Home',
    components: {
        SectionCategoriesProducts,
        BlocCategoriesHome,
        SectionSliderBrands,
        SectionSlider,
        SectionContent,
        SectionJumbotron,
        SectionArticles,
        SectionAgency,
        SectionSubTitle,
        SectionActivity
    },
    data: () => ({
        idPage: 1,
    }),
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
