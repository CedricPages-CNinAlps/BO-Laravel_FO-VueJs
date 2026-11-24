<template>
    <div id="catalogue" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionProduits id="catalogue" itemprop="makesOffer" :brandParamSelectValue="brandParamSelectValue" :categoryParamSelectValue="categoryParamSelectValue"/>
        <SectionContent :idPage="idPage" position="center"/>
<!--        <SectionBanner v-if="preprod === 'https://www.preprod.groupe-demo.example'" style="background-color: #EEF1F1" />-->
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionProduits from "./sections/SectionProduits";
import SectionContent from "./sections/SectionContent";
import store from "../stores/app";
import SectionBanner from "./sections/SectionBanner.vue";

export default {
    name: 'Catalogue',
    components: {SectionBanner, SectionContent, SectionProduits, SectionJumbotron},
    data() {
        return {
            idPage: 4,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    props: {
        brandParamSelectValue: {type: String, default: null},
        categoryParamSelectValue: {type: String, default: null}
    },
    // computed: {
    //     productsList() {
    //         return store.getters['content/productsList']
    //     },
    // },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Catalogue'
        } else {
            document.title = 'Preprod Groupe Démo - Catalogue'
        }
        // document.title = 'Groupe Démo - Catalogue'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences AMN AMS du Groupe Démo')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe Démo, Groupe-Démo, catalogue, produits, catalogue produits, nos produits, promotions, catalogue promotion, Produits Groupe Démo, Produits Groupe-Démo, Produits agence AMN, Produits agence AMS, AMN, AMS, Produits Groupe Démo Saint-Exemple 99120, Produits Groupe-Démo Saint-Exemple 99120, Produits agence AMN Saint-Exemple 99120, Produits agence AMS Montsud 99730, Produits AMN Saint-Exemple 99120, Produits AMS Montsud 99730')
        window.scrollTo(0, document.getElementById('catalogue'))
    },
}
</script>

<style lang="scss" scoped>
</style>
