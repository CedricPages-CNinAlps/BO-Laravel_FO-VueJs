<template>
    <v-sheet
        class="mx-auto"
        max-width="full-screen"
    >
        <v-slide-group
            v-model="model"
            center-active
            show-arrows
        >
            <v-slide-item
                v-for="brand in brands"
                :key="brand.id"
                v-slot="{ active, toggle }"
            >
                <router-link
                    target="_blank"
                    @click.native="$scrollToTop"
                    class="detail btn-brand"
                    :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                },
            }">
                    <v-card
                        v-if="brand.priority <= 100 && brand.src !== '/images/import/other/20220105161852.png'"
                        elevation="8"
                        class="ma-4"
                        height="150"
                        width="150"
                        @click="toggle"
                        style="display: flex"
                    >
                        <v-img
                            contain
                            :src="brand.src"
                            :alt="brand.alt"
                        ></v-img>
                    </v-card>
                </router-link>
            </v-slide-item>
        </v-slide-group>
    </v-sheet>
</template>

<script>
import store from "../../stores/app";

export default {
    name: "SliderBrands",
    data: () => ({
        model: null,
    }),
    props: {
        brands: Array,
    },
}
</script>

<style scoped>

</style>
