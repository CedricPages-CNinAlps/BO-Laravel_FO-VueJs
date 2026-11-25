<template>
    <div id="home">
        <HeroAccueil/>
        <BandeauServices/>
        <SectionActivity id="services"/>
        <SectionCategoriesProducts/>
        <SectionContent :idPage="idPage" position="top"/>
        <BlocCounter compact/>
        <SectionAgency/>
        <SectionSlider :limit="true"/>
        <BlocCatalogue/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionSliderBrands :limit="true"/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionArticles :limit="true"/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
        <BlocAppel/>
    </div>
</template>

<script>
import HeroAccueil from "./subcomponents/HeroAccueil";
import BandeauServices from "./subcomponents/BandeauServices";
import BlocCounter from "./subcomponents/BlocCounter";
import BlocAppel from "./subcomponents/BlocAppel";
import SectionAgency from "./sections/SectionAgency";
import SectionArticles from "./sections/SectionArticles";
import SectionContent from "./sections/SectionContent";
import SectionSlider from "./sections/SectionSlider";
import SectionActivity from "./sections/SectionActivity";
import SectionSliderBrands from "./sections/SectionSliderBrands";
import SectionCategoriesProducts from "./sections/SectionCategoriesProducts";
import BlocCatalogue from "./subcomponents/BlocCatalogue.vue";

export default {
    name: 'Home',
    components: {
        HeroAccueil,
        BandeauServices,
        BlocCounter,
        BlocAppel,
        BlocCatalogue,
        SectionCategoriesProducts,
        SectionSliderBrands,
        SectionSlider,
        SectionContent,
        SectionArticles,
        SectionAgency,
        SectionActivity,
    },
    data() {
        return {
            idPage: 1,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Accueil'
        } else {
            document.title = 'Preprod Groupe MO - Accueil'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Accueil Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retrouvez nos produits d\'outillage et matériel pour les professionnels du BTP, nos agences CMO DMO sur la région Auvergne-Rhône-Alpes, notre actualité, notre histoire,  et comment nous contacter pour venir prendre un café !')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Accueil, Groupe MO, Agence CMO, Agence DMO, Groupe-MO, Agence-CMO, Agence-DMO, CMO, DMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, CMO Saint-Egrève 38120, DMO Chambéry 73000')
    }
}
</script>
