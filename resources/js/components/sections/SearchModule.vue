<template>
    <v-container style="display: flex; justify-content: center; flex-direction: column; align-items:center">
        <h3 class="text-center">Sol 2 : Computed done - Sans filtre url done - Avec filtre url none</h3>
        <v-autocomplete
            style="max-width: 400px"
            v-model="searchSelectValue"
            :items="optionsSearch"
            :search-input.sync="inputSearch"
            item-text="searchInformation"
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
                    label
                    outlined
                    large
                    :input-value="data.selected"
                    @input="data.parent.selectItem(data.item)"
                >
                    {{ data.item.products.name }}
                </v-chip>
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
                            @change.native="$scrollToTop"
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
                                <v-list-item-subtitle v-html="data.item.products.brand"></v-list-item-subtitle>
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
        searchSelectValue: null,
        optionsSearch: [],
        filterSearch: [],
        inputSearch: null,
        isLoading: false,
    }),
    watch: {
        inputSearch: function (newVal, oldVal) {
            // console.log('inputSearch oldVal : ' + oldVal + ' ==> ' + newVal)
            if (newVal !== oldVal) {
                this.generateSearchOptions()
            }
        },
        searchList: function () {
            this.generateSearchOptions()
            // this.hydrateSearchFilter()
        }
    },
    methods: {
        generateSearchOptions() {
            this.optionsSearch = []
            let search = []
            this.concatSearchValues.filter(product => {
                if (product.searchInformation.includes(this.searchSelectValue)) {
                    return search.push(product)
                    // return search.push([product.searchInformation].includes(this.searchSelectValue))
                } else return search.push(product)
            })
            return this.optionsSearch = search.flat().sort()
        },
        // hydrateSearchFilter() {
        //     this.filterSearch = []
        //     if (this.searchSelectValue !== null) {
        //         this.filterSearch = this.concatSearchValues.filter(product => {
        //             if (product.searchInformation.includes(this.searchSelectValue)) {
        //                 return product.products
        //             }
        //         })
        //     } else {
        //         return this.filterSearch = this.concatSearchValues.filter(product => product.products)
        //     }
        // }
    },
    computed: {
        searchList() {
            return store.getters['general/searchList']
        },
        // brands() {
        //     console.log('searchList in brands ' + this.searchList)
        //     return this.searchList.brands.filter(Brands => {
        //         this.searchBrands.push(Brands)
        //         console.log('Brands ' + Brands)
        //         return Brands
        //     })
        // },
        // products() {
        //     console.log('searchList in products ' + this.searchList)
        //     return this.searchList.products.filter(Products => {
        //         this.searchProducts.push(Products)
        //         console.log('Products ' + Products)
        //         return Products
        //     })
        // },
        concatSearchValues() {
            // console.log('searchList in concat ' + this.searchList)
            let searchedValues = []
            // this.searchBrands.filter(valuesBrands => {
            //     this.searchProducts.filter(valuesProducts => {

            this.searchList.brands.filter(valuesBrands => {
                this.searchList.products.filter(valuesProducts => {
                    if (valuesBrands.name !== null && valuesProducts.brand === valuesBrands.name) {
                        let obj = JSON.stringify({
                            searchInformation:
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
        if (0 !== this.concatSearchValues.length) {
            this.generateSearchOptions()
            // this.hydrateSearchFilter()
        }
    },
    // created() {
    //     if (0 !== this.concatSearchValues.length) {
    //         this.generateSearchOptions()
    //         // this.hydrateSearchFilter()
    //     }
    // },
}
</script>

<style scoped>

</style>
