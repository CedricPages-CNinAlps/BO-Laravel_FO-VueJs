<template>
    <div id="catalogue" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionProduits itemprop="makesOffer" :brandParamSelectValue="brandParamSelectValue" :categoryParamSelectValue="categoryParamSelectValue"/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionProduits from "./sections/SectionProduits";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'Catalogue',
    components: {SectionContent, SectionProduits, SectionJumbotron},
    data: () => ({
        idPage: 4,
    }),
    props: {
        brandParamSelectValue: {type: String, default: null},
        categoryParamSelectValue: {type: String, default: null}
    },
    created() {
        document.title = 'Groupe MO - Catalogue'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouver nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, catalogue, produits, catalogue produits, promotions, catalogue promotion')
    },
}
</script>

<style lang="scss" scoped>
</style>
