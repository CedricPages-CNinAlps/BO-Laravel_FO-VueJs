<template>
    <v-card class="mx-auto article-bloc" max-width="360" itemscope itemtype="https://schema.org/Article">
        <v-img :src="article.img" :alt="article.alt" height="200px" itemprop="image"></v-img>

        <v-card-title>
            <span itemprop="name">{{ article.title }}</span>
        </v-card-title>

        <v-card-actions>
            <router-link
                @click.native="$scrollToTop"
                class="detail"
                :to="{
                    name: 'article',
                    params: {
                        id: article.id,
                        title: article.title,
                        content: article.content,
                        abstract: article.abstract,
                        img: article.img,
                        alt: article.alt,
                        urlSEO: article.urlSEO,
                    },
                }"
            >
                <v-btn class="btn-lire" color="#079e39" text> Lire </v-btn>
            </router-link>

            <v-spacer></v-spacer>

            <v-btn text color="orange lighten-2" @click="show = !show"
                >Résumé<v-icon>{{ show ? 'mdi-chevron-up' : 'mdi-chevron-down' }}</v-icon>
            </v-btn>
        </v-card-actions>

        <v-expand-transition>
            <div v-show="show">
                <v-divider></v-divider>

                <v-card-text class="scroller" id="style">
                    <span itemprop="abstract" v-html="article.abstract"></span>
                </v-card-text>
            </div>
        </v-expand-transition>
    </v-card>
</template>

<script>
export default {
    name: 'BlocArticleSynthese',
    props: {
        article: Object,
        // id: Number,
        // title: String,
        // abstract: String,
        // content: [String, Number, Symbol],
        // img: String,
        // alt: String,
        // urlSEO: String,
    },
    data: () => ({
        show: false,
    }),
}
</script>

<style lang="scss" scoped>
.article-bloc {
    margin-top: 30px;
    margin-bottom: 30px;

    .btn-lire:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .detail {
        text-decoration: none;
    }

    @media only screen and (min-width: 800px) {
        .article-bloc {
            max-width: 350px !important;
        }
    }

    .scroller {
        height: 100px;
        overflow-y: auto;
        scroll-behavior: auto;
    }

    #style::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar {
        width: 3px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: #079e39;
    }
}
</style>
