<template>
    <div id="agency">
        <SectionJumbotron :idPage="idPage" :sur-titre="$texte('agences.sur')"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionAgencyDetail/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionMapAgency/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionMapAgency from "./sections/SectionMapAgency";
import SectionAgencyDetail from "./sections/SectionAgencyDetail";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'Agences',
    components: {
        SectionContent,
        SectionAgencyDetail,
        SectionMapAgency, SectionJumbotron
    },
    data() {
        return {
            idPage: 6,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
    }
}
</script>

<style lang="scss" scoped>
</style>
