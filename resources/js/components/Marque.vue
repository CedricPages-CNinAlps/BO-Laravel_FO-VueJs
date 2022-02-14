<template>
    <div class="brand-pages">
        <JumbotronBrand class="title-article"
                        :brandSrc="brand.src"
                        :brandAlt="brand.alt"
        />

        <v-container class="mx-auto my-12 brandID" max-width="1200" itemscope itemtype="https://schema.org/Product">

            <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques" >
                <v-btn class="btn-brand" type="button" color="#079e39" text> Retour aux marques</v-btn>
            </router-link>

            <v-row>
                <v-col
                    cols="6"
                >
                    <v-card-title v-show="brand.category !== null" class="text-center">Catégorie :</v-card-title>
                    <p v-html="brand.category" v-show="brand.category !== null" class="text-center"></p>
                </v-col>

                <v-col
                    cols="6"
                >
                    <v-card-title v-show="brand.trade !== null" class="text-center">Métiers l'utilisant beaucoup :
                    </v-card-title>
                    <p v-html="brand.trade" v-show="brand.trade !== null" class="text-center"></p>
                </v-col>
            </v-row>

            <v-card-text >
                <v-card-title class="text-center">Informations générales</v-card-title>

                <h3 class="my-4 text-center title-brand">
                    <span itemprop="brand">{{ brand.name }}</span>
                </h3>

                <span itemprop="description" v-show="brand.description !== null">
                    <p class="my-4" v-html="brand.description"></p>
                </span>

            </v-card-text>

            <v-card-actions class="button-contact" style="max-width: 344px !important;">
                <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: 'Demande d\'information pour la marque ' + brand.name + '.',
                        msg: 'Bonjour, \n\nje souhaiterais avoir des informations sur les produits de la marque ' + brand.name + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                    <v-img contain :src="brand.src" :alt="brand.alt" style="width: 250px !important;"></v-img>
                    <v-btn class="btn-contact" color="#079e39"
                           elevation="2" large dark outlined rounded
                    >Demande d'information
                    </v-btn>
                </router-link>
            </v-card-actions>
        </v-container>

        <LightJumbotron :sub-title="'Nos produits '+ brand.name"/>

        <v-container class="section-produits">
            <BlocProduitFromMarque class="products"
                                   v-for="product in productsList"
                                   :key="product.id"
                                   v-show="product.brand === brand.name"
                                   :urlBrand=brand.urlBrand
                                   :brand="brand"
                                   :product="product"/>
        </v-container>

        <v-container>
            <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques">
                <v-btn class="btn-brand" type="button" color="#079e39" text> Retour aux marques</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import JumbotronBrand from './subcomponents/JumbotronBrand'
import BlocProduitFromMarque from './subcomponents/BlocProduitFromMarque'
import store from "../stores/app";

export default {
    name: 'Marque',
    components: {JumbotronBrand, LightJumbotron, BlocProduitFromMarque},
    data() {
        return {
            brand: this.brand,
        }
    },
    props: {
        serv: String,
        obj: Array,
        msg: String,
    },
    created() {
        this.brand = this.$route.params.brand
        document.title = 'Groupe MO - Marque ' + this.brand.name
        document.querySelector('meta[name="title"]').setAttribute('content', 'Marque ' + this.brand.name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Marque ' + this.brand.name + ',description : ' + this.brand.description)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Marque ' + this.brand.name + ',' + this.brand.name)
    },
    computed: {
        source() {
            return this.items = [
                {
                    src: this.brand.src || '/images/import/other/20220105155433.png',
                    alt: this.brand.alt || 'no more picture',
                },
            ]
        },
        productsList() {
            return store.getters['content/productsList']
        },
    },
    // mounted() {
    //     if (localStorage.brands) {
    //         this.brands = localStorage.brands;
    //     }
    // },
    // watch: {
    //     brands(newBrands) {
    //         localStorage.brands = newBrands;
    //     }
    // }
}
</script>

<style lang="scss" scoped>
.brand-pages {
    .btn-brand {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .btn-brand:hover {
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

    .section-produits {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-end;
    }

    .detail {
        text-decoration: none;
    }

    .brand-image-slide {
        max-width: 500px !important;
    }

    @media (max-width: 768px) {
        .title-brand .title-brand {
            font-size: 2rem !important;
            line-height: 2.5rem !important;
        }
    }

    @media (max-width: 530px) {
        .brand-image-slide {
            max-width: 400px !important;
        }
    }
}
</style>
