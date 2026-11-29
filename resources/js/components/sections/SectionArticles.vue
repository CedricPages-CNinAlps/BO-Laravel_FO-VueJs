<template>
    <!-- Actualités : les dernières sur l'accueil (limite « posts » du BO), toutes avec pagination sur /actualites -->
    <section v-if="articlesActifs.length" class="section" :class="{'section--fond': limit}">
        <div class="conteneur">
            <div v-if="limit" class="entete-actus">
                <SectionSubTitle :Title="$texte('accueil.actualites.titre')" :sur-titre="$texte('accueil.actualites.sur')"/>
                <router-link class="lien-fleche" to="/actualites" v-revele>{{ $texte('accueil.actualites.lien') }}</router-link>
            </div>
            <div v-else-if="nombrePages > 1" class="pagination">
                <v-pagination v-model="page" :length="nombrePages" :total-visible="7"/>
            </div>
            <div class="grille grille--3" v-revele:decale :key="page">
                <BlocArticle v-for="article in articlesAffiches" :key="article.id" :article="article"/>
            </div>
            <div v-if="!limit && nombrePages > 1" class="pagination">
                <v-pagination v-model="page" :length="nombrePages" :total-visible="7"/>
            </div>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocArticle from "../subcomponents/BlocArticle";
import {defilerVers} from "../../design/animations";

export default {
    name: "SectionArticles",
    components: {BlocArticle, SectionSubTitle},
    props: {
        limit: {type: Boolean, default: false},
    },
    data: () => ({
        page: 1,
        parPage: 6,
    }),
    watch: {
        page() {
            defilerVers(this.$el)
        },
    },
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
        limitsList() {
            return store.getters['general/limitsList']
        },
        limite() {
            return this.limit ? this.limitsList.find(limite => limite.name === "posts")?.limitvalue ?? null : null
        },
        articlesActifs() {
            return this.articlesList
                .filter(article => article.visibility === 'on')
                .sort((a, b) => Date.parse(b.created_at) - Date.parse(a.created_at))
        },
        nombrePages() {
            return Math.ceil(this.articlesActifs.length / this.parPage)
        },
        articlesAffiches() {
            if (this.limit) return this.articlesActifs.slice(0, this.limite ?? 3)
            return this.articlesActifs.slice((this.page - 1) * this.parPage, this.page * this.parPage)
        },
    },
}
</script>

<style scoped>
.entete-actus { display: flex; justify-content: space-between; align-items: end; gap: var(--e-5); flex-wrap: wrap; margin-bottom: var(--e-8); }
.entete-actus .titre-section { margin-bottom: 0; }
.pagination { margin: var(--e-6) 0; }
</style>
