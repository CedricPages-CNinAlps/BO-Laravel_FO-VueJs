<template>
    <v-hover v-slot="{ hover }">
        <v-carousel class="carousel" align="center" cycle interval="2500"
                    elevation="8"
                    hide-delimiters
                    hide-delimiter-background
                    show-arrows-on-hover>
            <v-carousel-item v-for="product in products" :key="product.id" itemscope
                             itemtype="https://schema.org/Product">
                <!--                    <h3 class="content-title text-h3 active mb-1 py-2 transition-swing" v-html="product.name"-->
                <!--                        itemprop="name"></h3>-->

                <v-row style="align-content: center; align-items: center">
                    <v-col class="slider-image">
                        <v-img itemprop="image" contain :src="product.src" :alt="product.alt"
                               height="280"
                               align="center"/>
                    </v-col>

                    <v-col class="slider-content" align="center">
                        <div class="display-1">
                            <h3 class="content-title text-h3 active mb-1 py-2 transition-swing"
                                v-html="product.name"
                                itemprop="name"></h3>
                            <div class="title-slider" v-html="product.brand" itemprop="brand" hidden></div>
                            <v-img
                                class="title-slider"
                                v-for="brand in brandsList"
                                :key="brand.id"
                                v-if="brand.name === product.brand"
                                center contain height="100" :src="brand.src"
                                :alt="'Logo marque ' + brand.alt"></v-img>
                        </div>
                    </v-col>
                </v-row>
                <v-fade-transition>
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
                        <v-overlay
                            v-if="hover"
                            absolute
                            color="#036358"
                        >

                            <v-btn color="#079e39">Voir plus</v-btn>
                        </v-overlay>
                    </router-link>
                </v-fade-transition>
            </v-carousel-item>
        </v-carousel>
    </v-hover>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'Slider',
    props: {
        products: Array,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
    }
}
</script>

<style lang="scss" scoped>
.slider {
    display: flex;
    flex-direction: column;
    flex-wrap: wrap;
    align-content: center;
    height: 300px !important;
}

.carousel {
    margin-top: 20px;
    margin-bottom: 20px;
    /*height: 300px !important;*/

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


<!--                            <div itemprop="award" v-show="product.price !== null">A partir de {{ product.price }} €</div>-->
<!--                            <v-rating v-show="product.rating !== null" :value="product.rating" color="#FED332" background-color="#F04923" dense half-increments readonly size="30"></v-rating>-->
