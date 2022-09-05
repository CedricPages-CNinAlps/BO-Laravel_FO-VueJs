<template>
    <v-container style="display: flex; justify-content: center; flex-direction: column; align-items:center">
<!--        <v-autocomplete-->
<!--            style="max-width: 400px"-->
<!--            v-model="searchedValue"-->
<!--            :disabled="isUpdating"-->
<!--            :items="concatSearchValues"-->
<!--            placeholder="Recherche"-->
<!--            item-text="searchInformation"-->
<!--            prepend-icon="mdi-magnify"-->
<!--            color="#079e39"-->
<!--            return-object-->
<!--            clearable-->
<!--            solo-->
<!--            dense-->
<!--        >-->
        <h3 class="text-center text-white">Sol 1 : Computed ne s'execute pas - Sans ou avec filtre url done</h3>
        <v-autocomplete
            style="max-width: 400px"
            v-model="searchedValue"
            :items="searchValues"
            placeholder="Recherche"
            item-text="searchInformation"
            prepend-icon="mdi-magnify"
            color="#079e39"
            return-object
            clearable
            solo
            dense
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
                        <!--                        @click.native="$scrollToTop"-->
<!--                        <router-link-->
<!--                            itemprop="potentialAction"-->
<!--                            @change="$scrollToTop"-->
<!--                            class="detail"-->
<!--                            style="display: flex;justify-content: space-between; align-items: center; align-content: center"-->
<!--                            :to="{name: 'produit',params: {urlProduct: data.item.products.urlProduct}}">-->
<!--                        <a-->
<!--                            itemprop="potentialAction"-->
<!--                            @change="$scrollToTop"-->
<!--                            class="detail"-->
<!--                            style="display: flex;justify-content: space-between; align-items: center; align-content: center"-->
<!--                            :href="path+'/nos-produits/'+data.item.products.urlProduct">-->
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
<!--                        </a>-->
                    </v-list-item-content>
                </template>
            </template>
        </v-autocomplete>
    </v-container>
</template>

<script>
import '@mdi/font/css/materialdesignicons.css'
import store from "../../stores/app"

export default {
    name: "SectionSearch",
    data() {
        return {
            searchedValue: null,
            isUpdating: false,
            searchBrands: [],
            searchProducts: [],
            searchValues: [],
            path: process.env.MIX_APP_URL,
        }
    },
    computed: {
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
    watch: {
        // isUpdating(val) {
        //     if (val) {
        //         setTimeout(() => (this.isUpdating = false), 3000)
        //     }
        // },
        searchedValue: function (newVal, oldVal) {
            console.log('searchedValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
            }
        },
    },
    methods: {
        clearAll() {
            this.model.reset()
            this.search.reset()
        }
    }
}
</script>

<style lang="scss" scoped>

@media (max-width: 530px) {
    #avatarProducts #avatarBrands {
        display: none;
    }
}
</style>
