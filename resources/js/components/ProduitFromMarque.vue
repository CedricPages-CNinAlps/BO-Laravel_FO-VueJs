<template>
    <div class="product-pages">
        <JumbotronProduct class="title-article" :productName="product.name" :productBrand="product.brand"/>

        <v-container class="mx-auto my-12 productID" max-width="1200" itemscope itemtype="https://schema.org/Product">
            <h3 class="my-4 text-center title-brand">
                <span itemprop="brand">Marque : {{ product.brand }}</span>
            </h3>

            <v-rating v-show="product.rating !== null" itemprop="review" align="center" :value="product.rating" color="#FED332"
                      background-color="#F04923" dense
                      half-increments readonly size="30"></v-rating>

            <router-link
                @click.native="$scrollToTop"
                class="detail btn-brand"
                :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                    brand: brand,
                },
            }"
            >
                <v-btn class="btn-product" type="button" color="#079e39" text> Retour à la marque {{ product.brand }}</v-btn>
            </router-link>

<!--            <router-link @click.native="$scrollToTop" class="detail" :to="'/nos-marques/'+ urlBrand" :urlBrand="urlBrand">-->
<!--                <v-btn class="btn-product" type="button" color="#079e39" text> Retour à la marque {{ product.brand }}</v-btn>-->
<!--            </router-link>-->

            <v-row>
                <v-col class="my-4">
                        <v-carousel
                            cycle
                            hide-delimiters
                            show-arrows-on-hover
                            interval="2000"
                        >
                            <v-carousel-item
                                class="product-image-slide"
                                itemprop="image"
                                v-for="(item,i) in items"
                                :key="i"
                                :src="item.src || '/images/import/other/20220105161852.png'"
                                :alt="item.alt || 'no more picture'"
                                contain
                                reverse-transition="fade-transition"
                                transition="fade-transition"
                                style="display: flex !important; flex-wrap: wrap !important; align-content: center !important"
                            ></v-carousel-item>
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

                        <v-row align="center" class="my-4">
                            <p class="grey--text mx-4">
                                <span itemprop="review" v-show="product.rating !== null">Note de notre clientèle : {{ product.rating }} / 5</span>
                            </p>
                        </v-row>

                        <v-chip color="#079e39" outlined v-show="product.pdf !== null">
                            <span itemprop="potentialAction">
                                <a :href="product.pdf" target="_blank" style="color:#079e39 !important;">Fiche fournisseur</a></span>
                        </v-chip>

                        <span itemprop="description" v-show="product.description !== null"><p class="my-4" v-html="product.description"></p></span>

                        <v-card-title v-show="product.certication !== null"> Certifications, normes et agréments</v-card-title>
                        <p v-html="product.certification" v-show="product.certification !== null"></p>

<!--                        <h4 class="my-3"><span itemprop="award" v-show="product.price !== null">A partir de {{ product.price }} €ht</span></h4>-->
                    </v-card-text>

                    <v-card-actions class="button-contact" style="max-width: 344px !important;">
                        <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: 'Demande de devis pour le produit ' + product.name + ' de la marque ' + product.brand + '.',
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + product.name + ' de la marque ' + product.brand + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                            <v-btn class="btn-contact" color="#079e39"
                                elevation="2" large dark outlined rounded
                            >Demande de devis</v-btn>
                        </router-link>
                    </v-card-actions>

                    <v-divider class="mx-4"></v-divider>

                    <v-card-text>
                        <v-card-title>Informations complémentaires</v-card-title>
                        <span itemprop="disambiguatingDescription" v-show="product.detail !== null"><p class="my-4" v-html="product.detail" v-show="product.detail !== null"></p></span>
                    </v-card-text>

                    <v-card-actions class="button-contact" style="max-width: 344px !important;">
                        <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: 'Demande de devis pour le produit ' + product.name + ' de la marque ' + product.brand + '.',
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + product.name + ' de la marque ' + product.brand + 'pour une quantité de _ _ _ _ _ _. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                            <v-btn class="btn-contact" color="#079e39"
                                   elevation="2" large dark outlined rounded
                            >Demande de devis</v-btn>
                        </router-link>
                    </v-card-actions>
                </v-col>
            </v-row>

            <router-link
                @click.native="$scrollToTop"
                class="detail btn-brand"
                :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                    brand: brand,
                },
            }"
            >
                <v-btn class="btn-product" type="button" color="#079e39" text> Retour à la marque {{ product.brand }}</v-btn>
            </router-link>

        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import JumbotronProduct from './subcomponents/JumbotronProduct'

export default {
    name: 'ProduitFromMarque',
    components: {JumbotronProduct, LightJumbotron},
    data() {
        return {
            product: this.product,
            brand: this.brand,
        }
    },
    props: {
        serv: String,
        obj: Array,
        msg: String,
        urlBrand : String
    },
    created() {
        this.product = this.$route.params.product
        this.brand = this.$route.params.brand
        this.items = [
            {
                src: this.product.src,
                alt: this.product.alt,
            },
            {
                src: this.product.src1,
                alt: this.product.alt1,
            },
            {
                src: this.product.src2,
                alt: this.product.alt2,
            },
            {
                src: this.product.src3,
                alt: this.product.alt3,
            },
            {
                src: this.product.src4,
                alt: this.product.alt4,
            },
        ]
        document.title = 'Groupe MO - ' + this.product.name + 'de la marque ' + this.product.brand
        document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.product.name + ' de la marque ' + this.product.brand)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + this.product.name + ' de la marque ' + this.product.brand + ' ,Prix de ' + this.product.price + '€ ,description : ' + this.product.description)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + this.product.name + ' ,Marque ' + this.product.brand + ' ,Prix ' + this.product.price + '€ ,Evaluation client ' + this.product.rating + '/5')
    },
    computed: {
        source() {
            return this.items = [
                {
                    src: this.product.src || '/images/import/other/20220105155433.png',
                    alt: this.product.alt || 'no more picture',
                },
                {
                    src: this.product.src1 || '/images/import/other/20220105155433.png',
                    alt: this.product.alt1 || 'no more picture',
                },
                {
                    src: this.product.src2 || '/images/import/other/20220105155433.png',
                    alt: this.product.alt2 || 'no more picture',
                },
                {
                    src: this.product.src3 || '/images/import/other/20220105155433.png',
                    alt: this.product.alt3 || 'no more picture',
                },
                {
                    src: this.product.src4 || '/images/import/other/20220105155433.png',
                    alt: this.product.alt4 || 'no more picture',
                },
            ]
        }
    }
}
</script>

<style lang="scss" scoped>
.product-pages {
    .btn-product {
        margin-top: 20px;
        margin-bottom: 20px;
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
