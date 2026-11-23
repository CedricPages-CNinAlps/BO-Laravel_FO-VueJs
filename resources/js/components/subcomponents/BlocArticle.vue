<template>
    <v-hover v-slot="{ hover }">
        <v-card
            itemscope itemtype="https://schema.org/Article"
            class="my-8"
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
            <!--            <v-card-title><span itemprop="name">{{ article.name }}</span></v-card-title>-->
            <v-card-text
                class="pt-6"
                style="position: relative;"
            >
                <h3 class="text-center black--text">
                    <span itemprop="name">{{ article.name }}</span>
                </h3>
                <div class="font-weight-light text mb-2 scroller" id="style">
                    <span itemprop="abstract" v-safe-html="article.abstract"></span>
                </div>
            </v-card-text>
            <v-fade-transition>
<!--                <router-link-->
<!--                    class="detail"-->
<!--                    @click="$scrollToTop"-->
                <router-link
                    class="detail"
                    :to="{name: 'article',params: {id: article.id,urlSEO: article.urlSEO,}}">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn color="#079e39">Voir plus</v-btn>
<!--                        <v-btn small color="#079e39">Voir plus</v-btn>-->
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
</style>
