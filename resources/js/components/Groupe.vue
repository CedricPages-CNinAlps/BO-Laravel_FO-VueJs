<template>
    <div id="groupe">
        <SectionJumbotron :idPage="idPage" :sur-titre="$texte('groupe.sur')"/>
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
    }
}
</script>
