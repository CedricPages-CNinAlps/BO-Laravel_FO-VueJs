<template>
    <div class="brand-pages" v-if="selectBrand[0]" itemscope itemtype="https://schema.org/Brand">
        <JumbotronBrand class="title-article"
                        :brandSrc="selectBrand[0].src"
                        :brandAlt="selectBrand[0].alt"
                        :brandName="selectBrand[0].name"
        />

        <v-container class="mx-auto brandID" max-width="1200">
            <span itemprop="name" v-html="selectBrand[0].name" hidden></span>

            <v-card-text>
                <!--                <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques">-->
                <!--                    <v-btn class="white&#45;&#45;text" color="#079e39">Retour aux marques</v-btn>-->
                <!--                </router-link>-->

                <!--                <h2 class="text-center">-->
                <!--                    <span itemprop="brand">Présentation de la marque {{ selectBrand[0].name }}</span>-->
                <!--                </h2>-->

                <span itemprop="description" v-show="selectBrand[0].description !== null">
                    <p class="my-4" v-html="selectBrand[0].description"></p>
                </span>

                <!--                <v-row v-if="selectBrand[0].category !== null && selectBrand[0].trade !== null">-->
                <!--                    <v-col cols="4">-->
                <!--                        <p><u>Catégorie de produits :</u>-->
                <!--                            {{ selectBrand[0].category }}</p>-->
                <!--                    </v-col>-->
                <!--                    <v-col cols="4">-->
                <!--                        <p><u>Métiers l'utilisant beaucoup :</u>-->
                <!--                            {{ selectBrand[0].trade }}</p>-->
                <!--                    </v-col>-->
                <!--                </v-row>-->
                <!--                <div v-if="selectBrand[0].category !== null && selectBrand[0].trade !== null">-->
                <!--                    <p v-show="selectBrand[0].category !== null"><u>Catégorie de produits :</u>-->
                <!--                        {{ brandCategories }}</p>-->
                <!--                    <p v-show="selectBrand[0].trade !== null"><u>Métiers l'utilisant beaucoup :</u>-->
                <!--                        {{ brandTrades }}</p>-->
                <!--                </div>-->
                <!--                <div v-else>-->
                <!--                    <p v-show="selectBrand[0].category !== null"><u>Catégorie de produits :</u>-->
                <!--                        {{ brandCategories }}</p>-->
                <!--                    <p v-show="selectBrand[0].trade !== null"><u>Métiers l'utilisant beaucoup :</u>-->
                <!--                        {{ brandTrades }}</p>-->
                <!--                </div>-->
            </v-card-text>
        </v-container>

        <div class="demandeInformation">
            <v-card-actions class="button-contact" style="max-width: 600px !important;">
                <v-row align="center" justify="center" class="mobil-btn">
                    <v-col cols="6" align="center">
                        <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: ['Demande d\'information pour la marque ' + selectBrand[0].name + '.'],
                        msg: 'Bonjour, \n\nje souhaiterais avoir des informations sur les produits de la marque ' + selectBrand[0].name + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                            <v-btn class="btn-contact" color="#079e39" elevation="2" large dark outlined rounded>
                                Demande d'information
                            </v-btn>
                        </router-link>
                    </v-col>
                    <v-col cols="6" align="center">
                        <router-link class="detail"
                                     :to="{name: 'catalogue', params: {brandParamSelectValue: selectBrand[0].name}}"
                                     @click.native="$scrollToTop">
                            <v-btn class="btn-contact" color="#079e39" elevation="2" large dark outlined rounded>
                                Voir les produits
                            </v-btn>
                        </router-link>
                    </v-col>
<!--                    <v-col cols="12" align="center" v-if="selectBrand[0].src !== null">-->
<!--                        <v-img itemscope itemtype="https://schema.org/URL" itemprop="logo" contain-->
<!--                               :src="selectBrand[0].src" :alt="selectBrand[0].alt"-->
<!--                               style="width: 250px !important;"></v-img>-->
<!--                    </v-col>-->
                </v-row>
            </v-card-actions>
        </div>

        <v-container>
            <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques">
<!--                class="white&#45;&#45;text"-->
                <v-btn text rounded elevation="1"
                       color="#079e39">Retour aux marques</v-btn>
            </router-link>


        <v-card-text>
            <div v-if="selectBrand[0].category !== null && selectBrand[0].trade !== null">
                <p v-show="selectBrand[0].category !== null" style="font-size: small !important;"><u>Catégorie de produits :</u>
                    {{ brandCategories }}</p>
                <p v-show="selectBrand[0].trade !== null" style="font-size: small !important;"><u>Métiers l'utilisant beaucoup :</u>
                    {{ brandTrades }}</p>
            </div>
            <div v-else>
                <p v-show="selectBrand[0].category !== null" style="font-size: small !important;"><u>Catégorie de produits :</u>
                    {{ brandCategories }}</p>
                <p v-show="selectBrand[0].trade !== null" style="font-size: small !important;"><u>Métiers l'utilisant beaucoup :</u>
                    {{ brandTrades }}</p>
            </div>
        </v-card-text>
        </v-container>
        <!--            <LightJumbotron :sub-title="'Nos produits '+ selectBrand[0].name"/>-->

        <!--            <v-row align="center" justify="center">-->
        <!--                <v-col cols="4">-->
        <!--                    <label><i>Filtrer par catégories :</i></label>-->
        <!--                    <v-autocomplete-->
        <!--                        v-model="categorySelectValue"-->
        <!--                        :items="optionsCategories"-->
        <!--                        placeholder="Écrivez ou sélectionnez une catégorie"-->
        <!--                        auto-select-first-->
        <!--                        dense-->
        <!--                        eager-->
        <!--                        color="green darken-3"-->
        <!--                        clearable-->
        <!--                    ></v-autocomplete>-->
        <!--                </v-col>-->

        <!--                <v-col cols="4">-->
        <!--                    <label><i>Filtrer par métiers :</i></label>-->
        <!--                    <v-autocomplete-->
        <!--                        v-model="tradeSelectValue"-->
        <!--                        :items="optionsTrades"-->
        <!--                        placeholder="Écrivez ou sélectionnez un métier"-->
        <!--                        auto-select-first-->
        <!--                        dense-->
        <!--                        eager-->
        <!--                        color="green darken-3"-->
        <!--                        clearable-->
        <!--                    ></v-autocomplete>-->
        <!--                </v-col>-->
        <!--            </v-row>-->

        <!--            <v-container class="section-produits">-->
        <!--                <BlocProduitFromMarque class="products"-->
        <!--                                       v-for="product in filterProducts"-->
        <!--                                       :key="product.id"-->
        <!--                                       v-show="product.brand === selectBrand[0].name"-->
        <!--                                       :urlBrand=selectBrand[0].urlBrand-->
        <!--                                       :product="product"/>-->
        <!--            </v-container>-->

        <!--            <v-container>-->
        <!--                <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques">-->
        <!--                    <v-btn class="btn-brand" type="button" color="#079e39" text> Retour aux marques</v-btn>-->
        <!--                </router-link>-->
        <!--            </v-container>-->

    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import JumbotronBrand from './subcomponents/JumbotronBrand'
import BlocProduitFromMarque from './subcomponents/BlocProduitFromMarque'
import store from "../stores/app";
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: 'Marque',
    components: {JumbotronBrand, LightJumbotron, BlocProduitFromMarque},
    data() {
        return {
            brandUrl: this.$attrs.urlBrand,
            categorySelectValue: null,
            tradeSelectValue: null,
            brandParamSelectValue: null,
            optionsCategories: [],
            defaultCategories: 'Pas de catégories disponible',
            optionsTrades: [],
            defaultTrades: 'Pas de métiers disponible',
            filterProducts: [],
            preprod: process.env.MIX_APP_URL,
        }
    },
    props: {
        serv: String,
        obj: Array,
        msg: String,
    },
    watch: {
        categorySelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateTradesOptions()
                this.hydrateProductsFilter()
            }
        },
        tradeSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.hydrateProductsFilter()
            }
        },
        productsList: function (newVal, oldVal) {
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilter()
        }
    },
    methods: {
        generateCategoriesOptions() {
            this.optionsCategories = []
            let categories = []
            this.productsList.filter(product => {
                if (product.category !== null && ([product.trade].toString().includes(this.tradeSelectValue) || this.tradeSelectValue === this.defaultTrades) && product.brand === this.selectBrand[0].name) {
                    return categories.push([product.category].toString().split(','))
                } else if (product.category !== null && this.tradeSelectValue === null && product.brand === this.selectBrand[0].name) {
                    return categories.push([product.category].toString().split(','))
                }
            })
            if (categories.length > 0) {
                this.optionsCategories = categories.flat()
            } else this.optionsCategories = [this.defaultCategories]
        },
        generateTradesOptions() {
            this.optionsTrades = []
            let trades = []
            this.productsList.filter(product => {
                if (product.trade !== null && ([product.category].toString().includes(this.categorySelectValue) || this.categorySelectValue === this.defaultCategories) && product.brand === this.selectBrand[0].name) {
                    return trades.push([product.trade].toString().split(','))
                } else if (product.trade !== null && this.categorySelectValue === null && product.brand === this.selectBrand[0].name) {
                    return trades.push([product.trade].toString().split(','))
                }
            })
            if (trades.length > 0) {
                this.optionsTrades = trades.flat()
            } else this.optionsTrades = [this.defaultTrades]
        },
        hydrateProductsFilter() {
            this.filterProducts = []
            if (this.categorySelectValue === null || this.categorySelectValue === this.defaultCategories) {  // this.categorySelectValue === 'Toutes'
                if (this.tradeSelectValue === null || this.tradeSelectValue === this.defaultTrades) { // this.tradeSelectValue === 'Tous'
                    this.filterProducts = this.productsList
                } else this.filterProducts = this.productsList
                    .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
            } else {
                if (this.tradeSelectValue === null || this.tradeSelectValue === this.defaultTrades) { // this.tradeSelectValue === 'Tous'
                    this.filterProducts = this.productsList
                        .filter(product => [product.category].toString().includes(this.categorySelectValue))
                } else this.filterProducts = this.productsList
                    .filter(product => [product.category].toString().includes(this.categorySelectValue))
                    .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
            }
        },
    },
    created() {
        // document.title = 'Groupe MO - Marque ' + this.selectBrand[0].name;
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Marque ' + this.selectBrand[0].name;
        } else {
            document.title = 'Preprod Groupe MO - Marque ' + this.selectBrand[0].name;
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Marque ' + this.selectBrand[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Présentation de la marque '+ this.selectBrand[0].name+' commercialisée dans les agences CMO DMO EMO du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Marque '+ this.selectBrand[0].name+', '+ this.selectBrand[0].name+', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée à l\'agence EMO, Commercialisée par le Groupe MO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence CMO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence DMO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence EMO,  '+ this.selectBrand[0].name+' commercialisée par le Groupe MO, Marque '+ this.selectBrand[0].name+' agence CMO, Marque '+ this.selectBrand[0].name+' agence DMO, Marque '+ this.selectBrand[0].name+' agence EMO, Marque '+ this.selectBrand[0].name+' commercialisée CMO, Marque '+ this.selectBrand[0].name+' commercialisée DMO, Marque '+ this.selectBrand[0].name+' commercialisée EMO, Marque '+ this.selectBrand[0].name+' Groupe MO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence DMO Chambéry 73000, Marque '+ this.selectBrand[0].name+' agence EMO Sainte-Blandine 38110, Marque '+ this.selectBrand[0].name+' CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' DMO Chambéry 73000, Marque '+ this.selectBrand[0].name+' EMO Sainte-Blandine 38110')
    },
    beforeUpdate() {
        // document.title = 'Groupe MO - Marque ' + this.selectBrand[0].name;
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Le Groupe MO'
        } else {
            document.title = 'Preprod Groupe MO - Le Groupe MO'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Marque ' + this.selectBrand[0].name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Présentation de la marque '+ this.selectBrand[0].name+' commercialisée dans les agences CMO DMO EMO du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Marque '+ this.selectBrand[0].name+', '+ this.selectBrand[0].name+', Commercialisée à l\'agence CMO, Commercialisée à l\'agence DMO, Commercialisée à l\'agence EMO, Commercialisée par le Groupe MO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence CMO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence DMO,  '+ this.selectBrand[0].name+' commercialisée à l\'agence EMO,  '+ this.selectBrand[0].name+' commercialisée par le Groupe MO, Marque '+ this.selectBrand[0].name+' agence CMO, Marque '+ this.selectBrand[0].name+' agence DMO, Marque '+ this.selectBrand[0].name+' agence EMO, Marque '+ this.selectBrand[0].name+' commercialisée CMO, Marque '+ this.selectBrand[0].name+' commercialisée DMO, Marque '+ this.selectBrand[0].name+' commercialisée EMO, Marque '+ this.selectBrand[0].name+' Groupe MO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' agence DMO Chambéry 73000, Marque '+ this.selectBrand[0].name+' agence EMO Sainte-Blandine 38110, Marque '+ this.selectBrand[0].name+' CMO Saint-Egrève 38120, Marque '+ this.selectBrand[0].name+' DMO Chambéry 73000, Marque '+ this.selectBrand[0].name+' EMO Sainte-Blandine 38110')
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        selectBrand() {
            return this.brandsList.filter(brand => this.brandUrl === brand.urlBrand)
        },
        brandCategories() {
            return this.selectBrand[0].category !== null ? this.selectBrand[0].category.replaceAll(',', ', ') : null
        },
        brandTrades() {
            return this.selectBrand[0].trade !== null ? this.selectBrand[0].trade.replaceAll(',', ', ') : null
        }
        // selectCategory() {
        //     let categoryFiltre = ['Toutes']
        //     this.productsList.filter(product => {
        //         if (product.brand === this.selectBrand[0].name && product.category !== null) {
        //             return categoryFiltre.push([product.category].toString().split(','))
        //         }
        //     })
        //     return categoryFiltre.flat()
        // },
        // selectTrade() {
        //     let tradeFiltre = ['Tous']
        //     this.productsList.filter(product => {
        //         if (product.brand === this.selectBrand[0].name && product.trade !== null) {
        //             tradeFiltre.push([product.trade].toString().split(','))
        //         }
        //     })
        //     return tradeFiltre.flat()
        // },
        // productsFilter() {
        //     if (this.selectedCategory !== 'Toutes') {
        //
        //         if (this.selectedTrade !== 'Tous') {
        //             return this.productsList
        //                 .filter(
        //                     productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory))
        //                 .filter(
        //                     productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
        //                 )
        //         }
        //
        //         return this.productsList.filter(
        //             productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
        //         )
        //     } else if (this.selectedTrade !== 'Tous') {
        //         return this.productsList.filter(
        //             productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
        //         )
        //     } else return this.productsList
        // },
    },
    mounted() {
        if (0 !== this.productsList.length) {
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilter()
        }
    },
}
</script>

<style lang="scss" scoped>
.brand-pages {
    .detail {
        display: flex;
        justify-content: center;
        margin: 20px;
    }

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
        display: flex;
        justify-content: center;
        padding-bottom: 20px;
    }

    .demandeInformation {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .section-produits {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-evenly;
        align-items: flex-end;
    }

    .brand-image-slide {
        max-width: 500px !important;
    }

    @media (max-width: 530px) {
        .brand-image-slide {
            max-width: 400px !important;
        }

        .mobil-btn {
            flex-direction: column;
        }

        .detail {
            display: flex;
            justify-content: center;
        }
    }
}
</style>
