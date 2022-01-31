<template>
    <div id="actualite">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container class="section-articles">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

<!--            <BlocArticleSynthese-->
<!--                v-for="article in articlesList"-->
<!--                :key="article.id"-->
<!--                :title="article.name"-->
<!--                :abstract="article.abstract"-->
<!--                :content="article.content"-->
<!--                :img="article.img"-->
<!--                :alt="article.alt"-->
<!--                :id="article.id"-->
<!--                :urlSEO="article.urlSEO"-->
<!--            />-->
            <BlocArticleSynthese
                v-for="article in articlesList"
                :key="article.id"
                :article="article"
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
import Jumbotron from './subcomponents/Jumbotron'
import { mapState } from 'vuex'
import BlocArticleSynthese from './subcomponents/BlocArticleSynthese'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";

export default {
    name: 'Actualite',
    components: { BlocContent, BlocArticleSynthese, Jumbotron },
    data: () => ({
        idPage: 4,
    }),
    computed: {
        // ...mapState(['jumbotronsList', 'articlesList', 'contentsList']),
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        articlesList() {
            return store.getters['content/articlesList']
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
.section-articles {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}
</style>
