<template>
    <div id="groupe">
        <SectionJumbotron :idPage="idPage" sur-titre="Qui sommes-nous"/>
        <SectionContent :idPage="idPage" position="top"/>
        <BlocCounter/>
        <SectionTeam/>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionPillars/>
        <SectionActivity fond/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionAgency/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
        <BlocAppel/>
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
import BlocAppel from "./subcomponents/BlocAppel";

export default {
    name: 'Groupe',
    components: {
        SectionJumbotron,
        SectionTeam,
        SectionActivity,
        SectionAgency,
        SectionContent,
        SectionPillars,
        BlocCounter,
        BlocAppel,
    },
    data() {
        return {
            idPage: 2,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Le Groupe MO'
        } else {
            document.title = 'Preprod Groupe MO - Le Groupe MO'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'A propos du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez l\'histoire de la création du Groupe MO, avec ses activités, ses équipes et ses agences CMO DMO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, Groupe-MO, activités, équipes, agences, Agence CMO, Agence DMO, Agence-CMO, Agence-DMO, CMO, DMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, CMO Saint-Egrève 38120, DMO Chambéry 73000')
    }
}
</script>
