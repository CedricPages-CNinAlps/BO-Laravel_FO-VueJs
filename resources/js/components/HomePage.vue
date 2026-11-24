<template>
    <div id="home">
        <SectionJumbotron :idPage="idPage"/>
        <SectionCategoriesProducts/>
        <SectionAgency/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionSlider :limit="true" style="background-color: #EEF1F1"/>
        <BlocCatalogue />
        <SectionActivity/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionSliderBrands :limit="true" style="background-color: #EEF1F1"/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionArticles :limit="true"/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
        <!--        <SectionBanner v-if="preprod === 'https://www.preprod.groupe-demo.example'" style="background-color: #EEF1F1" />-->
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
import SectionBanner from "./sections/SectionBanner.vue";
import BlocCatalogue from "./subcomponents/BlocCatalogue.vue";

export default {
    name: 'Home',
    components: {
        BlocCatalogue,
        SectionBanner,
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
    },
    data() {
        return {
            idPage: 1,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Accueil'
        } else {
            document.title = 'Preprod Groupe Démo - Accueil'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Accueil Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe Démo, retrouvez nos produits d\'outillage et matériel pour les professionnels du BTP, nos agences AMN AMS sur la région Région Démo, notre actualité, notre histoire,  et comment nous contacter pour venir prendre un café !')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe Démo, Agence AMN, Agence AMS, Groupe-Démo, Agence-AMN, Agence-AMS, AMN, AMS, Groupe Démo Saint-Exemple 99120, Groupe-Démo Saint-Exemple 99120, Agence AMN Saint-Exemple 99120, Agence AMS Montsud 99730, AMN Saint-Exemple 99120, AMS Montsud 99730')
    }
}
</script>

<style lang="scss" scoped>
</style>
