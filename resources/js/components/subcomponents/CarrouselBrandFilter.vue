<template>
    <v-carousel v-model="model"
                height="120"
    >
        <v-carousel-item
            v-for="brand in brandsList"
            :key=brand.id
        >
                <v-row
                    class="fill-height"
                    align="center"
                    justify="center"
                >
                    <v-img
                        :src=brand.src
                        height="100px"
                    >
                    </v-img>
                </v-row>
        </v-carousel-item>
    </v-carousel>
</template>

<script>
import store from "../../stores/app";

export default {
    name: "CarrouselBrandFilter",
    data: () => ({
        model: 0,
        colors: [
            'primary',
            'secondary',
            'yellow darken-2',
            'red',
            'orange',
        ],
    }),
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        productsList() {
            return store.getters['content/productsList']
        },
    },
}
</script>

<style scoped>

</style>
