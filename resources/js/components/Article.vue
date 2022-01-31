<template>
    <div class="article" itemscope itemtype="https://schema.org/Article">
        <JumbotronArticle class="title-article" :article-title="article.name" :img="article.img" :alt="article.alt" itemprop="image"/>

        <v-container class="article">
            <router-link @click.native="$scrollToTop" class="detail" to="/actualite">
                <v-btn class="btn-article" type="button" color="#079e39" text> Retour à notre actualité </v-btn>
            </router-link>

            <section class="content-article" v-html="article.content" itemprop="text"></section>

            <router-link @click.native="$scrollToTop" class="detail" to="/actualite">
                <v-btn class="btn-article" type="button" color="#079e39" text> Retour à notre actualité </v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import JumbotronArticle from './subcomponents/JumbotronArticle'
import store from "../stores/app";

export default {
    name: 'Article',
    components: { JumbotronArticle },
    created() {
        this.article = this.$route.params.article

        document.title = 'Groupe MO - ' + this.article.title
        document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.article.title )
        document.querySelector('meta[name="description"]').setAttribute('content', 'Article ' + this.article.title + ' : ' + this.article.abstract)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Article ' + this.article.title)
    },
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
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
