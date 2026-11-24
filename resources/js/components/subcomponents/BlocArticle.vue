<template>
    <v-hover v-slot="{ isHovering: hover, props: hoverProps }">
        <v-card v-bind="hoverProps"
            itemscope itemtype="https://schema.org/Article"
            class="my-8"
            color="grey lighten-4"
            width="360"
            elevation="8"
        >
            <v-img
                height="200px"
                :aspect-ratio="16/9"
                :src="article.img" :alt="article.alt" itemprop="image" cover>
            </v-img>
            <!--            <v-card-title><span itemprop="name">{{ article.name }}</span></v-card-title>-->
            <v-card-text
                class="pt-6"
                style="position: relative;"
            >
                <h3 class="text-center text-black">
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
                    :to="{name: 'article',params: {urlSEO: article.urlSEO}}">
                    <v-overlay
                        v-if="hover"
                        contained :model-value="true" persistent class="align-center justify-center"
                        scrim="#036358" opacity="0.46"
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
