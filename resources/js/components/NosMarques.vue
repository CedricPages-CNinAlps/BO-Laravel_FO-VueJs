<template>
    <div id="nos-marques" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionMarques itemprop="brand"/>
        <SectionContent :idPage="idPage" position="center"/>
<!--        <SectionBanner v-if="preprod === 'https://www.preprod.groupe-mo.fr'" style="background-color: #EEF1F1" />-->
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionMarques from "./sections/SectionMarques";
import SectionContent from "./sections/SectionContent";
import SectionBanner from "./sections/SectionBanner.vue";

export default {
    name: 'NosMarques',
    components: {
        SectionBanner,
        SectionContent,
        SectionMarques,
        SectionJumbotron,
    },
    data() {
        return {
            idPage: 3,
            preprod: process.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Nos marques'
        } else {
            document.title = 'Preprod Groupe MO - Nos marques'
        }
        // document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendues, commercialisées, distribuées au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez nos marques de produits et promotions du moment dans notre catalogue de marques les plus demandées au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, Groupe-MO, marques, nos marques, marques produits, marques promotions, catalogue marques, Marques Groupe MO, Marques Groupe-MO, Marques agence CMO, Marques agence DMO, Marques agence EMO, CMO, DMO, EMO, Marques Groupe MO Saint-Egrève 38120, Marques agence CMO Saint-Egrève 38120, Marques agence DMO Chambéry 73000, Marques agence EMO Sainte-Blandine 38110, Marques CMO Saint-Egrève 38120, Marques DMO Chambéry 73000, Marques EMO Sainte-Blandine 38110')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
    },
}
</script>

<style lang="scss" scoped>

</style>
