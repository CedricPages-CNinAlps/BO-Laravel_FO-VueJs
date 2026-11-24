<template>
    <div id="nos-marques" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionMarques itemprop="brand"/>
        <SectionContent :idPage="idPage" position="center"/>
<!--        <SectionBanner v-if="preprod === 'https://www.preprod.groupe-demo.example'" style="background-color: #EEF1F1" />-->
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
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Nos marques'
        } else {
            document.title = 'Preprod Groupe Démo - Nos marques'
        }
        // document.title = 'Groupe Démo - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendues, commercialisées, distribuées au sein du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez nos marques de produits et promotions du moment dans notre catalogue de marques les plus demandées au sein des agences du Groupe Démo')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe Démo, Groupe-Démo, marques, nos marques, marques produits, marques promotions, catalogue marques, Marques Groupe Démo, Marques Groupe-Démo, Marques agence AMN, Marques agence AMS, AMN, AMS, Marques Groupe Démo Saint-Exemple 99120, Marques agence AMN Saint-Exemple 99120, Marques agence AMS Montsud 99730, Marques AMN Saint-Exemple 99120, Marques AMS Montsud 99730')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
        window.scrollTo(0, 0)
    },
}
</script>

<style lang="scss" scoped>

</style>
