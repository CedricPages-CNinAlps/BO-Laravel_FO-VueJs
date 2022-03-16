<template>
    <div class="product-pages">
        <JumbotronProduct class="title-article" :productName="selectProduct[0].name"
                          :productBrand="selectProduct[0].brand"/>

        <v-container class="mx-auto my-6 productID" max-width="1200" itemscope itemtype="https://schema.org/Product">
            <h3 class="text-center title-brand">
                <span itemprop="brand" hidden>Marque : {{ selectProduct[0].brand }}</span>
                <router-link
                    v-for="brand in brandsList"
                    :key="brand.id"
                    v-if="brand.name === selectProduct[0].brand"
                    @click.native="$scrollToTop"
                    class="detail btn-brand"
                    :to="'/nos-marques/'+brand.urlBrand"
                >
                    <v-img
                        v-if="brand.name === selectProduct[0].brand"
                        center contain height="200" :src="brand.src" :alt="'Logo marque ' + brand.alt"></v-img>
                </router-link>
            </h3>

            <!--            <v-rating v-show="selectProduct[0].rating !== null" itemprop="review" align="center" :value="selectProduct[0].rating" color="#FED332"-->
            <!--                      background-color="#F04923" dense-->
            <!--                      half-increments readonly size="30"></v-rating>-->

            <router-link @click.native="$scrollToTop" class="detail" to="/catalogue">
                <v-btn class="btn-product" type="button" color="#079e39" text> Retour au catalogue</v-btn>
            </router-link>

            <v-row>
                <v-col class="my-4">
                    <v-carousel
                        class="sliderImg"
                        cycle
                        hide-delimiters
                        show-arrows-on-hover
                        interval="2000"
                    >
                        <div v-for="(item,i) in items"
                             :key="i"
                        >
                            <v-carousel-item
                                class="product-image-slide"
                                itemprop="image"
                                v-if="item.src !== null"
                                :src="item.src"
                                :alt="item.alt"
                                contain
                                style="display: flex !important; flex-wrap: wrap !important; align-content: center !important"
                            ></v-carousel-item>
                        </div>
                    </v-carousel>

                    <v-row align="center" class="pa-2 ma-6" style="flex-wrap: nowrap; justify-content: center">
                        <div v-for="(item,i) in items"
                             :key="i"
                             v-show="item.src !== null"
                             style="width: 140px"
                        >
                            <v-img itemprop="image" contain height="125" width="125"
                                   :src="item.src"
                                   :alt="item.alt"></v-img>
                        </div>
                    </v-row>
                </v-col>

                <v-col>
                    <v-card-text>
                        <v-card-title>Informations générales</v-card-title>

                        <!--                        <v-row align="center" class="my-4">-->
                        <!--                            <p class="grey&#45;&#45;text mx-4">-->
                        <!--                                <span itemprop="review" v-show="selectProduct[0].rating !== null">Note de notre clientèle : {{ selectProduct[0].rating }} / 5</span>-->
                        <!--                            </p>-->
                        <!--                        </v-row>-->

                        <v-chip color="#079e39" outlined v-show="selectProduct[0].pdf !== null">
                            <span itemprop="potentialAction">
                                <a :href="selectProduct[0].pdf" target="_blank" style="color:#079e39 !important;">Fiche fournisseur</a></span>
                        </v-chip>

                        <span itemprop="description" v-show="selectProduct[0].description !== null"><p class="my-4"
                                                                                                       v-html="selectProduct[0].description"></p></span>

                        <v-card-title v-show="selectProduct[0].certication !== null"> Certifications, normes et
                            agréments
                        </v-card-title>
                        <p v-html="selectProduct[0].certification" v-show="selectProduct[0].certification !== null"></p>

                        <!--                        <h4 class="my-3"><span itemprop="award" v-show="selectProduct[0].price !== null">A partir de {{ selectProduct[0].price }} €ht</span></h4>-->
                    </v-card-text>

                    <v-card-actions class="button-contact" style="max-width: 344px !important;">
                        <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: 'Demande de devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '.',
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                            <v-btn class="btn-contact" color="#079e39"
                                   elevation="2" large dark outlined rounded
                            >Demande de devis
                            </v-btn>
                        </router-link>
                    </v-card-actions>

                    <v-divider class="mx-4"></v-divider>

                    <v-card-text>
                        <v-card-title>Informations complémentaires</v-card-title>
                        <span itemprop="disambiguatingDescription" v-show="selectProduct[0].detail !== null"><p
                            class="my-4" v-html="selectProduct[0].detail" v-show="selectProduct[0].detail !== null"></p></span>
                    </v-card-text>

                    <v-card-actions class="button-contact" style="max-width: 344px !important;">
                        <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: 'Demande de devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '.',
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + 'pour une quantité de _ _ _ _ _ _. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                            <v-btn class="btn-contact" color="#079e39"
                                   elevation="2" large dark outlined rounded
                            >Demande de devis
                            </v-btn>
                        </router-link>
                    </v-card-actions>
                </v-col>
            </v-row>

            <router-link @click.native="$scrollToTop" class="detail" to="/catalogue">
                <v-btn class="btn-product" type="button" color="#079e39" text> Retour au catalogue</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import JumbotronProduct from './subcomponents/JumbotronProduct'
import store from "../stores/app";
import '@mdi/font/css/materialdesignicons.css'
import SliderRecoProducts from "./subcomponents/SliderRecoProducts";

export default {
    name: 'Produit',
    components: {SliderRecoProducts, JumbotronProduct, LightJumbotron},
    data() {
        return {
            urlProduct: this.$attrs.urlProduct,
            // product: this.product,
        }
    },
    props: {
        serv: String,
        obj: Array,
        msg: String,
    },
    created() {
        this.items = [
            {
                src: this.selectProduct[0].src,
                alt: this.selectProduct[0].alt,
            },
            {
                src: this.selectProduct[0].src1,
                alt: this.selectProduct[0].alt1,
            },
            {
                src: this.selectProduct[0].src2,
                alt: this.selectProduct[0].alt2,
            },
            {
                src: this.selectProduct[0].src3,
                alt: this.selectProduct[0].alt3,
            },
            {
                src: this.selectProduct[0].src4,
                alt: this.selectProduct[0].alt4,
            },
        ]
        document.title = 'Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand + ' ,Prix de ' + this.selectProduct[0].price + '€ ,description : ' + this.selectProduct[0].description)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' ,Marque ' + this.selectProduct[0].brand + ' ,Prix ' + this.selectProduct[0].price + '€ ,Evaluation client ' + this.selectProduct[0].rating + '/5')
    },
    beforeUpdate() {
        // this.product = this.$route.params.product
        this.items = [
            {
                src: this.selectProduct[0].src,
                alt: this.selectProduct[0].alt,
            },
            {
                src: this.selectProduct[0].src1,
                alt: this.selectProduct[0].alt1,
            },
            {
                src: this.selectProduct[0].src2,
                alt: this.selectProduct[0].alt2,
            },
            {
                src: this.selectProduct[0].src3,
                alt: this.selectProduct[0].alt3,
            },
            {
                src: this.selectProduct[0].src4,
                alt: this.selectProduct[0].alt4,
            },
        ]
        document.title = 'Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand + ' ,Prix de ' + this.selectProduct[0].price + '€ ,description : ' + this.selectProduct[0].description)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' ,Marque ' + this.selectProduct[0].brand + ' ,Prix ' + this.selectProduct[0].price + '€ ,Evaluation client ' + this.selectProduct[0].rating + '/5')
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        selectProduct() {
            return this.productsList.filter(product => this.urlProduct === product.urlProduct)
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
    }
}
</script>

<style lang="scss" scoped>
.product-pages {
    .sliderImg {
        display: flex;
        justify-content: center;
    }

    .btn-product {
        margin-top: 5px;
        margin-bottom: 5px;
    }

    .btn-product:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .button-contact {
        /*display: flex;
        justify-content: center;*/
        padding-bottom: 20px;
    }

    /*.btn-contact:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }*/

    .detail {
        text-decoration: none;
    }

    .product-image-slide {
        max-width: 500px !important;
    }

    @media (max-width: 768px) {
        .title-brand .title-product {
            font-size: 2rem !important;
            line-height: 2.5rem !important;
        }
    }

    @media (max-width: 530px) {
        .product-image-slide {
            max-width: 400px !important;
        }
    }
}
</style>
