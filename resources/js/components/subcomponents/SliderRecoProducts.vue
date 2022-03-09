<template>
    <v-container class="mx-auto my-6" max-width="1200">
        <v-sheet
            class="mx-auto"
            elevation="8"
            max-width="1100"
        >
            <h4 class="my-6" align="center">Vous aimerez ces produits !</h4>
            <v-slide-group
                v-model="model"
                class="pa-4"
                center-active
                show-arrows
            >
                <v-slide-item
                    v-for="products in productsList"
                    :key="products.id"
                    v-slot="{ active, toggle }"
                >
                    <v-card
                        :color="active ? 'success' : 'grey lighten-1'"
                        class="ma-4"
                        height="200"
                        width="100"
                        @click="toggle"
                    >
                        <v-row
                            class="fill-height"
                            align="center"
                            justify="center"
                        >
                            <v-scale-transition>
<!--                                <v-icon-->
<!--                                    v-if="active"-->
<!--                                    color="white"-->
<!--                                    size="48"-->
<!--                                    v-text="'mdi-close-circle-outline'"-->
<!--                                ></v-icon>-->
                                <v-icon
                                    v-if="active"
                                    color="white"
                                    size="12"
                                    v-text="products.brand + ' ' + products.name"
                                ></v-icon>
                            </v-scale-transition>
                        </v-row>
                    </v-card>
                </v-slide-item>
            </v-slide-group>

            <v-expand-transition>
                <v-sheet
                    v-if="model != null"
                    height="200"
                    tile
                >
                    <v-row
                        class="fill-height"
                        align="center"
                        justify="center"
                    >
<!--                        <h3 class="text-h6 mx-6" align="center">-->
<!--                            Selected {{ model }}-->
<!--                        </h3>-->
<!--                        <p>-->
<!--                            Présentation-->
<!--                        </p>-->
                        <h3 class="text-h6 mx-6" align="center">
                            {{ products.brand }} {{ products.name }}
                        </h3>
                        <p>
                            {{ products.description }}
                        </p>
                    </v-row>
                </v-sheet>
            </v-expand-transition>
        </v-sheet>
    </v-container>
</template>

<script>
import store from "../../stores/app";

export default {
    name: "SliderRecoProducts",
    data: () => ({
        model: null,
        products: this.productsList
    }),
    props: {
        // category : Array,
        productURL : String,
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
    }
}
</script>

<style scoped>

</style>
