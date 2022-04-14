<template>
    <v-hover v-slot="{ hover }">
        <v-card
            itemscope itemtype="https://schema.org/Article"
            class="mx-auto article-bloc"
            color="grey lighten-4"
            width="360"
            elevation="8"
        >
            <v-img
                height="200px"
                :aspect-ratio="16/9"
                :src="article.img" :alt="article.alt" itemprop="image"
            >


            </v-img>

            <!--            <v-card-title>-->
            <!--                <span itemprop="name">{{ article.name }}</span>-->
            <!--            </v-card-title>-->

            <v-card-text
                class="pt-6"
                style="position: relative;"
            >
                <h3 class="black--text mb-2">
                    <span itemprop="name">{{ article.name }}</span>
                </h3>
                <div class="font-weight-light text mb-2 scroller" id="style" hidden>
                    <span itemprop="abstract" v-html="article.abstract"></span>
                </div>
            </v-card-text>
            <v-fade-transition>
                <router-link
                    class="detail"
                    @click.native="$scrollToTop"
                    :to="{name: 'article',params: {id: article.id,urlSEO: article.urlSEO,}}">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
            </v-fade-transition>
        </v-card>
    </v-hover>
</template>

<script>
export default {
    name: "BlocArticle",
    props: {
        article: Object,
    },
    data: () => ({
        overlay: false,
    }),
}
</script>

<style scoped>
.article-bloc {
    margin-top: 30px;
    margin-bottom: 30px;
}

.detail {
    text-decoration: none;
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
</style>
