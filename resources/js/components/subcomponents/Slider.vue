<template>
    <v-container class="slider">
        <v-carousel
            class="carousel"
            align="center"
            cycle
            max-height="300"
            hide-delimiter-background
        >

            <v-carousel-item
                v-for="product in products"
                :key="product.id">

                <div class="display-2"
                     align="center"
                     v-html="product.name"></div>

                <v-row>
                    <v-col class="slider-image">
                        <router-link
                            @click.native="$scrollToTop"
                            class="detail"
                            :to="{
                    name:'produit',
                    params:{
                        id:product.id,
                        urlProduct:product.urlProduct,
                        product:product
                    }}">
                            <v-img
                                contain
                                :src="product.src"
                                :alt="product.alt"
                                max-height="300"
                                align="center"
                            />
                        </router-link>
                    </v-col>

                    <v-col
                        class="slider-content"
                        align="center"
                    >
                        <div class="display-1">
                            <div class="title-slider" v-html="product.brand"></div>
                            <div>
                                {{ product.price }} €
                            </div>
                            <v-rating
                                :value="product.rating"
                                color="#FED332"
                                background-color="#F04923"
                                dense
                                half-increments
                                readonly
                                size="30"
                            ></v-rating>
                        </div>

                        <router-link
                            @click.native="$scrollToTop"
                            class="detail"
                            :to="{
                    name:'produit',
                    params:{
                        id:product.id,
                        urlProduct:product.urlProduct,
                        product:product
                    }}">
                            <v-btn
                                class="ma-2 button-slider"
                                depressed
                                elevation="6"
                                color="#11a84b"
                            >
                                Voir plus
                            </v-btn>
                        </router-link>

                    </v-col>

                </v-row>

            </v-carousel-item>
        </v-carousel>
    </v-container>
</template>

<script>
export default {
    name: "Slider",
    props: {
        products: Array
    },
    methods: {
        // handleProductsSlider() {
        //     this.$matomo.addListener()
        //     this.$matomo.trackLink( url, '/catalogue/produit/' + this.products )
        //     console.log( "click slider produit" + this.products.id )
        // }
    }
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

    .slider-content, .slider-image{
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
}

</style>
