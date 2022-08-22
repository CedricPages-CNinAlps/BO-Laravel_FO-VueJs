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
            preprod: process.env.MIX_APP_URL,
        }
    },
    created() {
        // document.title = 'Groupe MO - Notre actualité'
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Notre actualité'
        } else {
            document.title = 'Preprod Groupe MO - Notre actualité'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Actualité du Groupe MO et de ses agences CMO DMO EMO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez l\'actualité du Groupe MO et de ses agences CMO DMO EMO sur cette page')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Actualité Groupe MO, Actualité Groupe-MO, Actualité agence CMO, Actualité agence DMO, Actualité agence EMO, Actualité Groupe MO Saint-Egrève 38120, Actualité Groupe-MO Saint-Egrève 38120, Actualité agence CMO Saint-Egrève 38120, Actualité agence DMO Chambéry 73000, Actualité agence EMO Sainte-Blandine 38110, Actualité CMO Saint-Egrève 38120, Actualité DMO Chambéry 73000, Actualité EMO Sainte-Blandine 38110')
    }
}
</script>

<style lang="scss" scoped>
</style>
