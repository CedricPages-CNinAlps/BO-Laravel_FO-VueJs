<template>
    <v-hover v-slot="{ hover }">
        <v-card class="product-bloc" max-width="374" height="680" elevation="8">
            <!--        <router-link-->
            <!--            @click.native="$scrollToTop"-->
            <!--            class="detail"-->
            <!--            :to="{-->
            <!--                name: 'produit',-->
            <!--                params: {-->
            <!--                    id: product.id,-->
            <!--                    urlProduct: product.urlProduct,-->
            <!--                },-->
            <!--            }"-->
            <!--        >-->
            <v-img center contain height="250" :src="product.src" :alt="product.alt"
                   style="max-width: 374px !important;"></v-img>

            <!--            <v-card-title center class="title-product" v-html="product.name"/>-->

            <v-card-text>
                <!--                <v-row align="center" class="mx-0 rating" style="max-width: 344px !important;">-->
                <!--                    <v-rating align="center" class="rating" v-show="product.rating !== null"  :value="product.rating" color="#FED332" background-color="#F04923" dense-->
                <!--                              half-increments readonly size="30"></v-rating>-->

                <!--                    <div align="center" class="grey&#45;&#45;text ms-4 rating" v-show="product.rating !== null">{{ product.rating }} / 5</div>-->
                <!--                </v-row>-->
                <v-img class="my-6"
                       v-for="brand in brandsList"
                       :key="brand.id"
                       v-if="brand.name === product.brand"
                       center contain height="50" :src="brand.src" :alt="'Logo marque ' + brand.alt"
                       style="max-width: 374px !important;"></v-img>

                <!--                <div class="my-4 text-subtitle-1 brand" style="max-width: 344px">Marque : {{ product.brand }}</div>-->

                <v-card-title center class="title-product" v-html="product.name"/>
                <!--                <p v-show="product.category !== null" v-html="'Catégorie : ' + product.category"></p>-->
                <!--                <p v-show="product.trade !== null" v-html="'Métier : ' + product.trade"></p>-->


                <div class="description scroller text" id="style" v-html="product.description"
                     style="max-width: 344px"></div>
            </v-card-text>
            <v-fade-transition>
                <router-link
                    @click.native="$scrollToTop"
                    class="detail"
                    :to="{
                name: 'produit',
                params: {
                    id: product.id,
                    urlProduct: product.urlProduct,
                },
            }">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
            </v-fade-transition>
            <!--        </router-link>-->

            <!--        <v-card-actions class="button-product">-->
            <!--            <router-link-->
            <!--                @click.native="$scrollToTop"-->
            <!--                class="detail"-->
            <!--                :to="{-->
            <!--                    name: 'produit',-->
            <!--                    params: {-->
            <!--                        id: product.id,-->
            <!--                        urlProduct: product.urlProduct,-->
            <!--                    },-->
            <!--                }"-->
            <!--            >-->
            <!--                <v-btn class="btn-product" color="#079e39" text> Plus d'information</v-btn>-->
            <!--            </router-link>-->
            <!--        </v-card-actions>-->
        </v-card>
    </v-hover>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'BlocProduit',
    props: {
        product: Object,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
    },
    data: () => ({
        overlay: false,
    }),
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

    .button-product {
        display: flex;
        justify-content: center;
        padding-bottom: 20px;
    }

    .btn-product:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .detail {
        text-decoration: none;
        color: #1a1e21;
        height: -webkit-fill-available;
    }

    @media only screen and (min-width: 800px) {
        .product-bloc {
            max-width: 350px !important;
        }
    }

    /*
    .scroller {
        height: 200px;
        overflow-y: auto;
        scroll-behavior: auto;
    }

    #style::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar {
        width: 3px;
        background-color: #f5f5f5;
    }

    #style::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: #079e39;
    }
     */
}
</style>
