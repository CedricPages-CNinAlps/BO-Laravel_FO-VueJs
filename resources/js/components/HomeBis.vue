<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionSliderBrands :limit="true"/>
        <SectionContent :idPage="idPage" position="center"/>
        <!--        <SectionTitre2Separation subTitle="Les produits du moment"/>-->
        <SectionSubTitle Title="3 agences à votre service"/>
        <SectionAgency/>
        <SectionSlider :limit="true"/>
        <v-container>
            <LightJumbotronBlue sub-title="Le groupe MO"/>
        </v-container>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionArticles :limit="true"/>
    </div>
</template>

<script>
import SectionSubTitle from "./sections/SectionSubTitle";
import LightJumbotronBlue from './subcomponents/LightJumbotronBlue'
import SectionAgency from "./sections/SectionAgency";
import SectionArticles from "./sections/SectionArticles";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";
import SectionTitre2Separation from "./sections/SectionTitre2Separation";
import SectionSlider from "./sections/SectionSlider";
import store from "../stores/app";
import SectionSliderBrands from "./sections/SectionSliderBrands";

export default {
    name: 'Home',
    components: {
        SectionSliderBrands,
        SectionSlider,
        SectionTitre2Separation,
        SectionContent,
        SectionJumbotron,
        SectionArticles,
        SectionAgency,
        SectionSubTitle,
        LightJumbotronBlue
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
