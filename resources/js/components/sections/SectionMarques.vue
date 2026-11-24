<template>
    <div class="catalogue-marques">
        <v-container>
            <v-row class="filter-marques" align="center" justify="center">
                <v-col cols="4" v-if="brandSelectValue === null || tradeSelectValue === null">
                    <label><i>Rechercher une catégorie :</i></label>
                    <v-autocomplete
                        id="category-our-brands"
                        v-model="categorySelectValue"
                        :items="optionsCategories"
                        placeholder="Écrivez ou sélectionnez une catégorie"
                        auto-select-first
                        density="compact"
                        eager
                        color="green darken-3"
                        clearable
                        @update:model-value="goToFirstPage"
                    ></v-autocomplete>
                </v-col>

                <v-col v-if="brandSelectValue === null || categorySelectValue === null" cols="4">
<!--                       v-show="preprod === 'https://www.preprod.groupe-demo.example'">-->
                    <label><i>Rechercher un métier :</i></label>
                    <v-autocomplete
                        id="trade-our-brands"
                        v-model="tradeSelectValue"
                        :items="optionsTrades"
                        placeholder="Écrivez ou sélectionnez un métier"
                        auto-select-first
                        density="compact"
                        eager
                        color="green darken-3"
                        clearable
                        @update:model-value="goToFirstPage"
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
                        density="compact"
                        eager
                        color="green darken-3"
                        clearable
                        @update:model-value="goToFirstPage"
                    ></v-autocomplete>
                </v-col>
            </v-row>
        </v-container>
        <!--        <div class="text-center" v-if="preprod === 'https://www.preprod.groupe-demo.example'" v-show="numberOfPage !== 1">-->
        <div class="text-center" v-show="numberOfPage !== 1">
            <v-pagination
                color="#079e39"
                v-model="page"
                :length="numberOfPage"
                :total-visible=7
                prev-icon="mdi-menu-left"
                next-icon="mdi-menu-right"
            />
        </div>
        <v-container class="section-marques">
            <BlocMarque
                v-for="brand in filterBrands"
                :key="brand.id"
                :brand="brand"
                />
<!--                v-if="brand.src !== '/images/import/other/20220105161852.png'"/>-->
        </v-container>
        <!--        <div class="text-center" v-if="preprod === 'https://www.preprod.groupe-demo.example'" v-show="numberOfPage !== 1">-->
        <div class="text-center" v-show="numberOfPage !== 1">
            <v-pagination
                color="#079e39"
                v-model="page"
                :length="numberOfPage"
                :total-visible=7
                prev-icon="mdi-menu-left"
                next-icon="mdi-menu-right"
            />
        </div>
    </div>
</template>

<script>
import store from "../../stores/app"
import BlocMarque from "../subcomponents/BlocMarque"

export default {
    name: "SectionMarques",
    components: {BlocMarque},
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
            this.optionsBrands = brands.sort()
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
            this.optionsCategories = categories.flat().sort()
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
            this.optionsTrades = trades.flat().sort()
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
.section-marques {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
    align-items: center;
}

@media (max-width: 500px) {
    .filter-marques {
        flex-direction: column;
    }

    .v-col {
        max-width: 100% !important;
    }
}

@media (max-width: 440px) {
    .section-marques {
        flex-direction: column;
    }
}
</style>
