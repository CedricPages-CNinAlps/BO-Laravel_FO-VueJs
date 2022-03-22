<template>
    <div id="nos-marques">
        <SectionJumbotron :idPage="idPage"/>
<!--        <Jumbotron-->
<!--            v-for="jumbo in jumbotronsList"-->
<!--            :key="jumbo.id"-->
<!--            v-if="jumbo.header_onglets_id === idPage"-->
<!--            :img="jumbo.img"-->
<!--            :alt="jumbo.alt"-->
<!--            :title="jumbo.title"-->
<!--            :content="jumbo.content"-->
<!--        />-->

        <v-container>
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <v-row align="center" justify="center">
                <v-col cols="4" v-show="brandSelectValue === null">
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

                <v-col cols="4" v-show="brandSelectValue === null">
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
            </v-row>
        </v-container>

        <v-container class="section-marques">
            <BlocMarque class="marques" v-for="brand in filterBrands" :key="brand.id" :brand="brand" v-if="brand.src !== '/images/import/other/20220105161852.png'"/>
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
import BlocMarque from './subcomponents/BlocMarque'
import store from "../stores/app";
import SectionJumbotron from "./sections/SectionJumbotron";

export default {
    name: 'NosMarques',
    components: {SectionJumbotron, BlocMarque, BlocContent, Jumbotron},
    store,
    data: () => ({
        idPage: 3,
        brandSelectValue: null,
        categorySelectValue: null,
        tradeSelectValue: null,
        optionsBrands: [],
        // defaultBrands: ['Pas de marques disponible'],
        optionsCategories: [],
        // defaultCategories: ['Pas de catégories disponible'],
        optionsTrades: [],
        // defaultTrades: ['Pas de métiers disponible'],
        filterBrands: [],
        brandsListSortByPriorityAndName: [],
    }),
    watch: {
        brandSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.generateTradesOptions()
                this.hydrateBrandsFilter()
            }
        },
        categorySelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.hydrateBrandsFilter()
            }
        },
        tradeSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateCategoriesOptions()
                this.hydrateBrandsFilter()
            }
        },
        brandsList: function (newVal, oldVal) {
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateBrandsFilter()
        }
    },
    methods: {
        generateBrandsOptions() {
            this.optionsBrands = []
            let brands = []
            this.brandsList.filter(brand => {
                if ([brand.category].toString().includes(this.categorySelectValue) && [brand.trade].toString().includes(this.tradeSelectValue) && brand.src !== '/images/import/other/20220105161852.png') {
                    brands.push(brand.name)
                } else if ([brand.trade].toString().includes(this.tradeSelectValue) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) && brand.src !== '/images/import/other/20220105161852.png') {
                    brands.push(brand.name)
                } else if ([brand.category].toString().includes(this.categorySelectValue) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) && brand.src !== '/images/import/other/20220105161852.png') {
                    brands.push(brand.name)
                } else if ((this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) && brand.src !== '/images/import/other/20220105161852.png') {
                    brands.push(brand.name)
                }
            })
                this.optionsBrands = brands.sort()
        },
        generateCategoriesOptions() {
            this.optionsCategories = []
            let categories = []
            this.brandsList.filter(brand => {
                if (brand.category !== null && [brand.name].toString().includes(this.brandSelectValue) && [brand.trade].toString().includes(this.tradeSelectValue)) {
                    return categories.push([brand.category].toString().split(','))
                } else if (brand.category !== null && [brand.trade].toString().includes(this.tradeSelectValue) && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                    return categories.push([brand.category].toString().split(','))
                } else if (brand.category !== null && [brand.name].toString().includes(this.brandSelectValue) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)) {
                    return categories.push([brand.category].toString().split(','))
                } else if (brand.category !== null && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)) {
                    return categories.push([brand.category].toString().split(','))
                }
            })
                this.optionsCategories = categories.flat().sort()
        },
        generateTradesOptions() {
            this.optionsTrades = []
            let trades = []
            this.brandsList.filter(brand => {
                if (brand.trade !== null && [brand.name].toString().includes(this.brandSelectValue) && [brand.category].toString().includes(this.categorySelectValue)) {
                    return trades.push([brand.trade].toString().split(','))
                } else if (brand.trade !== null && [brand.category].toString().includes(this.categorySelectValue) && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                    return trades.push([brand.trade].toString().split(','))
                } else if (brand.trade !== null && [brand.name].toString().includes(this.brandSelectValue) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null)) {
                    return trades.push([brand.trade].toString().split(','))
                } else if (brand.trade !== null && (this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null)) {
                    return trades.push([brand.trade].toString().split(','))
                }
            })
                this.optionsTrades = trades.flat().sort()
        },
        hydrateBrandsFilter() {
            this.filterBrands = []
            if ((this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList
                    } else this.filterBrands = this.brandsList
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))

                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                    } else this.filterBrands = this.brandsList
                        .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                }
            } else {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                    } else this.filterBrands = this.brandsList
                        .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                    } else this.filterBrands = this.brandsList
                        .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                        .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                }
            }
        },
        updateSortAlphabeticBrandList() {
            this.brandsListSortByPriorityAndName = this.filterBrands.sort((a, b) =>
                (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0)
            ).sort((a, b) => {return a.priority-b.priority})
            this.filterBrands = this.brandsListSortByPriorityAndName
        },
    },
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        brandsList() {
            return store.getters['content/brandsList']
        },
        sortAlphabeticBrandList() {
            this.brandsListSortByPriorityAndName = this.filterBrands.sort((a, b) =>
                (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0)
            ).sort((a, b) => {return a.priority-b.priority})
            this.filterBrands = this.brandsListSortByPriorityAndName
        },
    },
    created() {
        document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendu au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos marques de produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, marques, nos marques, marques produits, marques promotions, catalogue marques')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
    },
    mounted() {
        if (0 !== this.brandsList.length) {
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateBrandsFilter()
        }
        this.brandsListSortByPriorityAndName = this.filterBrands.sort((a, b) =>
                (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0)
        ).sort((a, b) => {return a.priority-b.priority})
        this.filterBrands = this.brandsListSortByPriorityAndName
    },
}
</script>

<style lang="scss" scoped>
.section-marques {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-evenly;
    align-items: center;
}

#category, #trade {
    --tw-ring-color: white !important;
    --tw-ring-shadow: white !important;
}

</style>
