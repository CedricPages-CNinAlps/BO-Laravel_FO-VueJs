<template>
    <v-app class="article">
        <JumbotronArticle :article-title="title" :img="img" :alt="alt"/>

        <v-container class="article">

            <router-link
                @click.native="$scrollToTop"
                class="detail"
                to="/actualite">
                <v-btn class="btn-article"
                       type="button"
                       color="#11a84b"
                       text
                >
                    Retour à notre actualité
                </v-btn>
            </router-link>

            <section class="content-article" v-html="content"></section>

            <router-link
                @click.native="$scrollToTop"
                class="detail"
                to="/actualite">
                <v-btn class="btn-article"
                       type="button"
                       color="#11a84b"
                       text
                >
                    Retour à notre actualité
                </v-btn>
            </router-link>

        </v-container>

    </v-app>
</template>

<script>
import JumbotronArticle from "./subcomponents/JumbotronArticle";
import {mapState} from "vuex";

export default {
    name: "Article",
    components: {JumbotronArticle},
    created() {
        this.id = this.$route.params.id;
        this.title = this.$route.params.title;
        this.content = this.$route.params.content;
        this.img = this.$route.params.img;
        this.alt = this.$route.params.alt;
        this.urlSEO = this.$route.params.urlSEO;
    },
    mounted() {
        this.$matomo && this.$matomo.trackPageView(this.title);
        // let matomoScript = document.createElement('script')
        // matomoScript.setAttribute('src', 'vue-matomo/dist/vue-matomo.js')
        // document.head.appendChild(matomoScript)
    },
    computed: {
        ...mapState([
            'articlesList'
        ])
    }
}
</script>

<style lang="scss" scoped>

.article{
    display: flex;
    flex-direction: column;
    align-items: center;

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
        color: #11A84B;
        background-color: #00A12C2A;
    }

    .detail{
        text-decoration:none;
    }

}

</style>
