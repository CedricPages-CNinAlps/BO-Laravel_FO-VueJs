<template>
    <v-container style="display: flex; justify-content: center; flex-direction: column; align-items:center">
        <v-autocomplete
            style="max-width: 500px"
            v-model="searchSelectValue"
            :items="optionsSearch"
            :search-input.sync="inputSearch"
            item-text="searchInformation"
            placeholder="Recherche"
            prepend-icon="mdi-magnify"
            color="#079e39"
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
                            class="detail"
                            style="display: flex;justify-content: space-between; align-items: center; align-content: center"
                            :href="path+'/nos-produits/'+data.item.products.urlProduct"
                            @click="dialog = true">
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
    }),
    watch: {
        inputSearch: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateSearchOptions()
            }
        },
        searchList: function () {
            this.generateSearchOptions()
        },
    },
    methods: {
        generateSearchOptions() {
            this.optionsSearch = []
            let search = []
            if (this.inputSearch === null){
                this.concatSearchValues.filter(product => {
                    search.push(product)
                })
            } else {
                this.concatSearchValues.filter(product => {
                    // console.log('inputSearch', this.inputSearch)
                    // console.log('test includes : ', product.searchInformation.includes(this.inputSearch))
                    // console.log('test includes : ', product.searchInformation.includes(this.inputSearch.toLowerCase()) )
                    if (product.searchInformation.includes(this.inputSearch.replace(/<[^>]*>?/gm, '').toLowerCase())) {
                        // console.log('if ', product)
                        return search.push(product)
                    }
                })
            }
            this.optionsSearch = search.sort()
        },
    },
    computed: {
        searchList() {
            return store.getters['general/searchList']
        },
        concatSearchValues() {
            let searchedValues = []
            this.searchList.brands.filter(valuesBrands => {
                this.searchList.products.filter(valuesProducts => {
                    if (valuesBrands.name !== null && valuesProducts.brand === valuesBrands.name) {
                        let obj = JSON.stringify({
                            searchInformation:
                                ([valuesBrands.name].toString()).concat(' ', valuesProducts.name, ' ', valuesProducts.description).replace(/<[^>]*>?/gm, '').toLowerCase(),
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
}
</script>

<style scoped>

</style>
