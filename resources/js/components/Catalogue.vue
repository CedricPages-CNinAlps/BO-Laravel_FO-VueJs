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
                <v-col cols="2">
                    <label><i>Filtrer par marques :</i></label>
                    <v-select
                        v-model="selectedBrand"
                        :items="selectBrand"
                        dense
                        solo
                    ></v-select>
                </v-col>

                <v-col cols="2">
                    <label><i>Filtrer par catégories :</i></label>
                    <v-select
                        v-model="selectedCategory"
                        :items="selectCategory"
                        dense
                        solo
                    ></v-select>
                </v-col>

                <v-col cols="2">
                    <label><i>Filtrer par métiers :</i></label>
                    <v-select
                        v-model="selectedTrade"
                        :items="selectTrade"
                        dense
                        solo
                    ></v-select>
                </v-col>
            </v-row>

        </v-container>

        <v-container class="section-produits">
            <BlocProduit class="products" v-for="product in productsFilter" :key="product.id" :product="product"/>
            <!--            <BlocProduit class="products" v-for="product in filteredProductsTest" :key="product.id" :product="product"/>-->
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
        selectedBrand: 'Toutes',
        selectedCategory: 'Toutes',
        selectedTrade: 'Tous',
        idPage: 4,
    }),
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
        selectBrand() {
            let brandFiltre = ['Toutes']
            this.productsList.filter(product => {
                brandFiltre.push(product.brand)
            })
            return brandFiltre
        },
        selectCategory() {
            let categoryFiltre = ['Toutes']
            this.productsList.filter(product => {
                categoryFiltre.push(product.category)
            })
            return categoryFiltre
        },
        selectTrade() {
            let tradeFiltre = ['Tous']
            this.productsList.filter(product => {
                tradeFiltre.push(product.trade)
            })
            return tradeFiltre
        },
        filteredProductsTest() {
            if (this.selectedBrand !== 'Toutes') {

                if (this.selectedCategory !== 'Toutes') {

                    if (this.selectedTrade !== 'Tous') {
                        return this.productsList
                            .filter(
                                productBrand => [productBrand.brand].includes(this.selectedBrand))
                            .filter(
                                productCategory => [productCategory.category].includes(this.selectedCategory)
                            )
                            .filter(
                                productTrade => [productTrade.trade].includes(this.selectedTrade)
                            )
                    }

                    return this.productsList
                        .filter(
                            productBrand => [productBrand.brand].includes(this.selectedBrand))
                        .filter(
                            productCategory => [productCategory.category].includes(this.selectedCategory)
                        )
                } else if (this.selectedTrade !== 'Tous') {
                    return this.productsList
                        .filter(
                            productBrand => [productBrand.brand].includes(this.selectedBrand))
                        .filter(
                            productTrade => [productTrade.trade].includes(this.selectedTrade)
                        )
                }

                return this.productsList.filter(
                    productBrand => [productBrand.brand].includes(this.selectedBrand)
                )
            } else if (this.selectedCategory !== 'Toutes') {

                if (this.selectedTrade !== 'Tous') {
                    return this.productsList
                        .filter(
                            productCategory => [productCategory.category].includes(this.selectedCategory))
                        .filter(
                            productTrade => [productTrade.trade].includes(this.selectedTrade)
                        )
                }

                return this.productsList.filter(
                    productCategory => [productCategory.category].includes(this.selectedCategory)
                )
            } else if (this.selectedTrade !== 'Tous') {
                return this.productsList.filter(
                    productTrade => [productTrade.trade].includes(this.selectedTrade)
                )
            } else return this.productsList
        },
        productsFilter() {
            if (this.selectedBrand !== 'Toutes') {

                if (this.selectedCategory !== 'Toutes') {

                    if (this.selectedTrade !== 'Tous') {
                        return this.productsList
                            .filter(
                                productBrand => [productBrand.brand].includes(this.selectedBrand))
                            .filter(
                                productCategory => [productCategory.category].includes(this.selectedCategory)
                            )
                            .filter(
                                productTrade => [productTrade.trade].includes(this.selectedTrade)
                            )
                    }

                    return this.productsList
                        .filter(
                            productBrand => [productBrand.brand].includes(this.selectedBrand))
                        .filter(
                            productCategory => [productCategory.category].includes(this.selectedCategory)
                        )
                } else if (this.selectedTrade !== 'Tous') {
                    return this.productsList
                        .filter(
                            productBrand => [productBrand.brand].includes(this.selectedBrand))
                        .filter(
                            productTrade => [productTrade.trade].includes(this.selectedTrade)
                        )
                }

                return this.productsList.filter(
                    productBrand => [productBrand.brand].includes(this.selectedBrand)
                )
            } else if (this.selectedCategory !== 'Toutes') {

                if (this.selectedTrade !== 'Tous') {
                    return this.productsList
                        .filter(
                            productCategory => [productCategory.category].includes(this.selectedCategory))
                        .filter(
                            productTrade => [productTrade.trade].includes(this.selectedTrade)
                        )
                }

                return this.productsList.filter(
                    productCategory => [productCategory.category].includes(this.selectedCategory)
                )
            } else if (this.selectedTrade !== 'Tous') {
                return this.productsList.filter(
                    productTrade => [productTrade.trade].includes(this.selectedTrade)
                )
            } else return this.productsList
        },
        created() {
            document.title = 'Groupe MO - Catalogue'
            document.querySelector('meta[name="title"]').setAttribute('content', 'Catalogue produits et promotion du Groupe MO')
            document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
            document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, catalogue, produits, catalogue produits, promotions, catalogue promotion')
        }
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
