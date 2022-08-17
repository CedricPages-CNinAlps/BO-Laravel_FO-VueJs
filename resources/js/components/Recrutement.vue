<template>
    <div id="recrutment" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionRecrutment/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";
import SectionRecrutment from "./sections/SectionRecrutment";

export default {
    name: "Recrutement",
    components: {SectionRecrutment, SectionContent, SectionJumbotron},
    data: () => ({
        idPage: 8,
        preprod: process.env.MIX_APP_URL,
    }),
}
</script>

<style lang="scss" scoped>

</style>
