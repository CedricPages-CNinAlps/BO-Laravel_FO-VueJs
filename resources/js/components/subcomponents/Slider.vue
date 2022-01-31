<template>
    <v-container class="slider">
        <v-carousel class="carousel" align="center" cycle max-height="300" hide-delimiter-background interval="2500">
            <v-carousel-item v-for="product in products" :key="product.id" itemscope itemtype="https://schema.org/Product">
                <div class="display-2" align="center" v-html="product.name" itemprop="name"></div>

                <v-row>
                    <v-col class="slider-image">
                        <router-link
                            itemprop="url"
                            @click.native="$scrollToTop"
                            class="detail"
                            :to="{
                                name: 'produit',
                                params: {
                                    id: product.id,
                                    urlProduct: product.urlProduct,
                                    product: product
                                }
                            }"
                        >
                            <v-img itemprop="image" contain :src="product.src" :alt="product.alt" max-height="300" align="center" />
                        </router-link>
                    </v-col>

                    <v-col class="slider-content" align="center">
                        <div class="display-1">
                            <div class="title-slider" v-html="product.brand" itemprop="brand"></div>
                            <div itemprop="award" v-show="product.price !== null">{{ product.price }} €</div>
                            <v-rating :value="product.rating" color="#FED332" background-color="#F04923" dense half-increments readonly size="30"></v-rating>
                        </div>

                        <router-link
                            itemprop="url"
                            @click.native="$scrollToTop"
                            class="detail"
                            :to="{
                                name: 'produit',
                                params: {
                                    id: product.id,
                                    urlProduct: product.urlProduct,
                                    product: product
                                }
                            }"
                        >
                            <v-btn class="ma-2 button-slider" depressed elevation="6" color="#079e39"> Voir plus </v-btn>
                        </router-link>
                    </v-col>
                </v-row>
            </v-carousel-item>
        </v-carousel>
    </v-container>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'Slider',
    props: {
        products: Array,
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
    },
}
</script>

<style lang="scss" scoped>
.slider {
    display: flex;
    flex-direction: column;
    flex-wrap: wrap;
    align-content: center;
}

.carousel {
    margin-top: 20px;
    max-height: 400px;
    max-width: 800px;

    .slider-content,
    .slider-image {
        width: 50%;
    }

    .button-slider {
        color: white;
    }

    .detail {
        text-decoration: none;
    }

    .title-slider {
        padding-top: 60px;
    }

    @media (max-width: 768px) {
        .display-2 {
            font-size: 1.5rem !important;
            line-height: 1.562rem !important;
        }

        .display-1 {
            font-size: 1.5rem !important;
            line-height: 1.5rem !important;
        }

        .title-slider {
            padding-top: 20px;
        }
    }
}
</style>
