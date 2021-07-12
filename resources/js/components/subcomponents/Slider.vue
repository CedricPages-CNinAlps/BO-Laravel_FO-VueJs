<template>
    <v-container>
        <v-carousel
            class="carousel"
            cycle
            height="350"
            hide-delimiter-background
        >

            <v-carousel-item
                v-for="product in products"
                :key="product.id">

                <div class="display-2"
                     align="center"
                     v-html="product.name"></div>

                <v-row >
                    <v-col >
                        <v-img
                            contain
                            :src="product.src"
                            :alt="product.alt"
                            align="center"/>
                    </v-col>

                    <v-col
                        class="information"
                        align="left"
                    >
                        <div class="display-1">
                            <div v-html="product.brand"></div>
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
                        id:id,
                        url_title:url_title,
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
        products: Object
    }
}
</script>

<style lang="scss" scoped>

.carousel {
    margin-top: 20px;
    margin-bottom: 40px;

    .button-slider {
        color: white;
    }

    .detail {
        text-decoration: none;
    }

    .information{

    }
}

</style>
