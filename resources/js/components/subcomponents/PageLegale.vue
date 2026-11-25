<template>
    <!-- Page légale (CGU, CGV) : sommaire collant à gauche, articles à droite, PDF à télécharger -->
    <div class="page-legale">
        <Jumbotron :title="titre" :content="'En vigueur au ' + date" sur-titre="Informations légales">
            <a v-if="pdf" class="bouton bouton--fantome" :href="pdf" download>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path :d="iconeTelecharger"/></svg> Télécharger le PDF
            </a>
        </Jumbotron>
        <section class="section">
            <div class="conteneur legale">
                <nav class="sommaire" aria-label="Sommaire">
                    <p class="sur-titre">Sommaire</p>
                    <ol>
                        <li v-for="(article, i) in articles" :key="i"><a :href="'#article-' + i" @click.prevent="aller(i)">{{ article.subtitle }}</a></li>
                    </ol>
                </nav>
                <div class="articles">
                    <article v-for="(article, i) in articles" :key="i" :id="'article-' + i" class="article-legal">
                        <h2>{{ article.subtitle }}</h2>
                        <div class="prose" v-safe-html="article.text"></div>
                    </article>
                </div>
            </div>
        </section>
    </div>
</template>

<script>
import {mdiDownload} from '@mdi/js'
import Jumbotron from './Jumbotron'
import {defilerVers} from '../../design/animations'

export default {
    name: 'PageLegale',
    components: {Jumbotron},
    props: {
        titre: String,
        date: String,
        pdf: {type: String, default: null},
        articles: Array,
    },
    data: () => ({iconeTelecharger: mdiDownload}),
    methods: {
        aller(i) {
            defilerVers('#article-' + i)
        },
    },
}
</script>

<style scoped>
.legale { display: grid; grid-template-columns: 300px 1fr; gap: var(--e-8); align-items: start; }
.sommaire { position: sticky; top: 100px; max-height: calc(100vh - 120px); overflow-y: auto; padding: var(--e-5); border-radius: var(--r-moyen); background: var(--fond); }
.sommaire ol { margin: var(--e-4) 0 0; padding-left: 1.2em; display: grid; gap: var(--e-2); font-size: var(--t-petit); }
.sommaire a { text-decoration: none; color: var(--texte-2); transition: color var(--d-rapide); }
.sommaire a:hover { color: var(--vert); }
.article-legal { padding-bottom: var(--e-7); margin-bottom: var(--e-7); border-bottom: 1px solid var(--trait); }
.article-legal:last-child { border-bottom: 0; }
.v-application .article-legal h2 { font-size: var(--t-h3); margin-bottom: var(--e-4); }
@media (max-width: 959px) { .legale { grid-template-columns: 1fr; } .sommaire { position: static; max-height: none; } }
</style>
