<template>
    <v-hover v-slot="{ hover }">
        <v-card
            class="my-8"
            elevation="8"
            width="260"
            height="400"
            itemscope itemtype="https://schema.org/Product"
        >
            <v-img
                :aspect-ratio="16/9"
                :src="category.img"
                :alt="category.alt"
                height="400">
                <v-card-text style="position: absolute; bottom: 0% ">
                    <h3 itemprop="category" class="white--text text-center" style="background-color: black; text-transform: uppercase;">
                        {{ category.category }}
                    </h3>
                </v-card-text>
            </v-img>
            <v-fade-transition>
                <router-link
                    itemprop="potentialAction"
                    class="detail"
                    @click.native="$scrollToTop"
                    :to="{name: 'catalogue', params: {categoryParamSelectValue: category.category}}">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn itemprop="url" color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
            </v-fade-transition>
        </v-card>
    </v-hover>
</template>

<script>
export default {
    name: "BlocCategoriesHome",
    props: {
        category: Object,
    },
    data: () => ({
        overlay: false,
    }),
}
</script>

<style scoped>
</style>
