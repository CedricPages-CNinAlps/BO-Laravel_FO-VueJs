<template>
    <div id="nos-marques" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionMarques itemprop="brand"/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionMarques from "./sections/SectionMarques";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'NosMarques',
    components: {
        SectionContent,
        SectionMarques,
        SectionJumbotron,
    },
    data: () => ({
        idPage: 3,
    }),
    created() {
        document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendu au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouver nos marques de produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, marques, nos marques, marques produits, marques promotions, catalogue marques')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
    },
}
</script>

<style lang="scss" scoped>

</style>
