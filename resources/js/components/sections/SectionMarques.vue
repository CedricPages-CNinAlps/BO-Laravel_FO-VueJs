<template>
    <!-- Toutes les marques : filtres catégorie / métier / marque, logos paginés (36 par page) -->
    <section class="section">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('marques.liste.titre', activateBrandsList.length)" :sur-titre="$texte('marques.liste.sur')"/>
            <div class="filtres" v-revele>
                <div v-if="brandSelectValue === null || tradeSelectValue === null">
                    <label class="champ-libelle" for="category-our-brands">Catégorie</label>
                    <v-autocomplete id="category-our-brands" v-model="categorySelectValue" :items="optionsCategories"
                                    placeholder="Toutes les catégories" auto-select-first eager clearable hide-details
                                    @update:model-value="goToFirstPage"></v-autocomplete>
                </div>
                <div v-if="brandSelectValue === null || categorySelectValue === null">
                    <label class="champ-libelle" for="trade-our-brands">Métier</label>
                    <v-autocomplete id="trade-our-brands" v-model="tradeSelectValue" :items="optionsTrades"
                                    placeholder="Tous les métiers" auto-select-first eager clearable hide-details
                                    @update:model-value="goToFirstPage"></v-autocomplete>
                </div>
                <div>
                    <label class="champ-libelle" for="brand-our-brands">Marque</label>
                    <v-autocomplete id="brand-our-brands" v-model="brandSelectValue" :items="optionsBrands"
                                    placeholder="Toutes les marques" auto-select-first eager clearable hide-details
                                    @update:model-value="goToFirstPage"></v-autocomplete>
                </div>
            </div>
            <v-pagination v-if="numberOfPage > 1" class="pagination" v-model="page" :length="numberOfPage" :total-visible="7"/>
            <TransitionGroup tag="div" name="liste" class="grille grille--logos">
                <BlocMarque v-for="brand in filterBrands" :key="brand.id" :brand="brand"/>
            </TransitionGroup>
            <v-pagination v-if="numberOfPage > 1" class="pagination" v-model="page" :length="numberOfPage" :total-visible="7"/>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import BlocMarque from "../subcomponents/BlocMarque"
import SectionSubTitle from "./SectionSubTitle"
import {unique} from "../../design/listes"

export default {
    name: "SectionMarques",
    components: {BlocMarque, SectionSubTitle},
    data: () => ({
        page: 1,
        numberBrand: 36,
        numberOfPage: 1,
        preprod: import.meta.env.MIX_APP_URL,
        brandSelectValue: null,
        categorySelectValue: null,
        tradeSelectValue: null,
        optionsBrands: [],
        optionsCategories: [],
        optionsTrades: [],
        filterBrands: [],
    }),
    watch: {
        brandSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.generateTradesOptions()
                this.hydrateBrandsFilter()
                this.generateNumberPage()
                // this.sortAlphabeticBrandList()
            }
        },
        categorySelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.hydrateBrandsFilter()
                this.generateNumberPage()
                // this.sortAlphabeticBrandList()
            }
        },
        tradeSelectValue: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateCategoriesOptions()
                this.hydrateBrandsFilter()
                this.generateNumberPage()
                // this.sortAlphabeticBrandList()
            }
        },
        activateBrandsList: function (newVal, oldVal) {
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateBrandsFilter()
            this.generateNumberPage()
            // this.sortAlphabeticBrandList()
        },
        page: function (newVal, oldVal) {
            // console.log('page : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.generateCategoriesOptions()
                this.hydrateBrandsFilter()
                this.generateNumberPage()
                // this.sortAlphabeticBrandList()
            }
        },
    },
    methods: {
        generateBrandsOptions() {
            this.optionsBrands = []
            let brands = []
            this.activateBrandsList.filter(brand => {
                if ([brand.category].toString().includes(this.categorySelectValue) && [brand.trade].toString().includes(this.tradeSelectValue)
                    // && brand.src !== '/images/import/other/20220105161852.png'
                ) {
                    brands.push(brand.name)
                } else if ([brand.trade].toString().includes(this.tradeSelectValue) && (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null)
                    // && brand.src !== '/images/import/other/20220105161852.png'
                ) {
                    brands.push(brand.name)
                } else if ([brand.category].toString().includes(this.categorySelectValue) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)
                    // && brand.src !== '/images/import/other/20220105161852.png'
                ) {
                    brands.push(brand.name)
                } else if ((this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) && (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null)
                    // && brand.src !== '/images/import/other/20220105161852.png'
                ) {
                    brands.push(brand.name)
                }
            })
            this.optionsBrands = unique(brands)
        },
        generateCategoriesOptions() {
            this.optionsCategories = []
            let categories = []
            this.activateBrandsList.filter(brand => {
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
            this.optionsCategories = unique(categories.flat())
        },
        generateTradesOptions() {
            this.optionsTrades = []
            let trades = []
            this.activateBrandsList.filter(brand => {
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
            this.optionsTrades = unique(trades.flat())
        },
        hydrateBrandsFilter() {
            this.filterBrands = []
            let startValue = (this.numberBrand * this.page) - this.numberBrand
            let finalValue = (this.numberBrand * this.page)
            // console.log('startValue --> ' + startValue, 'finalValue --> ' + finalValue)
            if ((this.brandSelectValue === this.defaultBrands || this.brandSelectValue === null)) {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.activateBrandsList
                            // .filter(brand => brand.src !== '/images/import/other/20220105161852.png')
                            .slice(startValue, finalValue)
                    } else this.filterBrands = this.activateBrandsList
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.activateBrandsList
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                            .slice(startValue, finalValue)
                    } else this.filterBrands = this.activateBrandsList
                        .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                }
            } else {
                if (this.categorySelectValue === this.defaultCategories || this.categorySelectValue === null) {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.activateBrandsList
                            .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                            .slice(startValue, finalValue)
                    } else this.filterBrands = this.activateBrandsList
                        .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                } else {
                    if (this.tradeSelectValue === this.defaultTrades || this.tradeSelectValue === null) {
                        this.filterBrands = this.activateBrandsList
                            .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                            .slice(startValue, finalValue)
                    } else this.filterBrands = this.activateBrandsList
                        .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                        .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                        .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                        .slice(startValue, finalValue)
                }
            }
        },
        generateNumberPage() {
            // let tall = this.activateBrandsList.filter(brand => brand.src !== '/images/import/other/20220105161852.png')
            let tall = this.activateBrandsList
            this.numberOfPage = Math.ceil(tall.length / this.numberBrand)
            let number = []
            this.activateBrandsList.filter(brands => {
                if (
                    ([brands.name].toString().includes(this.brandSelectValue) && [brands.category].toString().includes(this.categorySelectValue)) ||
                    ([brands.name].toString().includes(this.brandSelectValue) && [brands.trade].toString().includes(this.tradeSelectValue)) ||
                    ([brands.category].toString().includes(this.categorySelectValue) && [brands.trade].toString().includes(this.tradeSelectValue))
                    || ([brands.name].toString().includes(this.brandSelectValue) && [brands.category].toString().includes(this.categorySelectValue) && [brands.trade].toString().includes(this.tradeSelectValue))
                ) {
                    number.push([brands]
                        .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                        .filter(category => [category.category].toString().includes(this.categorySelectValue))
                        .filter(category => [category.trade].toString().includes(this.tradeSelectValue)))
                    number.length > this.numberBrand ? this.numberOfPage = Math.ceil(number.length / this.numberBrand) : this.numberOfPage = 1
                } else if (
                    ([brands.name].toString().includes(this.brandSelectValue) && this.categorySelectValue === null && this.tradeSelectValue === null) ||
                    ([brands.category].toString().includes(this.categorySelectValue) && this.brandSelectValue === null && this.tradeSelectValue === null) ||
                    ([brands.trade].toString().includes(this.tradeSelectValue) && this.categorySelectValue === null && this.brandSelectValue === null)
                ) {
                    number.push([brands])
                    number.length > this.numberBrand ? this.numberOfPage = Math.ceil(number.length / this.numberBrand) : this.numberOfPage = 1
                }
            })
        },
        goToFirstPage() {
            if (this.brandSelectValue !== null) {
                this.page = 1
            } else if (this.categorySelectValue !== null) {
                this.page = 1
            } else if (this.tradeSelectValue !== null) {
                this.page = 1
            }
        },
        // sortAlphabeticBrandList() {
        //     return this.filterBrands
        //         .sort((a, b) => {
        //             return Math.random() - 0.5
        //         })
        //         // .sort((a, b) =>
        //         // (a.name > b.name) ? 1 : ((b.name > a.name) ? -1 : 0)
        //         // )
        //         .sort((a, b) => {
        //             return a.priority - b.priority
        //         })
        // },
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        activateBrandsList() {
            return this.brandsList.filter(brands => {
                if (brands.visibility === 'on') {
                    return brands
                }
            })
                .sort((a, b) => {
                    return Math.random() - 0.5
                })
                .sort((a, b) => {
                return a.priority - b.priority
            })
        }
    },
    mounted() {
        if (0 !== this.activateBrandsList.length) {
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateBrandsFilter()
            this.generateNumberPage()
            // this.sortAlphabeticBrandList()
        }
    },
}
</script>

<style scoped>
.filtres { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--e-5); padding: var(--e-5); margin-bottom: var(--e-6); border-radius: var(--r-moyen); background: var(--fond); }
.pagination { margin: var(--e-5) 0; }
.liste-enter-active, .liste-leave-active { transition: opacity var(--d-moyen), transform var(--d-moyen) var(--courbe-sortie); }
.liste-enter-from, .liste-leave-to { opacity: 0; transform: scale(.94); }
.liste-leave-active { display: none; }
</style>
