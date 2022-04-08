<template>
    <div class="article" itemscope itemtype="https://schema.org/Article">
        <JumbotronArticle class="title-article" :article-title="selectArticle[0].name" :img="selectArticle[0].img"
                          :alt="selectArticle[0].alt" itemprop="image"/>

        <v-container class="article">
            <router-link @click.native="$scrollToTop" class="detail" to="/actualites">
                <v-btn class="btn-article" type="button" color="#079e39" text> Retour à notre actualité</v-btn>
            </router-link>

            <section class="content-article" v-html="selectArticle[0].content" itemprop="text"></section>

            <router-link @click.native="$scrollToTop" class="detail" to="/actualites">
                <v-btn class="btn-article" type="button" color="#079e39" text> Retour à notre actualité</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import JumbotronArticle from './subcomponents/JumbotronArticle'
import store from "../stores/app";

export default {
    name: 'Article',
    components: {JumbotronArticle},
    data() {
        return {
            urlSEO: this.$attrs.urlSEO,
        }
    },
    created() {
        document.title = 'Groupe MO - ' + this.selectArticle[0].name
        document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Article ' + this.selectArticle[0].name + ' : ' + this.selectArticle[0].abstract)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
    },
    beforeUpdate() {
            document.title = 'Groupe MO - ' + this.selectArticle[0].name
            document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
            document.querySelector('meta[name="description"]').setAttribute('content', 'Article ' + this.selectArticle[0].name + ' : ' + this.selectArticle[0].abstract)
            document.querySelector('meta[name="keywords"]').setAttribute('content', 'Article ' + this.selectArticle[0].name)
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

    H2 {
        padding-top: 20px;
        padding-bottom: 20px;
    }

    .btn-article {
        margin-top: 60px;
        margin-bottom: 60px;
    }

    .btn-article:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .detail {
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .title-article {
            font-size: 2rem !important;
            line-height: 2.5rem !important;
        }
    }

}
</style>
