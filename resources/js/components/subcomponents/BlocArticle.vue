<template>
    <router-link class="carte" :to="{name: 'article', params: {urlSEO: article.urlSEO}}" itemscope itemtype="https://schema.org/Article">
        <div class="carte__media"><img :src="article.img" :alt="article.alt || ''" loading="lazy" itemprop="image"></div>
        <div class="carte__corps">
            <time :datetime="article.created_at" itemprop="datePublished">{{ date }}</time>
            <h3 itemprop="name">{{ article.name }}</h3>
            <div class="carte__texte resume" itemprop="abstract" v-safe-html="article.abstract"></div>
        </div>
        <div class="carte__pied"><span class="lien-fleche">Lire l'article →</span></div>
    </router-link>
</template>

<script>
const format = new Intl.DateTimeFormat('fr-FR', {day: 'numeric', month: 'long', year: 'numeric'})

export default {
    name: "BlocArticle",
    props: {
        article: Object,
    },
    computed: {
        date() {
            const d = new Date(this.article.created_at)
            return isNaN(d) ? '' : format.format(d)
        },
    },
}
</script>

<style scoped>
.carte__media { aspect-ratio: 16 / 10; }
time { font-size: var(--t-petit); color: var(--texte-2); font-weight: 600; }
/* résumé limité à 4 lignes */
.resume { display: -webkit-box; -webkit-line-clamp: 4; line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
.resume :deep(*) { font-size: inherit !important; margin: 0; }
</style>
