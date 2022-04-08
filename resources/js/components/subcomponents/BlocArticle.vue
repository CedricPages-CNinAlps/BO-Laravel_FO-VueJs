<template>
    <v-hover v-slot="{ hover }">
        <v-card
            itemscope itemtype="https://schema.org/Article"
            class="mx-auto article-bloc"
            color="grey lighten-4"
            max-width="360"
            elevation="8"
        >
            <v-img
                :aspect-ratio="16/9"
                :src="article.img" :alt="article.alt" itemprop="image"
            >
                <v-fade-transition>
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn>See more info</v-btn>
                    </v-overlay>
                </v-fade-transition>
            </v-img>
            <v-card-text
                class="pt-6"
                style="position: relative;"
            >
                <h3 class="text-h4 font-weight-light orange--text mb-2">
                    QW cooking utensils
                </h3>
                <div class="font-weight-light text-h6 mb-2">
                    Our Vintage kitchen utensils delight any chef.<br>
                    Made of bamboo by hand
                </div>
            </v-card-text>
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
</style>
