<template>
    <div id="actualite">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <SectionContent :idPage="idPage" position="top"/>
            <SectionArticles/>
            <SectionContent :idPage="idPage" position="center"/>
            <SectionContent :idPage="idPage" position="bottom"/>
        </v-container>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionArticles from "./sections/SectionArticles";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'Actualite',
    components: {SectionContent, SectionArticles, SectionJumbotron},
    data: () => ({
        idPage: 5,
    }),
    created() {
        document.title = 'Groupe MO - Notre actualité'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Actualité du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez l\'actualité du Groupe MO et de ses agences sur cette page')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Actualité Groupe MO, Actualité agence CMO, Actualité agence DMO, Actualité agence EMO')
    }
}
</script>

<style lang="scss" scoped>
</style>
