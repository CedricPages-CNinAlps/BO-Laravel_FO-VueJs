<template>
    <v-card class="product-bloc" max-width="374" height="760" elevation="8">
        <router-link
            @click.native="$scrollToTop"
            class="detail"
            :to="{
                name: 'produitMarque',
                params: {
                    id: product.id,
                    urlProduct: product.urlProduct,
                },
            }"
        >
            <v-img center contain height="250" :src="product.src" :alt="product.alt" style="max-width: 374px !important;"></v-img>

<!--            <v-card-title center class="title-product" v-safe-html="product.name"/>-->

            <v-card-text>
<!--                <v-row align="center" class="mx-0 rating" style="max-width: 344px !important;">-->
<!--                    <v-rating align="center" class="rating" v-show="product.rating !== null"  :value="product.rating" color="#FED332" background-color="#F04923" dense-->
<!--                              half-increments readonly size="30"></v-rating>-->

<!--                    <div align="center" class="grey&#45;&#45;text ms-4 rating" v-show="product.rating !== null">{{ product.rating }} / 5</div>-->
<!--                </v-row>-->
                <v-img class="my-6"
                       v-for="brand in brandsList"
                       :key="brand.id"
                       v-show="brand.name === product.brand"
                       center contain height="50" :src="brand.src" :alt="'Logo marque ' + brand.alt" style="max-width: 374px !important;"></v-img>

                <v-card-title center class="title-product" v-safe-html="product.name"/>

                <!--                <div class="my-4 text-subtitle-1 brand" style="max-width: 344px">Marque : {{ product.brand }}</div>-->

                <div class="description scroller" id="style" v-safe-html="product.description" style="max-width: 344px"></div>
            </v-card-text>
        </router-link>

        <v-card-actions class="button-product">
            <router-link
                @click.native="$scrollToTop"
                class="detail"
                :to="{
                    name: 'produitMarque',
                    params: {
                        id: product.id,
                        urlProduct: product.urlProduct,
                    },
                }"
            >
                <v-btn class="btn-product" color="#079e39" text> Plus d'information</v-btn>
            </router-link>
        </v-card-actions>
    </v-card>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'BlocProduitFromMarque',
    props: {
        product: Object,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
    },
}
</script>

<style lang="scss" scoped>
.product-bloc {
    margin-top: 20px;
    margin-bottom: 20px;
    display: block;
    align-items: end;
    justify-items: center;
    padding-top: 20px;

    .title-product {
        height: 100px;
        justify-content: center;
        text-align: center;
    }

    .rating {
        justify-content: center;
    }

    .brand {
        justify-content: center;
        text-align: center;
    }

    .description {
        justify-content: center;
        text-align: justify;
        height: 155px;
        padding-right: 10px;
    }

    @media only screen and (min-width: 800px) {
        .product-bloc {
            max-width: 350px !important;
        }
    }
}
</style>
