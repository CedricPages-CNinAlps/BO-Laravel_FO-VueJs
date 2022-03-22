<template>
    <div id="agency">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionMapAgency />
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionAgencyDetail />
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />
        </v-container>
    </div>
</template>

<script>
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionMapAgency from "./sections/SectionMapAgency";
import SectionAgencyDetail from "./sections/SectionAgencyDetail";

export default {
    name: 'Agences',
    components: {
        SectionAgencyDetail,
        SectionMapAgency, SectionJumbotron, BlocContent},
    data: () => ({
        idPage: 6,
    }),
    computed: {
        contentsList() {
            return store.getters['content/contentsList']
        },
    },
    created() {
        document.title = 'Groupe MO - Nos agences'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Agences commerciales du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez les agences commerciales du Groupe MO sur la région Auvergne-Rhône-Aples, pour venir acheter les produits qu\'il vous faut')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Localisation agence CMO - Centre Matériel et Outillage, Localisation agence DMO - Distribution Matériel et Outillage, Localisation agence EMO - Equipement Matériel et Outillage')
    }
}
</script>

<style lang="scss" scoped>
</style>
