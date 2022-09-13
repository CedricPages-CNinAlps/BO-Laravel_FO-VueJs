<template>
<!--    <v-container style="display: flex; justify-content: center; flex-direction: column; align-items:center">-->
<!--        <v-autocomplete-->
<!--            v-model="searchSelectValue"-->
<!--            :items="optionsSearch"-->
<!--            :search-input.sync="inputSearch"-->
<!--            item-text="searchInformation"-->
<!--            placeholder="Recherche"-->
<!--            prepend-icon="mdi-magnify"-->
<!--            @focusout="clearData"-->
<!--            color="#079e39"-->
<!--            clearable dense-->
<!--            rounded eager-->
<!--        >-->
<!--            &lt;!&ndash;            solo&ndash;&gt;-->
<!--            <template-->
<!--                slot="selection"-->
<!--                slot-scope="data"-->
<!--            >-->
<!--                <v-chip-->
<!--                    label-->
<!--                    outlined-->
<!--                    large-->
<!--                    :input-value="data.selected"-->
<!--                    @input="data.parent.selectItem(data.item)"-->
<!--                >-->
<!--                    {{ data.item.products.name }}-->
<!--                </v-chip>-->
<!--            </template>-->
<!--            <template slot="no-data">-->
<!--                <v-list-item>-->
<!--                    <v-list-item-title>-->
<!--                        Rechercher une marque ou un produit-->
<!--                    </v-list-item-title>-->
<!--                </v-list-item>-->
<!--            </template>-->
<!--            <template-->
<!--                slot="item"-->
<!--                slot-scope="data"-->
<!--            >-->
<!--                <template v-if="typeof data.item.products !== 'object'">-->
<!--                    <v-list-item-content v-text="data.item.products"></v-list-item-content>-->
<!--                </template>-->
<!--                <template v-else>-->
<!--                    <v-list-item-content>-->
<!--                        <a-->
<!--                            itemprop="potentialAction"-->
<!--                            class="detail"-->
<!--                            style="display: flex;justify-content: space-between; align-items: center; align-content: center"-->
<!--                            :href="path+'/nos-produits/'+data.item.products.urlProduct">-->
<!--                            <v-list-item-avatar tile id="avatarProducts"-->
<!--                                                style="height: 60px !important; width: 60px !important;">-->
<!--                                <v-img contain :src="data.item.products.src" :alt="data.item.products.alt"></v-img>-->
<!--                            </v-list-item-avatar>-->
<!--                            <div class="v-list-item__title">-->
<!--                                <v-list-item-title-->
<!--                                    v-html="data.item.products.name"></v-list-item-title>-->
<!--                                <v-list-item-subtitle v-html="data.item.products.brand"></v-list-item-subtitle>-->
<!--                            </div>-->
<!--                            <v-list-item-avatar id="avatarBrands"-->
<!--                                                style="height: 60px !important; width: 60px !important;">-->
<!--                                <v-img contain :src="data.item.brands.src" :alt="data.item.brands.alt"></v-img>-->
<!--                            </v-list-item-avatar>-->
<!--                        </a>-->
<!--                    </v-list-item-content>-->
<!--                </template>-->
<!--            </template>-->
<!--        </v-autocomplete>-->
<!--        <div style="background-color: orange">-->
            <v-autocomplete
                v-model="selectValueSearch"
                :items="searchOptions"
                :search-input.sync="searchInput"
                item-text="searchInformation"
                placeholder="Recherche"
                prepend-icon="mdi-magnify"
                @focusout="clearData"
                color="#079e39"
                clearable dense
                rounded eager
            >
<!--                <template v-slot:selection="data">-->
<!--                    <v-chip-->
<!--                        v-bind="data.attrs"-->
<!--                        :input-value="data.selected"-->
<!--                        close-->
<!--                        @click="data.select">-->
<!--                        {{ data.item.name }}-->
<!--                    </v-chip>-->
<!--                </template>-->

                <template v-slot:no-data>
                    <v-list-item>
                        <v-list-item-title v-if="searchInput === null || searchInput === ''">
                            Rechercher une marque ou un produit
                        </v-list-item-title>
                        <v-list-item-title v-else>
                            Pas de marques ou de produits correspondant à votre recherche
                        </v-list-item-title>
                    </v-list-item>
                </template>
                <template v-slot:item="data">
                    <template>
                        <a
                            class="detail"
                            style="display: flex;justify-content: space-between; align-items: center; align-content: center; width: -webkit-fill-available !important"
                            :href="data.item.urlProduct ? path+'/nos-produits/'+data.item.urlProduct : path+'/nos-marques/'+data.item.urlBrand">
                            <v-list-item-avatar tile style="height: 60px !important; width: 60px !important;">
                                <v-img contain :src="data.item.src ? data.item.src : '/images/import/other/20220105161852.png'" :alt="data.item.alt ? data.item.alt : 'Pas de logo'"></v-img>
                            </v-list-item-avatar>

                            <v-list-item-content>
                                <v-list-item-title v-html="data.item.name"></v-list-item-title>
                                <v-list-item-subtitle v-html="data.item.brand"></v-list-item-subtitle>
                                <v-list-item-subtitle style="font-size: x-small; font-style: italic"
                                                      v-html="data.item.urlProduct ? 'Produit' :  'Marque'"></v-list-item-subtitle>
                            </v-list-item-content>

                            <v-list-item-avatar
                                v-for="(brand,index) in brandsReco" :key="index"
                                v-if="brand.name === data.item.brand"
                                id="avatarBrands" style="height: 60px !important; width: 60px !important;">
                                <v-img contain :src="brand.src ? brand.src : '/images/import/other/20220105161852.png'" :alt="brand.alt ? brand.alt : 'Pas de logo'"></v-img>
                            </v-list-item-avatar>
                        </a>
                    </template>
                </template>
            </v-autocomplete>
<!--        </div>-->
<!--    </v-container>-->
</template>

<script>
import store from "../../stores/app";
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: "SearchModule",
    data: () => ({
        path: process.env.MIX_APP_URL,
        // searchSelectValue: null,
        // optionsSearch: [],
        // filterSearch: [],
        // inputSearch: null,
        selectValueSearch: null,
        searchOptions: [],
        filterSearch: [],
        searchInput: null,
        brandsReco: [],
        // productsReco: [],
    }),
    watch: {
        // inputSearch: function (newVal, oldVal) {
        //     if (newVal !== oldVal) {
        //         this.generateSearchOptions()
        //     }
        // },
        // searchList: function () {
        //     this.generateSearchOptions()
        // },
        searchInput: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.optionsGenerateSearch()
            }
        },
        listSearch: function () {
            this.optionsGenerateSearch()
        },
    },
    methods: {
        // clearData() {
        //     if (this.inputSearch !== null) {
        //         this.inputSearch = null
        //     }
        // },
        clearData() {
            if (this.searchInput !== null) {
                this.brandsReco = null
                return this.searchInput = null
            }
        },
        // generateSearchOptions() {
        //     this.optionsSearch = []
        //     let search = []
        //     if (this.inputSearch === null) {
        //         // this.concatSearchValues.filter(product => {
        //         // return search.push(product)
        //         return search
        //         // })
        //     } else {
        //         this.concatSearchValues.filter(product => {
        //             if (product.searchInformation.includes(this.inputSearch.replace(/<[^>]*>?/gm, '').toLowerCase())) {
        //                 return search.push(product)
        //             }
        //         })
        //     }
        //     this.optionsSearch = search.sort()
        // },
        optionsGenerateSearch() {
            this.searchOptions = []
            let search = []
            let brands = []
            if (this.searchInput === null || this.searchInput === '' ) {
                return this.searchOptions = search
            } else {
                this.valuesConcatSearch.filter(elements => {
                    if (elements.products.searchInformation.includes(this.searchInput.replace(/<[^>]*>?/gm, '').toLowerCase())
                        || elements.brands.searchInformation.includes(this.searchInput.replace(/<[^>]*>?/gm, '').toLowerCase())
                    ) {
                        search.push(elements.products)
                        brands.push(elements.brands)
                    }
                })
                this.brandsReco = [...new Map(brands.map(item => [item['name'], item])).values()];
                search.unshift(this.brandsReco)
                return this.searchOptions = search.flat()
            }
        },
    },
    computed: {
        // searchList() {
        //     return store.getters['general/searchList']
        // },
       listSearch() {
            return store.getters['general/searchList']
        },
        // concatSearchValues() {
        //     let searchedValues = []
        //     this.searchList.brands.filter(valuesBrands => {
        //         this.searchList.products.filter(valuesProducts => {
        //             if (valuesBrands.name !== null && valuesProducts.brand === valuesBrands.name) {
        //                 let obj = JSON.stringify({
        //                     searchInformation:
        //                         ([valuesBrands.name].toString()).concat(' ', valuesProducts.name, ' ', valuesProducts.description).replace(/<[^>]*>?/gm, '').toLowerCase(),
        //                     brands: valuesBrands,
        //                     products: valuesProducts
        //                 })
        //                 return searchedValues.push(JSON.parse(obj))
        //             }
        //             return searchedValues
        //         })
        //         return searchedValues
        //     })
        //     return searchedValues
        // },
        valuesConcatSearch() {
            let valuesSearched = []
            this.listSearch.brands.filter(valuesBrands => {
                this.listSearch.products.filter(valuesProducts => {
                    if (valuesBrands.name !== null && valuesProducts.brand === valuesBrands.name) {
                        let objSearchBrands = JSON.stringify({
                            searchInformation:
                                ([valuesBrands.name].toString()).concat(' ', valuesBrands.description,' ', valuesProducts.description).replace(/<[^>]*>?/gm, '').toLowerCase(),
                        })
                        let objSearchProducts = JSON.stringify({
                            searchInformation:
                                ([valuesProducts.name].toString()).concat(' ', valuesProducts.description, ' ', valuesProducts.brand,' ', valuesBrands.description).replace(/<[^>]*>?/gm, '').toLowerCase(),
                        })

                        const SearchBrands = JSON.parse(objSearchBrands)
                        const SearchProducts = JSON.parse(objSearchProducts)

                        let obj = JSON.stringify({
                            brands: {...SearchBrands, ...valuesBrands },
                            products: {...SearchProducts, ...valuesProducts },
                        })
                        return valuesSearched.push(JSON.parse(obj))
                    }
                    return valuesSearched
                })
                return valuesSearched
            })
            return valuesSearched
        },
    },
}
</script>

<style scoped>

</style>
