<template>
    <div id="catalogue">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionProduits />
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
import SectionProduits from "./sections/SectionProduits";

export default {
    name: 'Catalogue',
    components: {SectionProduits, SectionJumbotron, BlocContent},
    data: () => ({
        idPage: 4,
    }),
    computed: {
        contentsList() {
            return store.getters['content/contentsList']
        },
    },
    created() {
        document.title = 'Groupe MO - Catalogue'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, catalogue, produits, catalogue produits, promotions, catalogue promotion')
    },
}
</script>

<style lang="scss" scoped>
</style>
