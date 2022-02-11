<template>
    <div id="catalogue">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />
        </v-container>

        <v-container class="section-marques">
            <BlocMarque class="marques" v-for="brand in brandsList" :key="brand.id" :brand="brand"/>
        </v-container>

        <v-container>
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
import Jumbotron from './subcomponents/Jumbotron'
import BlocMarque from './subcomponents/BlocMarque'
import store from "../stores/app";

export default {
    name: 'Marques',
    components: {BlocMarque, BlocContent, Jumbotron},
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
        brandsList() {
            return store.getters['content/brandsList']
        },
    },
    created() {
        document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendu au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos marques de produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, marques, nos marques, marques produits, marques promotions, catalogue marques')
    }
}
</script>

<style lang="scss" scoped>
.section-marques {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
    align-items: flex-end;
}
</style>
