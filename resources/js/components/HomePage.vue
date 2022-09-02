<template>
    <div id="home">
        <SearchModule v-if="preprod === 'https://www.preprod.groupe-mo.fr'" style="background-color: orange"/>
        <SectionJumbotron :idPage="idPage" />
        <SectionCategoriesProducts />
        <SectionAgency />
        <SectionButtonRecrutment />
        <SectionContent :idPage="idPage" position="top" />
        <SectionSlider :limit="true" style="background-color: #EEF1F1" />
        <SectionActivity />
        <SectionContent :idPage="idPage" position="center" />
        <SectionSliderBrands :limit="true" style="background-color: #EEF1F1" />
        <SectionContent :idPage="idPage" position="bottom" />
        <SectionArticles :limit="true" />
        <SectionContent :idPage="idPage" position="bottom-2" />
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
import SectionSliderBrands from "./sections/SectionSliderBrands";
import BlocCategoriesHome from "./subcomponents/BlocCategoriesHome";
import SectionCategoriesProducts from "./sections/SectionCategoriesProducts";
import SectionButtonRecrutment from "./sections/SectionButtonRecrutment";
import SearchModule from "./sections/SearchModule";

export default {
    name: 'Home',
    components: {
        SearchModule,
        SectionCategoriesProducts,
        BlocCategoriesHome,
        SectionSliderBrands,
        SectionSlider,
        SectionContent,
        SectionJumbotron,
        SectionArticles,
        SectionAgency,
        SectionSubTitle,
        SectionActivity,
        SectionButtonRecrutment
    },
    data() {
        return {
            idPage: 1,
            preprod: process.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Accueil'
        } else {
            document.title = 'Preprod Groupe MO - Accueil'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Accueil Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retrouvez nos produits d\'outillage et matériel pour les professionnels du BTP, nos agences CMO DMO EMO sur la région Auvergne-Rhône-Alpes, notre actualité, notre histoire,  et comment nous contacter pour venir prendre un café !')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe MO, Agence CMO, Agence DMO, Agence EMO, Groupe-MO, Agence-CMO, Agence-DMO, Agence-EMO, CMO, DMO, EMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, Agence EMO Sainte-Blandine 38110, CMO Saint-Egrève 38120, DMO Chambéry 73000, EMO Sainte-Blandine 38110')
    }
}
</script>

<style lang="scss" scoped>
</style>
