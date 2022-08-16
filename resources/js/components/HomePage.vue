<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage"/>
        <SectionCategoriesProducts/>
        <SectionAgency/>
<!--        <v-container style="background-color: orangered">-->
<!--            <h2>Test insert video code brut</h2>-->
<!--            <h3>Vidéo Youtube</h3>-->
<!--            <div class="youtube_player mx-auto" embedType="video" videoID="zj4-YBADgfs" width="560" height="315" theme="light" rel="0"-->
<!--                 controls="1" showinfo="1" autoplay="0" mute="0" loop="0" loading="0"></div>-->
<!--            <h3>Vidéo Dailymotion</h3>-->
<!--            <div class="dailymotion_player mx-auto" videoID="x7z47li" width="560" height="315" showinfo="1" autoplay="0" embedType="video"></div>-->
<!--            <h2>Fin test résultat OK !</h2>-->
<!--        </v-container>-->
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
        preprod: process.env.MIX_APP_URL,
    }),
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Accueil'
        } else {
            document.title = 'Preprod Groupe MO - Accueil'
        }
        // document.title = 'Groupe MO - Accueil'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Accueil Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retrouvez nos produits d\'outillage et matériel pour les professionnels du BTP, nos agences CMO DMO EMO sur la région Auvergne-Rhône-Alpes, notre actualité, notre histoire,  et comment nous contacter pour venir prendre un café !')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe MO, Agence CMO, Agence DMO, Agence EMO, Groupe-MO, Agence-CMO, Agence-DMO, Agence-EMO, CMO, DMO, EMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, Agence EMO Sainte-Blandine 38110, CMO Saint-Egrève 38120, DMO Chambéry 73000, EMO Sainte-Blandine 38110')
    }
}
</script>

<style lang="scss" scoped>
</style>
