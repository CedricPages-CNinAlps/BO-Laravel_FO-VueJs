<template>
    <div id="actualite">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionArticles/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionArticles from "./sections/SectionArticles";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'Actualite',
    components: {SectionContent, SectionArticles, SectionJumbotron},
    data() {
        return {
            idPage: 5,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        // document.title = 'Groupe Démo - Notre actualité'
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Notre actualité'
        } else {
            document.title = 'Preprod Groupe Démo - Notre actualité'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Actualité du Groupe Démo et de ses agences AMN AMS')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez l\'actualité du Groupe Démo et de ses agences AMN AMS sur cette page')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Actualité Groupe Démo, Actualité Groupe-Démo, Actualité agence AMN, Actualité agence AMS, Actualité Groupe Démo Saint-Exemple 99120, Actualité Groupe-Démo Saint-Exemple 99120, Actualité agence AMN Saint-Exemple 99120, Actualité agence AMS Montsud 99730, Actualité AMN Saint-Exemple 99120, Actualité AMS Montsud 99730')
        window.scrollTo(0, 0)
    }
}
</script>

<style lang="scss" scoped>
</style>
