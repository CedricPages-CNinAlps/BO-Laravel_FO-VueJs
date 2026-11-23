<template>
    <v-hover v-slot="{ hover }">
        <v-carousel class="carousel" align="center" cycle interval="2500"
                    elevation="8"
                    hide-delimiters
                    hide-delimiter-background
                    :show-arrows="false">
            <v-carousel-item class="carousel-items" v-for="product in products" :key="product.id">
                <v-row itemscope
                       itemtype="https://schema.org/Product"
                       class="slider-row"
                       style="align-content: center; align-items: center">
                    <h3 itemprop="name" class="active transition-swing" v-safe-html="product.name"></h3>
                    <div itemprop="offers" itemtype="https://schema.org/AggregateOffer" itemscope>
                        <meta itemprop="priceCurrency" content="EUR"/>
                    </div>
                    <v-rating v-show="product.rating !== null" align="center" class="rating" :value="product.rating"
                              color="#FFD51A"
                              background-color="#FFD51A" dense
                              half-increments readonly size="20"></v-rating>
                    <v-col class="slider-image">
                        <v-img itemprop="image" contain :src="product.src" :alt="product.alt"
                               max-height="280"
                               align="center"/>
                    </v-col>
                    <v-col itemprop="brand" itemscope itemtype="https://schema.org/Brand"
                           class="slider-content" align="center">
                        <span itemprop="name" hidden>{{ product.brand }}</span>
                        <v-img
                            itemprop="logo"
                            class="slider-image"
                            v-for="brand in brandsList"
                            :key="brand.id"
                            v-if="brand.name === product.brand"
                            center contain max-height="100" :src="brand.src"
                            :alt="'Logo marque ' + brand.alt"></v-img>
                    </v-col>
                </v-row>
                <v-fade-transition>
                    <!--                    <router-link-->
                    <!--                        itemprop="potentialAction"-->
                    <!--                        @click.native="$scrollToTop"-->
                    <router-link
                        itemprop="potentialAction"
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
                            <v-btn itemprop="url" color="#079e39">Voir plus</v-btn>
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
    data: () => ({
        overlay: false,
    }),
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
    height: 360px !important;
}

@media (max-width: 530px) {
    .slider {
        height: 500px !important;
        width: auto;
    }
}

.carousel {
    margin-top: 20px;
    margin-bottom: 20px;
    //height: 300px !important;
    width: auto;

    .carousel-items {
        width: 1000px !important;
    }

    .slider-content,
    .slider-image {
        width: 50% !important;
    }

    @media (max-width: 1270px) {
        .carousel-items {
            width: 800px !important;
        }
    }

    @media (max-width: 970px) {
        .carousel-items {
            width: 700px !important;
        }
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

        .carousel-items {
            width: 500px !important;
        }

    }

    @media (max-width: 530px) {
        .carousel-items {
            width: 100% !important;

            h3 {
                width: 350px !important;
            }
        }

        .slider-row {
            flex-direction: column;
            justify-content: center;
            width: 400px !important;
        }

        .slider-image {
            width: 50% !important;
        }
    }

}
</style>


<!--                            <div itemprop="award" v-show="product.price !== null">A partir de {{ product.price }} €</div>-->
<!--                            <v-rating v-show="product.rating !== null" :value="product.rating" color="#FED332" background-color="#F04923" dense half-increments readonly size="30"></v-rating>-->
