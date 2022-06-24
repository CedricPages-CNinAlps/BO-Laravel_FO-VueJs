<template>
    <div class="catalogue-produits">
        <v-container>
            <v-row class="filter-produits" align="center" justify="center">
                <v-col cols="4">
                    <label><i>Rechercher une catégorie :</i></label>
                    <v-autocomplete
                        id="category-our-brands"
                        v-model="categorySelectValue"
                        :items="optionsCategories"
                        placeholder="Écrivez ou sélectionnez une catégorie"
                        auto-select-first
                        dense
                        eager
                        color="green darken-3"
                        clearable
                        @click="goToFirstPage"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="4" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">
                    <label><i>Rechercher un métier :</i></label>
                    <v-autocomplete
                        id="trade-our-brands"
                        v-model="tradeSelectValue"
                        :items="optionsTrades"
                        placeholder="Écrivez ou sélectionnez un métier"
                        auto-select-first
                        dense
                        eager
                        color="green darken-3"
                        clearable
                        @click="goToFirstPage"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="4">
                    <label><i>Rechercher une marque :</i></label>
                    <v-autocomplete
                        id="brand-our-brands"
                        v-model="brandSelectValue"
                        :items="optionsBrands"
                        placeholder="Écrivez ou sélectionnez une marque"
                        auto-select-first
                        dense
                        eager
                        color="green darken-3"
                        clearable
                        @click="goToFirstPage"
                    ></v-autocomplete>
                </v-col>
            </v-row>
        </v-container>
        <div class="text-center" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">
            <v-pagination
                color="#079e39"
                :value="valuePage"
                v-model="page"
                :length="numberOfPage"
                :total-visible="7"
                prev-icon="mdi-menu-left"
                next-icon="mdi-menu-right"
            />
        </div>
        <v-container class="section-produits">
            <v-alert
                v-if="(brandParamSelectValue !== null && brandSelectValue === brandParamSelectValue && filterProducts.length === 0) || !alert"
                v-model="alert"
                align="center"
                @click="alert = false"
                shaped
                prominent
                type="warning">
                Nous sommes désolé, les produits de la marque <strong
                style="font-size: x-large; text-transform: uppercase;">"{{ brandParamSelectValue }}"</strong> ne sont
                pas encore disponibles sur le site.
                <br><strong style="font-size: x-large">Retrouvez toutes nos références dès aujourd’hui en magasin !<br>Nous
                serons ravis de vous conseiller autour d’un bon café.</strong>
                <v-card-actions style="justify-content: center">
                    <router-link to="/agences" itemprop="targetUrl" @click.native="$scrollToTop" target="_blank">
                        <v-btn style="color: #fb8c00; text-decoration: none"
                               elevation="2"
                               small
                               color="grey lighten-5"
                               rounded> Nos agences
                        </v-btn>
                    </router-link>
                </v-card-actions>
            </v-alert>
            <BlocProduit
                v-for="product in filterProducts"
                :key="product.id"
                :product="product"
            />
        </v-container>
        <div class="text-center" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">
            <v-pagination
                color="#079e39"
                :value="valuePage"
                v-model="page"
                :length="numberOfPage"
                :total-visible="7"
                prev-icon="mdi-menu-left"
                next-icon="mdi-menu-right"
            />
        </div>
    </div>
</template>

<script>
import store from "../../stores/app"
import BlocProduit from "../subcomponents/BlocProduit";
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: "SectionProduits",
    components: {BlocProduit},
    data: () => ({
        page: 1,
        valuePage : null,
        numberProduct: 9,
        numberOfPage: '',
        preprod: process.env.MIX_APP_URL,
        brandSelectValue: null,
        categorySelectValue: null,
        tradeSelectValue: null,
        optionsBrands: [],
        defaultBrands: ['Pas de marques disponible'],
        optionsCategories: [],
        defaultCategories: ['Pas de catégories disponible'],
        optionsTrades: [],
        defaultTrades: ['Pas de métiers disponible'],
        filterProducts: [],
        productsListSortByPriorityAndName: [],
        alert: true,
    }),
    props: {
        brandParamSelectValue: {type: String, default: null},
        categoryParamSelectValue: {type: String, default: null}
    },
    watch: {
        brandSelectValue: function (newVal, oldVal) {
            // console.log('brandSelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.generateTradesOptions()
                this.hydrateProductsFilterBIS()
                this.generateNumberPage()
                }
        },
        categorySelectValue: function (newVal, oldVal) {
            // console.log('categorySelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.hydrateProductsFilterBIS()
                this.generateNumberPage()
                }
        },
        tradeSelectValue: function (newVal, oldVal) {
            // console.log('tradeSelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateCategoriesOptions()
                this.hydrateProductsFilterBIS()
                this.generateNumberPage()
                }
        },
        page: function (newVal, oldVal) {
            // console.log('page : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.generateCategoriesOptions()
                this.hydrateProductsFilterBIS()
                this.generateNumberPage()
                }
        },
        value: function (newVal, oldVal) {
            console.log('value : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.generateCategoriesOptions()
                this.hydrateProductsFilterBIS()
                this.generateNumberPage()
                }
        },
        productsList: function (newVal, oldVal) {
            // console.log('productsList : ', oldVal, ' --> ', newVal)
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilterBIS()
            this.generateNumberPage()
        }
    },
    methods: {
        generateBrandsOptions() {
            this.optionsBrands = []
            let brands = []
            this.productsList.filter(product => {
                if ([product.category].toString().includes(this.categorySelectValue) && [product.trade].toString().includes(this.tradeSelectValue)) {
                    brands.push([product.brand].sort())
                } else if ([product.trade].toString().includes(this.tradeSelectValue) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null)) {
                    brands.push([product.brand].sort())
                } else if ([product.category].toString().includes(this.categorySelectValue) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)) {
                    brands.push([product.brand].sort())
                } else if ((this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)) {
                    brands.push([product.brand].sort())
                }
            })
            if (brands.length > 0) {
                this.optionsBrands = brands.flat().sort()
            } else this.optionsBrands = this.defaultBrands
        },
        generateCategoriesOptions() {
            this.optionsCategories = []
            let categories = []
            this.productsList.filter(product => {
                if (product.category !== null && [product.brand].toString().includes(this.brandSelectValue) && [product.trade].toString().includes(this.tradeSelectValue)) {
                    return categories.push([product.category].toString().split(','))
                } else if (product.category !== null && [product.trade].toString().includes(this.tradeSelectValue) && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                    return categories.push([product.category].toString().split(','))
                } else if (product.category !== null && [product.brand].toString().includes(this.brandSelectValue) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)) {
                    return categories.push([product.category].toString().split(','))
                } else if (product.category !== null && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)) {
                    return categories.push([product.category].toString().split(','))
                }
            })
            if (categories.length > 0) {
                this.optionsCategories = categories.flat().sort()
            } else this.optionsCategories = this.defaultCategories
        },
        generateTradesOptions() {
            this.optionsTrades = []
            let trades = []
            this.productsList.filter(product => {
                if (product.trade !== null && [product.brand].toString().includes(this.brandSelectValue) && [product.category].toString().includes(this.categorySelectValue)) {
                    return trades.push([product.trade].toString().split(','))
                } else if (product.trade !== null && [product.category].toString().includes(this.categorySelectValue) && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                    return trades.push([product.trade].toString().split(','))
                } else if (product.trade !== null && [product.brand].toString().includes(this.brandSelectValue) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null)) {
                    return trades.push([product.trade].toString().split(','))
                } else if (product.trade !== null && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null)) {
                    return trades.push([product.trade].toString().split(','))
                }
            })
            if (trades.length > 0) {
                this.optionsTrades = trades.flat().sort()
            } else this.optionsTrades = this.defaultTrades
        },
        hydrateProductsFilter() {
            if ((this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .filter(product => [product.category].toString().includes(this.categorySelectValue))
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.category].toString().includes(this.categorySelectValue))
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                }
            } else {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                            .filter(product => [product.category].toString().includes(this.categorySelectValue))
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                        .filter(product => [product.category].toString().includes(this.categorySelectValue))
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                }
            }
        },
        hydrateProductsFilterBIS() {
            this.filterProducts = []
            let startValue = (this.numberProduct * this.page) - this.numberProduct
            let finalValue = (this.numberProduct * this.page)
            // console.log('startValue --> '+ startValue, 'finalValue --> '+ finalValue)
            if ((this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .slice(startValue, finalValue)
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .filter(product => [product.category].toString().includes(this.categorySelectValue))
                            .slice(startValue, finalValue)
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.category].toString().includes(this.categorySelectValue))
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                }
            } else {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .filter(product => [product.brand].includes(this.brandSelectValue))
                            .slice(startValue, finalValue)
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterProducts = this.productsList
                            .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                            .filter(product => [product.category].toString().includes(this.categorySelectValue))
                            .slice(startValue, finalValue)
                    } else this.filterProducts = this.productsList
                        .filter(product => [product.brand].toString().includes(this.brandSelectValue))
                        .filter(product => [product.category].toString().includes(this.categorySelectValue))
                        .filter(product => [product.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                }
            }
        },
        valueFromBrand() {
            this.brandParamSelectValue !== null ? this.brandSelectValue = this.brandParamSelectValue : this.filterProducts.length === 0 ? this.brandSelectValue = this.brandParamSelectValue : this.brandSelectValue = null
        },
        valueFromHome() {
            this.categoryParamSelectValue !== null ? this.categorySelectValue = this.categoryParamSelectValue : this.filterProducts.length === 0 ? this.categorySelectValue = this.categoryParamSelectValue : this.categorySelectValue = null
        },
        // reset() {
        //     this.$data.selected.reset()
        // },
        generateNumberPage() {
            this.numberOfPage = Math.ceil(this.productsList.length / this.numberProduct)
            let number = []
            this.productsList.filter(product => {
                if ([product.brand].toString().includes(this.brandSelectValue) || [product.category].toString().includes(this.categorySelectValue) || [product.trade].toString().includes(this.tradeSelectValue)) {
                    number.push([product])
                    number.length > this.numberProduct ? this.numberOfPage = Math.ceil(number.length / this.numberProduct) : this.numberOfPage = 1
                }
            })
        },
        goToFirstPage() {
            if (this.brandSelectValue !== null) {
                this.page = 1
            }
            else if (this.categorySelectValue !== null) {
                this.page = 1
            }
            else if (this.tradeSelectValue !== null) {
                this.page = 1
            }
        }
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        sortAlphabeticProductsList() {
            this.productsListSortByPriorityAndName = this.filterProducts
                .sort((a, b) => {
                    return Math.random() - 0.5
                })
                // .sort((a, b) =>
                // (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0))
                .sort((a, b) => {
                    return a.priority - b.priority
                })
            this.filterBrands = this.productsListSortByPriorityAndName
        },
    },
    mounted() {
        if (0 !== this.productsList.length) {
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilterBIS()
            this.valueFromBrand()
            this.valueFromHome()
            this.generateNumberPage()
        }
        this.productsListSortByPriorityAndName = this.filterProducts
            .sort((a, b) => {
                return Math.random() - 0.5
            })
            // .sort((a, b) =>
            // (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0))
            .sort((a, b) => {
                return a.priority - b.priority
            })
        this.filterBrands = this.productsListSortByPriorityAndName
    },
}
</script>

<style scoped>
.section-produits {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
    align-items: center;
}

@media (max-width: 960px) {
    .section-produits {
        justify-content: center;
    }
}

@media (max-width: 600px) {
    .filter-produits {
        flex-direction: column;
    }

    .col {
        max-width: 100% !important;
    }
}
</style>
