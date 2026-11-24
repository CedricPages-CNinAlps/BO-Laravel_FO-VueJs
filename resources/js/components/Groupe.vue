<template>
    <div id="groupe">
        <SectionJumbotron :idPage="idPage"/>
        <BlocCounter/>
<!--        <SectionCounter v-if="preprod === 'https://www.preprod.groupe-demo.example'"/>-->
        <SectionContent :idPage="idPage" position="top"/>
        <SectionButtonRecrutment />
        <SectionTeam/>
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
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Le Groupe Démo'
        } else {
            document.title = 'Preprod Groupe Démo - Le Groupe Démo'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'A propos du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez l\'histoire de la création du Groupe Démo, avec ses activités, ses équipes et ses agences AMN AMS')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe Démo, Groupe-Démo, activités, équipes, agences, Agence AMN, Agence AMS, Agence-AMN, Agence-AMS, AMN, AMS, Groupe Démo Saint-Exemple 99120, Groupe-Démo Saint-Exemple 99120, Agence AMN Saint-Exemple 99120, Agence AMS Montsud 99730, AMN Saint-Exemple 99120, AMS Montsud 99730')
    }
}
</script>

<style lang="scss" scoped>
</style>
