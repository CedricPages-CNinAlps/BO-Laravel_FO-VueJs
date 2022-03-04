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
                    <label><i>Filtrer par marques :</i></label>
                    <v-autocomplete
                        v-model="selectedBrand"
                        :items="testSelectBrand"
                        color="green darken-3"
                        auto-select-first
                        dense
                        eager
                    ></v-autocomplete>
                </v-col>

                <v-col cols="4">
                    <label><i>Filtrer par catégories :</i></label>
                    <v-autocomplete
                        v-model="selectedCategory"
                        :items="selectCategory"
                        color="green darken-3"
                        auto-select-first
                        dense
                        eager
                    ></v-autocomplete>
                </v-col>

                <v-col cols="4">
                    <label><i>Filtrer par métiers :</i></label>
                    <v-autocomplete
                        v-model="selectedTrade"
                        :items="selectTrade"
                        color="green darken-3"
                        auto-select-first
                        dense
                        eager
                    ></v-autocomplete>
                </v-col>
            </v-row>

<!--            <v-row align="center" justify="center" v-show="selectedCategory !== 'Toutes' || selectedTrade !== 'Tous'">-->
<!--                <v-col cols="4">-->
<!--                    <label><i>Filtrer par marques :</i></label>-->
<!--                    <v-select-->
<!--                        v-model="selectedBrand"-->
<!--                        :items="selectBrand"-->
<!--                        dense-->
<!--                        solo-->
<!--                        eager-->
<!--                    ></v-select>-->
<!--                </v-col>-->
<!--            </v-row>-->
        </v-container>

        <v-container class="section-produits">
            <BlocProduit class="products" v-for="product in productsFilter" :key="product.id" :product="product"/>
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
        selectedBrand: 'Toutes',
        selectedCategory: 'Toutes',
        selectedTrade: 'Tous',
    }),
    watch: {
        selectedBrand: function (newVal, oldVal) {
            console.log(oldVal, '--> ',newVal)
        },
        selectedCategory: function (newVal, oldVal) {
            console.log(oldVal, '--> ',newVal)
        },
        selectedTrade: function (newVal, oldVal) {
            console.log(oldVal, '--> ',val)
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
        testSelectBrand() {
            let brandFiltre = ['Toutes', this.selectedBrand]
            let categoryFiltre = ['Toutes']
            let tradeFiltre = ['Tous']
            let categoryValue = this.selectedCategory
            let tradeValue = this.selectedTrade
            this.productsList.filter(product => {
                if (product.brand !== null) {
                    if (categoryValue === 'Toutes' && tradeValue === 'Tous') {
                        [product].map(all => {
                            return categoryFiltre.push([all.category].toString().split(','))
                                && tradeFiltre.push([all.trade].toString().split(','))
                                && brandFiltre.push([all.brand].toString().split(','))
                        })
                    } else if (categoryValue === 'Toutes' && tradeValue !== 'Tous') {
                        [product].map(categoryTrade => {
                            if ([categoryTrade.trade].toString().split(',').includes(tradeValue))
                                return brandFiltre.push([categoryTrade.brand].toString().split(','))
                        })
                    } else if (categoryValue !== 'Toutes' && tradeValue === 'Tous') {
                        [product].map(tradeCategory => {
                            if ([tradeCategory.category].toString().split(',').includes(categoryValue))
                                return brandFiltre.push([tradeCategory.brand].toString().split(','))
                        })
                    } else if (categoryValue !== 'Toutes' && tradeValue !== 'Tous') {
                        [product].map(all => {
                            if ([all.category].toString().split(',').includes(categoryValue)
                                && [all.trade].toString().split(',').includes(tradeValue)
                                && all.category !== null && all.trade !== null)
                                return brandFiltre.push([all.brand].toString().split(','))
                        })
                    }
                } else {
                    return brandFiltre.push(product.brand)
                }
            })
            return brandFiltre.flat()
            // && categoryFiltre.flat()
            // && tradeFiltre.flat()
        },
        selectBrand() {
            let brandFiltre = ['Toutes']
            let categoryValue = this.selectedCategory
            let tradeValue = this.selectedTrade
            this.productsList.filter(product => {
                if (product.brand !== null && categoryValue === 'Toutes' && tradeValue === 'Tous') {
                    return brandFiltre.push(product.brand)
                } else if (categoryValue === 'Toutes' && tradeValue !== 'Tous') {
                    [product].map(categoryTrade => {
                        if ([categoryTrade.trade].toString().split(',').includes(tradeValue))
                            return brandFiltre.push([categoryTrade.brand].toString().split(','))
                    })
                } else if (categoryValue !== 'Toutes' && tradeValue === 'Tous') {
                    [product].map(tradeCategory => {
                        if ([tradeCategory.category].toString().split(',').includes(categoryValue))
                            return brandFiltre.push([tradeCategory.brand].toString().split(','))
                    })
                } else if (categoryValue !== 'Toutes' && tradeValue !== 'Tous') {
                    [product].map(all => {
                        if ([all.category].toString().split(',').includes(categoryValue)
                            && [all.trade].toString().split(',').includes(tradeValue)
                            && all.category !== null && all.trade !== null)
                            return brandFiltre.push([all.brand].toString().split(','))
                    })
                }
            })
            return brandFiltre.flat()
        },
        selectCategory() {
            let categoryFiltre = ['Toutes']
            let tradeValue = this.selectedTrade
            this.productsList.filter(product => {
                if (product.category !== null && tradeValue === 'Tous') {
                    categoryFiltre.push(
                        [product.category].toString().split(',')
                    )
                } else {
                    [product].map(categoryTrade => {
                        if ([categoryTrade.trade].toString().split(',').includes(tradeValue) && categoryTrade.category !== null)
                            return categoryFiltre.push([categoryTrade.category].toString().split(','))
                    })
                }
            })
            return categoryFiltre.flat()
        }
        ,
        selectTrade() {
            let tradeFiltre = ['Tous']
            let categoryValue = this.selectedCategory
            this.productsList.filter(product => {
                if (product.trade !== null && categoryValue === 'Toutes') {
                    tradeFiltre.push(
                        [product.trade].toString().split(',')
                    )
                } else {
                    [product].map(tradeCategory => {
                        if ([tradeCategory.category].toString().split(',').includes(categoryValue) && tradeCategory.trade !== null)
                            return tradeFiltre.push([tradeCategory.trade].toString().split(','))
                    })
                }
            })
            return tradeFiltre.flat()
        }
        ,
        productsFilter() {
            if (this.selectedBrand !== 'Toutes') {

                if (this.selectedCategory !== 'Toutes') {

                    if (this.selectedTrade !== 'Tous') {
                        return this.productsList
                            .filter(
                                productBrand => [productBrand.brand].includes(this.selectedBrand))
                            .filter(
                                productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
                            )
                            .filter(
                                productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
                            )
                    }

                    return this.productsList
                        .filter(
                            productBrand => [productBrand.brand].includes(this.selectedBrand))
                        .filter(
                            productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
                        )
                } else if (this.selectedTrade !== 'Tous') {
                    return this.productsList
                        .filter(
                            productBrand => [productBrand.brand].includes(this.selectedBrand))
                        .filter(
                            productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
                        )
                }

                return this.productsList.filter(
                    productBrand => [productBrand.brand].includes(this.selectedBrand)
                )
            } else if (this.selectedCategory !== 'Toutes') {

                if (this.selectedTrade !== 'Tous') {
                    return this.productsList
                        .filter(
                            productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory))
                        .filter(
                            productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
                        )
                }

                return this.productsList.filter(
                    productCategory => [productCategory.category].toString().split(',').includes(this.selectedCategory)
                )
            } else if (this.selectedTrade !== 'Tous') {
                return this.productsList.filter(
                    productTrade => [productTrade.trade].toString().split(',').includes(this.selectedTrade)
                )
            } else return this.productsList
        }
    },
    created() {
        document.title = 'Groupe MO - Catalogue'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, catalogue, produits, catalogue produits, promotions, catalogue promotion')
    }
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
