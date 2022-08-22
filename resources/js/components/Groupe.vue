<template>
    <div id="groupe">
        <SectionJumbotron :idPage="idPage"/>
        <BlocCounter/>
        <SectionCounter v-if="preprod === 'https://www.preprod.groupe-mo.fr'"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionTeam/>
        <SectionButtonRecrutment v-if="preprod === 'https://www.preprod.groupe-mo.fr'"/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionPillars style="background-color: #EEF1F1"/>
        <SectionActivity  style="background-color: #EEF1F1"/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionAgency/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionTeam from "./sections/SectionTeam";
import SectionActivity from "./sections/SectionActivity";
import SectionAgency from "./sections/SectionAgency";
import SectionContent from "./sections/SectionContent";
import SectionPillars from "./sections/SectionPillars";
import BlocCounter from "./subcomponents/BlocCounter";
import SectionCounter from "./sections/SectionCounter";
import SectionButtonRecrutment from "./sections/SectionButtonRecrutment";

export default {
    name: 'Groupe',
    components: {
        SectionButtonRecrutment,
        SectionCounter,
        BlocCounter,
        SectionPillars,
        SectionContent,
        SectionAgency,
        SectionActivity,
        SectionTeam,
        SectionJumbotron,
    },
    data() {
        return {
            idPage: 2,
            preprod: process.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Le Groupe MO'
        } else {
            document.title = 'Preprod Groupe MO - Le Groupe MO'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'A propos du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez l\'histoire de la création du Groupe MO, avec ses activités, ses équipes et ses agences CMO DMO EMO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, Groupe-MO, activités, équipes, agences, Agence CMO, Agence DMO, Agence EMO, Agence-CMO, Agence-DMO, Agence-EMO, CMO, DMO, EMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, Agence EMO Sainte-Blandine 38110, CMO Saint-Egrève 38120, DMO Chambéry 73000, EMO Sainte-Blandine 38110')
    }
}
</script>

<style lang="scss" scoped>
</style>
