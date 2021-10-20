<template>
    <v-card
        class="mx-auto my-12 product-bloc"
        max-width="374"
    >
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
            height="250"
            :src="product.src"
            :alt="product.alt"
        ></v-img>
        </router-link>

        <v-card-title
            center
            class="title-product"
            v-html="product.name"/>

        <v-card-text>
            <v-row
                align="center"
                class="mx-0 rating"
            >
                <v-rating
                    class="rating"
                    :value="product.rating"
                    color="#FED332"
                    background-color="#F04923"
                    dense
                    half-increments
                    readonly
                    size="30"
                ></v-rating>

                <div class="grey--text ms-4 rating">
                    {{ product.rating }} / 5
                </div>
            </v-row>

            <div class="my-4 text-subtitle-1 brand">Marque : {{ product.brand }}
            </div>

            <div class="description" v-html="product.description"></div>
        </v-card-text>

        <v-card-actions class="button-product">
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
                class="btn-product"
                color="#11a84b"
                text
            >
                Plus d'information
            </v-btn>
            </router-link>
        </v-card-actions>
    </v-card>
</template>

<script>

export default {
    name: "BlocProduit",
    props: {
        product: Object
    },
    methods: {
        // handleProducts() {
        //     this.$matomo.addListener()
        //     this.$matomo.trackLink( url, '/catalogue/produit/' + this.product.urlProduct )
        //     console.log( "click produit" + this.product.urlProduct )
        // }
    }
}
</script>

<style lang="scss" scoped>

.product-bloc {
    margin-top: 20px;
    margin-bottom: 20px;

    .title-product{
        height: 150px;
        justify-content: center;
        text-align: center;
    }

    .rating{
        justify-content: center;
    }

    .brand{
        justify-content: center;
        text-align: center;
    }

    .description{
        justify-content: center;
        text-align: justify;
        height: 155px;
    }

    .button-product {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .btn-product:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11A84B;
        background-color: #00A12C2A;

    }

    .detail{
        text-decoration:none;
    }

    @media only screen and (min-width: 800px) {
        .product-bloc {
            max-width: 350px !important;
        }
    }
}

</style>
