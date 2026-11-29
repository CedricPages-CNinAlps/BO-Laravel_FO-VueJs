<template>
    <div id="catalogue" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage" :sur-titre="$texte('catalogue.sur')"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionProduits id="catalogue" itemprop="makesOffer" :brandParamSelectValue="brandParamSelectValue" :categoryParamSelectValue="categoryParamSelectValue"/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionProduits from "./sections/SectionProduits";
import SectionContent from "./sections/SectionContent";
import store from "../stores/app";

export default {
    name: 'Catalogue',
    components: {SectionContent, SectionProduits, SectionJumbotron},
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
        window.scrollTo(0, document.getElementById('catalogue'))
    },
}
</script>

<style lang="scss" scoped>
</style>
