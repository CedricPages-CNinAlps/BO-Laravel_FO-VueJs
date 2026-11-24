<template>
    <div class="article" itemscope itemtype="https://schema.org/Article">
        <JumbotronArticle id="title-article" class="title-article" :article-title="selectArticle[0].name" :img="selectArticle[0].img"
                          :alt="selectArticle[0].alt" itemprop="image"/>

        <v-container class="article">
            <router-link @click.native="$scrollToTop" class="detail" to="/actualites">
                <v-btn text rounded elevation="1" color="#079e39">Retour à notre actualité</v-btn>
            </router-link>

<!--            <section class="content-article" v-safe-html="selectArticle[0].content" itemprop="text"></section>-->
            <section class="content-article" v-safe-html="selectArticle[0].content" itemprop="text" :style="'column-count:' + selectArticle[0].columncount + '; column-gap:' + selectArticle[0].columngap + 'px'"></section>

            <router-link @click.native="$scrollToTop" class="detail" to="/actualites">
                <v-btn text rounded elevation="1" color="#079e39">Retour à notre actualité</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import JumbotronArticle from './subcomponents/JumbotronArticle'
import store from "../stores/app";
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: 'Article',
    components: {JumbotronArticle},
    data() {
        return {
            urlSEO: this.$attrs.urlSEO,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - ' + this.selectArticle[0].name
        } else {
            document.title = 'Preprod Groupe MO - ' + this.selectArticle[0].name
        }
        // document.title = 'Groupe MO - ' + this.selectArticle[0].name
        document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Article ' + this.selectArticle[0].name + ' : ' + this.selectArticle[0].abstract)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'L\'actualité du Groupe MO et ses agences CMO DMO, article : ' + this.selectArticle[0].name)
        window.scrollTo(0, document.getElementById('#title-article'))
        this.$vuetify.goTo(0,document.getElementById('#title-article'))

    },
    beforeUpdate() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - ' + this.selectArticle[0].name
        } else {
            document.title = 'Preprod Groupe MO - ' + this.selectArticle[0].name
        }
        // document.title = 'Groupe MO - ' + this.selectArticle[0].name            document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
        document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Article ' + this.selectArticle[0].name + ' : ' + this.selectArticle[0].abstract)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'L\'actualité du Groupe MO et ses agences CMO DMO, article : ' + this.selectArticle[0].name)
        window.scrollTo(0, document.getElementById('#title-article'))
        this.$vuetify.goTo(0,document.getElementById('#title-article'))

    },
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
        selectArticle() {
            return this.articlesList.filter(article => this.urlSEO === article.urlSEO)
        }
    },
}
</script>

<style lang="scss" scoped>
.article {
    .title-article{

    }

    .detail {
        display: flex;
        justify-content: center;
        margin: 20px;
    }

    @media (max-width: 750px) {
        .content-article{
        column-count: 1 !important;
        column-gap: 0px !important;
        }
    }
}
</style>
