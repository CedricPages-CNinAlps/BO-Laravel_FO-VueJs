<template>
    <v-hover v-slot="{ hover }">
        <v-card
            class="my-8"
            elevation="8"
            width="180"
            height="200"
            itemscope itemtype="https://schema.org/Product"
        >
            <!--            width="260"-->
            <!--            height="400"-->
            <v-img
                :aspect-ratio="16/9"
                :src="category.img"
                :alt="category.alt"
                height="200">
                <v-card-text style="position: absolute; bottom: 0% ">
                    <p itemprop="category" class="white--text text-center"
                       style="background-color: #079e39; word-break: break-word">
                        {{ category.category }}
                    </p>
                </v-card-text>
            </v-img>
            <!--            @click.native="$scrollToTop"-->
            <v-fade-transition>
                <router-link
                    itemprop="potentialAction"
                    class="detail"
                    @click.native="$jump('productsList')"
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
    data() {
        return {
            overlay: false,
        }
    },
}
</script>

<style scoped>
</style>
