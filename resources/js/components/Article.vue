<template>
    <!-- Article : photo en en-tête, contenu saisi dans le BO (nombre de colonnes réglable dans le BO) -->
    <article v-if="article" class="article" itemscope itemtype="https://schema.org/Article">
        <Jumbotron :img="article.img" :alt="article.alt" :title="article.name" :sur-titre="date"
                   :ariane="article.name" :parent="{to: '/actualites', label: 'Actualités'}"/>
        <section class="section">
            <div class="conteneur">
                <div class="prose prose--large contenu" itemprop="text" v-revele v-safe-html="article.content" :style="colonnes"></div>
                <div class="actions suite">
                    <router-link class="bouton bouton--contour" to="/actualites">← Toutes les actualités</router-link>
                </div>
            </div>
        </section>
        <BlocAppel/>
    </article>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import BlocAppel from './subcomponents/BlocAppel'
import store from "../stores/app";

const format = new Intl.DateTimeFormat('fr-FR', {day: 'numeric', month: 'long', year: 'numeric'})

export default {
    name: 'Article',
    components: {Jumbotron, BlocAppel},
    props: {
        urlSEO: String,
    },
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
    }),
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
        article() {
            return this.articlesList.find(article => article.urlSEO === this.urlSEO)
        },
        date() {
            const d = new Date(this.article?.created_at)
            return isNaN(d) ? null : format.format(d)
        },
        // colonnes saisies dans le BO (une seule sur mobile, voir le style)
        colonnes() {
            return {'--colonnes': this.article.columncount || 1, '--ecart': (this.article.columngap || 0) + 'px'}
        },
    },
    methods: {
        titre() {
            if (!this.article) return
            document.title = (this.preprod !== 'https://www.preprod.groupe-mo.fr' ? 'Groupe MO - ' : 'Preprod Groupe MO - ') + this.article.name
        },
    },
    watch: {
        urlSEO() {
            this.titre()
        },
    },
    created() {
        this.titre()
    },
}
</script>

<style scoped>
.contenu { column-count: var(--colonnes); column-gap: var(--ecart); }
.suite { margin-top: var(--e-8); }
@media (max-width: 959px) { .contenu { column-count: 1; } }
</style>
