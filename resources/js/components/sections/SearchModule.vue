<template>
    <v-container style="display: flex; justify-content: center;">
<!--        <v-autocomplete-->
<!--            v-model="categorySelectValue"-->
<!--            :items="optionsCategories"-->
<!--            placeholder="Recherche"-->
<!--            prepend-icon="mdi-magnify"-->
<!--            color="#079e39"-->
<!--            auto-select-first-->
<!--            clearable dense-->
<!--            solo eager-->
<!--        >-->
        <v-autocomplete
            v-model="searchSelectValue"
            :items="optionsSearch"
            placeholder="Recherche"
            prepend-icon="mdi-magnify"
            color="#079e39"
            auto-select-first
            clearable dense
            solo eager
        >
            <template
                slot="selection"
                slot-scope="data"
            >
                <v-chip
                    :input-value="data.selected"
                    @input="data.parent.selectItem(data.item.products)"
                >
                    <v-avatar>
                        <v-img :src="data.item.products.src"></v-img>
                    </v-avatar>
                    <v-spacer></v-spacer>
                    {{ data.item.products.name }}
                </v-chip>
                <!--                                <span v-text="data.item.products.name"></span>-->
            </template>
            <template slot="no-data">
                <v-list-item>
                    <v-list-item-title>
                        Rechercher une marque ou un produit
                    </v-list-item-title>
                </v-list-item>
            </template>
            <template
                slot="item"
                slot-scope="data"
            >
                <template v-if="typeof data.item.products !== 'object'">
                    <v-list-item-content v-text="data.item.products"></v-list-item-content>
                </template>
                <template v-else>
                    <v-list-item-content>
                        <a
                            itemprop="potentialAction"
                            @change="$scrollToTop"
                            class="detail"
                            style="display: flex;justify-content: space-between; align-items: center; align-content: center"
                            :href="path+'/nos-produits/'+data.item.products.urlProduct">
                            <v-list-item-avatar id="avatarProducts"
                                                style="height: 60px !important; width: 60px !important;">
                                <v-img contain :src="data.item.products.src" :alt="data.item.products.alt"></v-img>
                            </v-list-item-avatar>
                            <div class="v-list-item__title">
                                <v-list-item-title
                                    v-html="data.item.products.name"></v-list-item-title>
                                <v-list-item-subtitle v-html="data.item.brands.name"></v-list-item-subtitle>
                            </div>
                            <v-list-item-avatar id="avatarBrands"
                                                style="height: 60px !important; width: 60px !important;">
                                <v-img contain :src="data.item.brands.src" :alt="data.item.brands.alt"></v-img>
                            </v-list-item-avatar>
                        </a>
                    </v-list-item-content>
                </template>
            </template>
        </v-autocomplete>
<!--        <div class="section-produits">-->
<!--            <BlocProduit-->
<!--                v-for="product in filterProducts"-->
<!--                :key="product.id"-->
<!--                :product="product"-->
<!--            />-->
<!--        </div>-->
    </v-container>
</template>

<script>
import store from "../../stores/app";
import '@mdi/font/css/materialdesignicons.css'
import BlocProduit from "../subcomponents/BlocProduit";

export default {
    name: "SearchModule",
    components: {BlocProduit},
    data: () => ({
        path: process.env.MIX_APP_URL,
        searchBrands: [],
        searchProducts: [],
        // categorySelectValue: null,
        // optionsCategories: [],
        searchSelectValue: null,
        optionsSearch: [],
        // filterProducts: [],
        results: [],
    }),
    watch: {
        // categorySelectValue: function (newVal, oldVal) {
        //     if (newVal !== oldVal) {
        //         this.hydrateProductsFilter()
        //     }
        // },
        // productsList: function () {
        //     this.generateCategoriesOptions()
        //     this.hydrateProductsFilter()
        // },
        searchSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateSearchOptions()
            }
        },
        concatSearchValues: function () {
            this.generateSearchOptions()
        }
    },
    methods: {
        generateSearchOptions() {
            this.optionsSearch = []
            let search = []
            this.concatSearchValues.filter(product => {
                if (product.searchInformation !== null) {
                    return search.push(product)
                    // return search.push([product.searchInformation].includes(this.searchSelectValue))
                }
            })
            this.optionsSearch = search.flat().sort()
        },
        // generateCategoriesOptions() {
        //     this.optionsCategories = []
        //     let categories = []
        //     this.productsList.filter(product => {
        //         if (product.category !== null) {
        //             return categories.push([product.category].toString().split(','))
        //         }
        //     })
        //     this.optionsCategories = categories.flat().sort()
        // },
        // hydrateProductsFilter() {
        //     this.filterProducts = []
        //     if (this.categorySelectValue !== null) {
        //         return this.filterProducts = this.productsList.filter(product => [product.category].toString().includes(this.categorySelectValue))
        //     } else {
        //         return this.filterProducts = this.productsList
        //     }
        // },
    },
    computed: {
        // productsList() {
        //     return store.getters['content/productsList']
        // },
        searchList() {
            return store.getters['general/searchList']
        },
        brands() {
            return this.searchList.brands.filter(Brands => {
                this.searchBrands.push(Brands)
                return Brands
            })
        },
        products() {
            return this.searchList.products.filter(Products => {
                this.searchProducts.push(Products)
                return Products
            })
        },
        concatSearchValues() {
            let searchedValues = []
            this.searchBrands.filter(valuesBrands => {
                this.searchProducts.filter(valuesProducts => {
                    if (valuesBrands.name !== null && valuesProducts.brand === valuesBrands.name) {
                        let obj = JSON.stringify({
                            searchInformation:
                            // ([valuesBrands.name].toString()).concat(' ', valuesBrands.description, ' ', valuesProducts.name, ' ', valuesProducts.description).replace(/<[^>]*>?/gm, ''),
                                ([valuesBrands.name].toString()).concat(' ', valuesProducts.name, ' ', valuesProducts.description).replace(/<[^>]*>?/gm, ''),
                            brands: valuesBrands,
                            products: valuesProducts
                        })
                        return searchedValues.push(JSON.parse(obj))
                    }
                    return searchedValues
                })
                return searchedValues
            })
            return searchedValues
        },
    },
    mounted() {
        // if (0 !== this.productsList.length) {
        //     this.generateCategoriesOptions()
        //     this.hydrateProductsFilter()
        // }
        if (0 !== this.concatSearchValues.length) {
            this.generateSearchOptions()
        }
    },
}
</script>

<style scoped>

</style>
