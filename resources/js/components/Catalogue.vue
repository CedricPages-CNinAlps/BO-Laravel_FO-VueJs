<template>
    <div id="catalogue" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionProduits itemprop="makesOffer" :brandParamSelectValue="brandParamSelectValue" :categoryParamSelectValue="categoryParamSelectValue"/>
        <SectionContent :idPage="idPage" position="center"/>
<!--        <SectionBanner v-if="preprod === 'https://www.preprod.groupe-mo.fr'" style="background-color: #EEF1F1" />-->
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
            preprod: process.env.MIX_APP_URL,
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
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Catalogue'
        } else {
            document.title = 'Preprod Groupe MO - Catalogue'
        }
        // document.title = 'Groupe MO - Catalogue'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences CMO DMO EMO du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, Groupe-MO, catalogue, produits, catalogue produits, nos produits, promotions, catalogue promotion, Produits Groupe MO, Produits Groupe-MO, Produits agence CMO, Produits agence DMO, Produits agence EMO, CMO, DMO, EMO, Produits Groupe MO Saint-Egrève 38120, Produits Groupe-MO Saint-Egrève 38120, Produits agence CMO Saint-Egrève 38120, Produits agence DMO Chambéry 73000, Produits agence EMO Sainte-Blandine 38110, Produits CMO Saint-Egrève 38120, Produits DMO Chambéry 73000, Produits EMO Sainte-Blandine 38110')
    },
}
</script>

<style lang="scss" scoped>
</style>
