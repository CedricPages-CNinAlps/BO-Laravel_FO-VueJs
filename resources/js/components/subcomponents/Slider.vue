<template>
    <v-container>
        <v-carousel
            class="carousel"
            cycle
            height="350"
            hide-delimiter-background
        >

            <v-carousel-item
                :src="product.src"
                :alt="product.alt"
                height="100%"
                align="center"
            >

                <v-col
                    class="fill-height"
                    align="center"
                >
                    <div class="display-2" v-html="product.title">
                    </div>
                    <div class="display-1">
                        <div v-html="product.description"></div>
                        <div v-html="product.other_information"></div>
                        <div v-html="product.price €"></div>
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

            </v-carousel-item>
        </v-carousel>
    </v-container>
</template>

<script>
export default {
    name: "Slider",
    props: {
        product: Object
    }
}
</script>

<style lang="scss" scoped>

.carousel{
    margin-top: 20px;
    margin-bottom: 20px;

    .button-slider{
        color: white;
    }

    .detail{
        text-decoration:none;
    }
}

</style>
