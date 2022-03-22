<template>
    <div id="nos-marques">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionMarques />
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />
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
import SectionMarques from "./sections/SectionMarques";

export default {
    name: 'NosMarques',
    components: {
        SectionMarques,
        SectionJumbotron,
        BlocContent
    },
    store,
    data: () => ({
        idPage: 3,
    }),
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
    },
    created() {
        document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendu au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos marques de produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, marques, nos marques, marques produits, marques promotions, catalogue marques')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
    },
}
</script>

<style lang="scss" scoped>

</style>
