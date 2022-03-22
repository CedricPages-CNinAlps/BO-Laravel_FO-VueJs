<template>
    <div id="groupe">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionTeam/>
            <LightJumbotron sub-title="Nos activités"/>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionActivity/>
            <LightJumbotron sub-title="Nos agences"/>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionAgency/>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionTeam from "./sections/SectionTeam";
import SectionActivity from "./sections/SectionActivity";
import SectionAgency from "./sections/SectionAgency";

export default {
    name: 'Groupe',
    components: {
        SectionAgency,
        SectionActivity,
        SectionTeam,
        SectionJumbotron,
        BlocContent,
        LightJumbotron,
    },
    data: () => ({
        idPage: 2,
    }),
    computed: {
        contentsList() {
            return store.getters['content/contentsList']
        },
    },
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
