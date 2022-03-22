<template>
    <div id="groupe">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <SectionContent :idPage="idPage" position="top"/>
            <SectionTeam/>
            <LightJumbotron sub-title="Nos activités"/>
            <SectionContent :idPage="idPage" position="center"/>
            <SectionActivity/>
            <LightJumbotron sub-title="Nos agences"/>
            <SectionContent :idPage="idPage" position="bottom"/>
            <SectionAgency/>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionTeam from "./sections/SectionTeam";
import SectionActivity from "./sections/SectionActivity";
import SectionAgency from "./sections/SectionAgency";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'Groupe',
    components: {
        SectionContent,
        SectionAgency,
        SectionActivity,
        SectionTeam,
        SectionJumbotron,
        LightJumbotron,
    },
    data: () => ({
        idPage: 2,
    }),
    created() {
        document.title = 'Groupe MO - Le Groupe MO'
        document.querySelector('meta[name="title"]').setAttribute('content', 'A propos du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez l\'histoire de la création du Groupe MO, avec ses activités, ses équipes et ses agences')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, activités, équipes, agences, agences CMO, agences DMO, agences EMO')
    }
}
</script>

<style lang="scss" scoped>
</style>
