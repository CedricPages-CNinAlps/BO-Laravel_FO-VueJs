<template>
    <div class="article" itemscope itemtype="https://schema.org/Article">
        <JumbotronArticle :article-title="title" :img="img" :alt="alt" itemprop="image"/>

        <v-container class="article">
            <router-link @click.native="$scrollToTop" class="detail" to="/actualite">
                <v-btn class="btn-article" type="button" color="#079e39" text> Retour à notre actualité </v-btn>
            </router-link>

            <section class="content-article" v-html="content" itemprop="text"></section>

            <router-link @click.native="$scrollToTop" class="detail" to="/actualite">
                <v-btn class="btn-article" type="button" color="#079e39" text> Retour à notre actualité </v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import JumbotronArticle from './subcomponents/JumbotronArticle'
import { mapState } from 'vuex'
import store from "../stores/app";

export default {
    name: 'Article',
    components: { JumbotronArticle },
    created() {
        this.id = this.$route.params.id
        this.title = this.$route.params.title
        this.abstract = this.$route.params.abstract
        this.content = this.$route.params.content
        this.img = this.$route.params.img
        this.alt = this.$route.params.alt
        this.urlSEO = this.$route.params.urlSEO
        document.title = 'Groupe MO - ' + this.title
        document.querySelector('meta[name="title"]').setAttribute('content', 'Article ' + this.title )
        document.querySelector('meta[name="description"]').setAttribute('content', 'Article ' + this.title + ' : ' + this.abstract)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Article ' + this.title)
    },
    computed: {
        // ...mapState(['articlesList']),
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
}
</style>
