<template>
    <div class="product-pages" itemscope itemtype="https://schema.org/Product">
        <JumbotronProduct id="title-product" :productName="selectProduct[0].name"
                          :productBrand="selectProduct[0].brand"/>
        <v-container class="mx-auto productID" max-width="1200">
            <span itemprop="name" hidden>{{ selectProduct[0].name }}</span>
            <div itemprop="offers" itemtype="https://schema.org/AggregateOffer" itemscope>
                <meta itemprop="priceCurrency" content="EUR"/>
            </div>
            <div class="text-center" itemprop="brand" itemscope itemtype="https://schema.org/Brand">
                <span itemprop="name" hidden>Marque : {{ selectProduct[0].brand }}</span>
                <router-link
                    v-for="brand in brandsList"
                    :key="brand.id"
                    v-if="brand.name === selectProduct[0].brand"
                    @click.native="$scrollToTop"
                    class="detail btn-brand"
                    :to="'/nos-marques/'+brand.urlBrand"
                    itemprop="potentialAction"
                >
                    <span itemprop="url">
                    <v-img
                        itemprop="logo"
                        v-if="brand.name === selectProduct[0].brand && brand.src !== null"
                        center contain width="150" height="100" :src="brand.src"
                        :alt="'Logo marque ' + brand.alt"></v-img>
                        <span v-else-if="brand.name === selectProduct[0].brand"
                              v-safe-html="'Marque '+selectProduct[0].brand"></span>
                    </span>
                </router-link>
            </div>
            <v-rating v-show="selectProduct[0].rating !== null" itemprop="review" align="center"
                      :value="selectProduct[0].rating" color="#FFD51A"
                      background-color="#FFD51A" dense
                      half-increments readonly size="30"></v-rating>

            <!--                        <v-rating v-show="selectProduct[0].rating !== null" itemprop="review" align="center" :value="selectProduct[0].rating" color="#FED332"-->
            <!--                                  background-color="#F04923" dense-->
            <!--                                  half-increments readonly size="30"></v-rating>-->
            <!--            <router-link @click.native="$scrollToTop" class="detail" to="/nos-produits">-->
            <!--                <v-btn class="white&#45;&#45;text" color="#079e39">Retour au catalogue</v-btn>-->
            <!--            </router-link>-->

            <v-row no-gutters>
                <v-col cols="12" sm="6" class="my-4" style="width: 650px">
                    <v-carousel
                        class="sliderImg"
                        cycle
                        hide-delimiters
                        hide-delimiter-background
                        :show-arrows="false"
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
                    <v-row align="center" class="ma-6 miniatures">
                        <div v-for="(item,i) in items"
                             :key="i"
                             v-show="item.src !== null"
                             style="width: 140px"
                        >
                            <v-img itemprop="image" contain height="110" width="90"
                                   :src="item.src"
                                   :alt="item.alt"></v-img>
                        </div>
                    </v-row>
                    <p style="font-size: small !important; text-align: center !important;"><i><sup>*</sup> Images non
                        contractuelles</i></p>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-card-text>
                        <v-card-title class="separtingTitle">Informations générales</v-card-title>

                        <!--                        <v-row align="center" class="my-4">-->
                        <!--                            <p class="grey&#45;&#45;text mx-4">-->
                        <!--                                <span itemprop="review" v-show="selectProduct[0].rating !== null">Note de notre clientèle : {{ selectProduct[0].rating }} / 5</span>-->
                        <!--                            </p>-->
                        <!--                        </v-row>-->

                        <span itemprop="description" v-show="selectProduct[0].description !== null">
                            <p class="my-4" v-safe-html="selectProduct[0].description"></p>
                        </span>

                        <div v-show="selectProduct[0].certification !== null">
                            <v-card-title class="separtingTitle"> Certifications, normes et
                                agréments
                            </v-card-title>
                            <p v-safe-html="selectProduct[0].certification"></p>
                        </div>
                        <!--                        <h4 class="my-3"><span itemprop="award" v-show="selectProduct[0].price !== null">A partir de {{ selectProduct[0].price }} €ht</span></h4>-->

                        <div v-show="selectProduct[0].pdf !== null"
                             style="display: flex;justify-content: center; margin-top: 20px">
                            <v-btn color="#079e39" rounded text large>
                            <span itemprop="potentialAction">
                                <a :href="selectProduct[0].pdf" target="_blank"
                                   style="color:#079e39 !important; text-decoration: none">
<!--                                   :download="'Produit_Groupe-MO_'+selectProduct[0].brand+'_'+selectProduct[0].name+'.pdf'">-->
                                    <v-icon
                                        color="#079e39"
                                        class="pr-5"
                                        large
                                    >mdi-file-document</v-icon>
                                    Fiche fournisseur</a>
                            </span>
                                <!--                                mdi-file-document-->
                            </v-btn>
                        </div>

                    </v-card-text>

                    <v-card-actions class="button-contact" style="width: auto;" itemscrope
                                    itemtype="https://schema.org/ContactPoint">
                        <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: ['Demande de devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '.'],
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop" itemprop="potentialAction">
                            <v-btn class="btn-contact" color="#079e39"
                                   elevation="2" large dark outlined rounded
                                   itemprop="url"
                            >Demande de devis
                            </v-btn>
                        </router-link>
                    </v-card-actions>
                </v-col>
            </v-row>

            <div v-show="selectProduct[0].detail !== null">
                <v-divider class="mx-4"></v-divider>

                <v-card-text>
                    <v-card-title class="separtingTitle">Informations complémentaires</v-card-title>
                    <span itemprop="disambiguatingDescription"><p
                        class="my-4" v-safe-html="selectProduct[0].detail"></p></span>
                </v-card-text>

                <v-card-actions class="button-contact" style="width: auto;" itemscrope
                                itemtype="https://schema.org/ContactPoint">
                    <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: ['Demande de devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '.'],
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour le produit ' + selectProduct[0].name + ' de la marque ' + selectProduct[0].brand + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop" itemprop="potentialAction">
                        <v-btn class="btn-contact" color="#079e39"
                               elevation="2" large dark outlined rounded
                               itemprop="url"
                        >Demande de devis
                        </v-btn>
                    </router-link>
                </v-card-actions>
            </div>

            <router-link @click.native="$scrollToTop" class="detail" to="/nos-produits">
                <v-btn text rounded elevation="1" color="#079e39">Retour au catalogue</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import JumbotronProduct from './subcomponents/JumbotronProduct'
import store from "../stores/app";
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: 'Produit',
    components: {JumbotronProduct, LightJumbotron},
    data() {
        return {
            urlProduct: this.$attrs.urlProduct,
            preprod: import.meta.env.MIX_APP_URL,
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
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        } else {
            document.title = 'Preprod Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        }
        // document.title = 'Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand + ' ,description : ' + this.selectProduct[0].description.replace(/<[^>]*>?/gm, ''))
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ', Produit nom ' + this.selectProduct[0].name + ', marque ' + this.selectProduct[0].brand + ', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée par le Groupe MO, ' + this.selectProduct[0].name + ' commercialisée à l\'agence CMO,  Produit ' + this.selectProduct[0].name + ' commercialisée à l\'agence DMO, Produit ' + this.selectProduct[0].name + ' commercialisée par le Groupe MO,  Produit nom ' + this.selectProduct[0].name + ' agence CMO,  Produit nom ' + this.selectProduct[0].name + ' agence DMO,  Produit ' + this.selectProduct[0].name + ' commercialisée CMO,  Produit ' + this.selectProduct[0].name + ' commercialisée DMO,  Produit ' + this.selectProduct[0].name + ' Groupe MO Saint-Egrève 38120,  Produit ' + this.selectProduct[0].name + ' agence CMO Saint-Egrève 38120,  Produit ' + this.selectProduct[0].name + ' agence DMO Chambéry 73000,  Produit ' + this.selectProduct[0].name + ' CMO Saint-Egrève 38120,  Produit ' + this.selectProduct[0].name + ' DMO Chambéry 73000')
        window.scrollTo(0, document.getElementById('#title-product'))
        this.$vuetify.goTo(0, document.getElementById('#title-product'))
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
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        } else {
            document.title = 'Preprod Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand
        }
        // document.title = 'Groupe MO - ' + this.selectProduct[0].name + 'de la marque ' + this.selectProduct[0].brand        document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand)
        document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ' de la marque ' + this.selectProduct[0].brand + ' ,description : ' + this.selectProduct[0].description.replace(/<[^>]*>?/gm, ''))
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + this.selectProduct[0].name + ', Produit nom ' + this.selectProduct[0].name + ', marque ' + this.selectProduct[0].brand + ', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée par le Groupe MO, ' + this.selectProduct[0].name + ' commercialisée à l\'agence CMO,  Produit ' + this.selectProduct[0].name + ' commercialisée à l\'agence DMO, Produit ' + this.selectProduct[0].name + ' commercialisée par le Groupe MO,  Produit nom ' + this.selectProduct[0].name + ' agence CMO,  Produit nom ' + this.selectProduct[0].name + ' agence DMO,  Produit ' + this.selectProduct[0].name + ' commercialisée CMO,  Produit ' + this.selectProduct[0].name + ' commercialisée DMO,  Produit ' + this.selectProduct[0].name + ' Groupe MO Saint-Egrève 38120,  Produit ' + this.selectProduct[0].name + ' agence CMO Saint-Egrève 38120,  Produit ' + this.selectProduct[0].name + ' agence DMO Chambéry 73000, Produit ' + this.selectProduct[0].name + ' CMO Saint-Egrève 38120,  Produit ' + this.selectProduct[0].name + ' DMO Chambéry 73000')
        window.scrollTo(0, document.getElementById('#title-product'))
        this.$vuetify.goTo(0, document.getElementById('#title-product'))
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
    .title-product {
        text-align: center !important;
    }

    .sliderImg {
        display: flex;
        justify-content: center;
    }

    .miniatures {
        flex-wrap: nowrap;
        justify-content: center
    }

    .button-contact {
        justify-content: center;
    }

    .detail {
        display: flex;
        justify-content: center;
        margin: 20px;
    }

    .separtingTitle {
        justify-content: center;
    }

    .product-image-slide {
        max-width: 500px !important;
    }

    @media (max-width: 680px) {
        .miniatures {
            display: none;
        }
    }

    @media (max-width: 530px) {
        .productID {
            display: flex !important;
            flex-direction: column !important;
        }
        .sliderImg {
            justify-content: center;
        }
    }
}
</style>
