<template>
    <!-- Refonte-BO (B3) : CGU et CGV saisies dans le BO (Site > Pages légales), découpées en articles par leurs titres <h2> -->
    <PageLegale v-if="page" :titre="page.titre" :date="page.en_vigueur" :pdf="page.pdf" :articles="articles"/>
    <div v-else class="section"><div class="conteneur"><p class="texte-2">{{ erreur ? 'Cette page est indisponible pour le moment.' : 'Chargement…' }}</p></div></div>
</template>

<script>
import axios from 'axios'
import DOMPurify from 'dompurify'
import PageLegale from './subcomponents/PageLegale'

export default {
    name: 'PageLegaleSite',
    components: {PageLegale},
    props: {slug: {type: String, required: true}},
    data: () => ({page: null, erreur: false}),
    computed: {
        articles() {
            const doc = new DOMParser().parseFromString(DOMPurify.sanitize(this.page.contenu), 'text/html')
            const articles = []
            for (const noeud of [...doc.body.childNodes]) {
                if (noeud.nodeName === 'H2') {
                    articles.push({subtitle: noeud.textContent.trim(), text: ''})
                } else {
                    if (!articles.length) articles.push({subtitle: this.page.titre, text: ''}) // texte avant le premier titre
                    articles[articles.length - 1].text += noeud.outerHTML ?? noeud.textContent
                }
            }
            return articles
        },
    },
    watch: {
        slug: {
            immediate: true,
            handler(slug) {
                this.page = null
                axios.get(import.meta.env.MIX_APP_URL + '/data/pageLegale/' + slug)
                    .then(reponse => { this.page = reponse.data })
                    .catch(() => { this.erreur = true })
            },
        },
    },
}
</script>
