<template>
    <div id="actualite">
        <SectionJumbotron :idPage="idPage" :sur-titre="$texte('actualites.sur')"/>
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
        window.scrollTo(0, 0)
    }
}
</script>

<style lang="scss" scoped>
</style>
