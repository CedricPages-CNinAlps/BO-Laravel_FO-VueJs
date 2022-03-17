<template>
    <div id="catalogue">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <v-row align="center" justify="center">
                <v-col cols="4">
                    <label><i>Rechercher une catégories :</i></label>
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
                    ></v-autocomplete>
                </v-col>

                <v-col cols="4">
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
                    ></v-autocomplete>
                </v-col>

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par marques :</i></label>-->
                <!--                    <v-autocomplete-->
                <!--                        v-model="selectedBrand"-->
                <!--                        :items="selectBrand"-->
                <!--                        color="green darken-3"-->
                <!--                        auto-select-first-->
                <!--                        dense-->
                <!--                        eager-->
                <!--                    ></v-autocomplete>-->
                <!--                </v-col>-->

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par catégories :</i></label>-->
                <!--                    <v-autocomplete-->
                <!--                        v-model="selectedCategory"-->
                <!--                        :items="selectCategory"-->
                <!--                        color="green darken-3"-->
                <!--                        auto-select-first-->
                <!--                        dense-->
                <!--                        eager-->
                <!--                    ></v-autocomplete>-->
                <!--                </v-col>-->

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par métiers :</i></label>-->
                <!--                    <v-autocomplete-->
                <!--                        v-model="selectedTrade"-->
                <!--                        :items="selectTrade"-->
                <!--                        color="green darken-3"-->
                <!--                        auto-select-first-->
                <!--                        dense-->
                <!--                        eager-->
                <!--                    ></v-autocomplete>-->
                <!--                </v-col>-->
            </v-row>
        </v-container>

        <v-container class="section-produits">
            <v-alert
                v-if="(brandParamSelectValue !== null && brandSelectValue === brandParamSelectValue && filterProducts.length === 0) || !alert"
                v-model="alert"
                align="center"
                @click="alert = false"
                shaped
                prominent
                type="warning">
                Nous sommes désolé, nous n'avons pas de produits de la marque <strong
                style="font-size: x-large; text-transform: uppercase;">"{{ brandParamSelectValue }}"</strong> à vous
                présenter sur le site.<br><strong style="font-size: x-large">Mais nous en avons dans nos magasin, venez
                prendre un café et trouver vos produits.</strong>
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
<!--            dismissible-->
            <BlocProduit class="products" v-for="product in filterProducts" :key="product.id" :product="product"/>
            <!--            <BlocProduit class="products" v-for="product in productsFilter" :key="product.id" :product="product"/>-->
        </v-container>

        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />
        </v-container>
    </div>
</template>

<script>
import BlocContent from './subcomponents/BlocContent'
import Jumbotron from './subcomponents/Jumbotron'
import BlocProduit from './subcomponents/BlocProduit'
import store from "../stores/app";

export default {
    name: 'Catalogue',
    components: {BlocProduit, BlocContent, Jumbotron},
    data: () => ({
        idPage: 4,
        // selectedBrand: 'Toutes',
        // selectedCategory: 'Toutes',
        // selectedTrade: 'Tous',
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
        brandParamSelectValue: {type: String, default: null}
    },
    watch: {
        brandSelectValue: function (newVal, oldVal) {
            // console.log('brandSelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.generateTradesOptions()
                this.hydrateProductsFilter()
            }
        },
        categorySelectValue: function (newVal, oldVal) {
            // console.log('categorySelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.hydrateProductsFilter()
            }
        },
        tradeSelectValue: function (newVal, oldVal) {
            // console.log('tradeSelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateCategoriesOptions()
                this.hydrateProductsFilter()
            }
        },
        productsList: function (newVal, oldVal) {
            // console.log('productsList : ', oldVal, ' --> ', newVal)
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilter()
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
            this.filterProducts = []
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
        valueFromBrand() {
            this.brandParamSelectValue !== null ? this.brandSelectValue = this.brandParamSelectValue : this.filterProducts.length === 0 ? this.brandSelectValue = this.brandParamSelectValue : this.brandSelectValue = null
        },
    },
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        productsList() {
            return store.getters['content/productsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        sortAlphabeticProductsList() {
            this.productsListSortByPriorityAndName = this.filterProducts.sort((a, b) =>
                (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0)
            ).sort((a, b) => {return a.priority-b.priority})
            this.filterBrands = this.productsListSortByPriorityAndName
        },
        // selectBrand() {
        //     let brandFiltre = ['Toutes']
        //     let categoryValue = this.selectedCategory
        //     let tradeValue = this.selectedTrade
        //     this.productsList.filter(product => {
        //         if (product.brand !== null && categoryValue === 'Toutes' && tradeValue === 'Tous') {
        //             return brandFiltre.push(product.brand)
        //         } else if (categoryValue === 'Toutes' && tradeValue !== 'Tous') {
        //             [product].map(categoryTrade => {
        //                 if ([categoryTrade.trade].toString().split(',').includes(tradeValue))
        //                     return brandFiltre.push([categoryTrade.brand].toString().split(','))
        //             })
        //         } else if (categoryValue !== 'Toutes' && tradeValue === 'Tous') {
        //             [product].map(tradeCategory => {
        //                 if ([tradeCategory.category].toString().split(',').includes(categoryValue))
        //                     return brandFiltre.push([tradeCategory.brand].toString().split(','))
        //             })
        //         } else if (categoryValue !== 'Toutes' && tradeValue !== 'Tous') {
        //             [product].map(all => {
        //                 if ([all.category].toString().split(',').includes(categoryValue)
        //                     && [all.trade].toString().split(',').includes(tradeValue)
        //                     && all.category !== null && all.trade !== null)
        //                     return brandFiltre.push([all.brand].toString().split(','))
        //             })
        //         }
        //     })
        //     return brandFiltre.flat()
        // },
        // selectCategory() {
        //     let categoryFiltre = ['Toutes']
        //     let tradeValue = this.selectedTrade
        //     this.productsList.filter(product => {
        //         if (product.category !== null && tradeValue === 'Tous') {
        //             categoryFiltre.push(
        //                 [product.category].toString().split(',')
        //             )
        //         } else {
        //             [product].map(categoryTrade => {
        //                 if ([categoryTrade.trade].toString().split(',').includes(tradeValue) && categoryTrade.category !== null)
        //                     return categoryFiltre.push([categoryTrade.category].toString().split(','))
        //             })
        //         }
        //     })
        //     return categoryFiltre.flat()
        // }
        // ,
        // selectTrade() {
        //     let tradeFiltre = ['Tous']
        //     let categoryValue = this.selectedCategory
        //     this.productsList.filter(product => {
        //         if (product.trade !== null && categoryValue === 'Toutes') {
        //             tradeFiltre.push(
        //                 [product.trade].toString().split(',')
        //             )
        //         } else {
        //             [product].map(tradeCategory => {
        //                 if ([tradeCategory.category].toString().split(',').includes(categoryValue) && tradeCategory.trade !== null)
        //                     return tradeFiltre.push([tradeCategory.trade].toString().split(','))
        //             })
        //         }
        //     })
        //     return tradeFiltre.flat()
        // },
        // productsFilter() {
        //     if (this.selectedBrand !== 'Toutes') {
        //
        //         if (this.selectedCategory !== 'Toutes') {
        //
        //             if (this.selectedTrade !== 'Tous') {
        //                 return this.productsList
        //                     .filter(
        //                         productBrand => [productBrand.brand].includes(this.selectedBrand))
        //                     .filter(
        //                         productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
        //                     )
        //                     .filter(
        //                         productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
        //                     )
        //             }
        //
        //             return this.productsList
        //                 .filter(
        //                     productBrand => [productBrand.brand].includes(this.selectedBrand))
        //                 .filter(
        //                     productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
        //                 )
        //         } else if (this.selectedTrade !== 'Tous') {
        //             return this.productsList
        //                 .filter(
        //                     productBrand => [productBrand.brand].includes(this.selectedBrand))
        //                 .filter(
        //                     productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
        //                 )
        //         }
        //
        //         return this.productsList.filter(
        //             productBrand => [productBrand.brand].includes(this.selectedBrand)
        //         )
        //     } else if (this.selectedCategory !== 'Toutes') {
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
        // }
    },
    created() {
        document.title = 'Groupe MO - Catalogue'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, catalogue, produits, catalogue produits, promotions, catalogue promotion')
    },
    mounted() {
        if (0 !== this.productsList.length) {
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateProductsFilter()
            this.valueFromBrand()
        }
        this.productsListSortByPriorityAndName = this.filterProducts.sort((a, b) =>
            (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0)
        ).sort((a, b) => {return a.priority-b.priority})
        this.filterBrands = this.productsListSortByPriorityAndName
    },
}
</script>

<style lang="scss" scoped>
.section-produits {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-evenly;
    align-items: flex-end;
}
</style>
