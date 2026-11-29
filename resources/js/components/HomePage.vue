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
    }
}
</script>
