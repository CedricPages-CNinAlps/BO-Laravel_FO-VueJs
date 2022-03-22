<template>
    <div id="actualite">
        <SectionJumbotron :idPage="idPage"/>
        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
            <SectionArticles/>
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
import SectionArticles from "./sections/SectionArticles";

export default {
    name: 'Actualite',
    components: {SectionArticles, SectionJumbotron, BlocContent },
    data: () => ({
        idPage: 5,
    }),
    computed: {
        contentsList() {
            return store.getters['content/contentsList']
        },
    },
    created() {
        document.title = 'Groupe MO - Notre actualité'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Actualité du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez l\'actualité du Groupe MO et de ses agences sur cette page')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Actualité Groupe MO, Actualité agence CMO, Actualité agence DMO, Actualité agence EMO')
    }
}
</script>

<style lang="scss" scoped>
</style>
