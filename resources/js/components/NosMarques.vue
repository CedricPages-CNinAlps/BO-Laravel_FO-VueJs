<template>
    <div id="nos-marques" itemscope itemtype="https://schema.org/Organization">
        <SectionJumbotron :idPage="idPage" :sur-titre="$texte('marques.sur')"/>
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
    data() {
        return {
            idPage: 3,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
        window.scrollTo(0, 0)
    },
}
</script>

<style lang="scss" scoped>

</style>
