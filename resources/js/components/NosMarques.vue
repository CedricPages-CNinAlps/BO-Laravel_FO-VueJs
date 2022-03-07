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

                <v-col cols="4">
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
            <BlocMarque class="marques" v-for="brand in filterBrands" :key="brand.id" :brand="brand"/>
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

export default {
    name: 'Marques',
    components: {BlocMarque, BlocContent, Jumbotron},
    store,
    data: () => ({
        idPage: 3,
        brandSelectValue: null,
        categorySelectValue: null,
        tradeSelectValue: null,
        optionsBrands: ['Toutes'],
        optionsCategories: ['Toutes'],
        optionsTrades: ['Tous'],
        filterBrands: [],
    }),
    watch: {
        brandSelectValue: function (newVal, oldVal) {
            console.log('brandSelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateCategoriesOptions()
                this.generateTradesOptions()
                this.hydrateBrandsFilter()
            }
        },
        categorySelectValue: function (newVal, oldVal) {
            console.log('categorySelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateTradesOptions()
                this.hydrateBrandsFilter()
            }
        },
        tradeSelectValue: function (newVal, oldVal) {
            console.log('tradeSelectValue : ', oldVal, ' --> ', newVal)
            if (newVal !== oldVal) {
                this.generateBrandsOptions()
                this.generateCategoriesOptions()
                this.hydrateBrandsFilter()
            }
        },
        brandsList: function (newVal, oldVal) {
            console.log('brandsList : ', oldVal, ' --> ', newVal)
            this.generateBrandsOptions()
            this.generateCategoriesOptions()
            this.generateTradesOptions()
            this.hydrateBrandsFilter()
        }
    },
    methods: {
        generateBrandsOptions() {
            this.optionsBrands = ['Toutes']
            this.brandsList.filter(brand => {
                if ([brand.category].toString().includes(this.categorySelectValue) && [brand.trade].toString().includes(this.tradeSelectValue)) {
                    this.optionsBrands.push(brand.name)
                } else if ([brand.trade].toString().includes(this.tradeSelectValue) && (this.categorySelectValue === 'Toutes' || this.categorySelectValue === null)) {
                    this.optionsBrands.push(brand.name)
                } else if ([brand.category].toString().includes(this.categorySelectValue) && (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null)) {
                    this.optionsBrands.push(brand.name)
                } else if ((this.categorySelectValue === 'Toutes' || this.categorySelectValue === null) && (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null)) {
                    this.optionsBrands.push(brand.name)
                }
            })
        },
        generateCategoriesOptions() {
            this.optionsCategories = []
            let categories = ['Toutes']
            this.brandsList.filter(brand => {
                if ([brand.name].toString().includes(this.brandSelectValue) && [brand.trade].toString().includes(this.tradeSelectValue)) {
                    return categories.push([brand.category].toString().split(','))
                } else if ([brand.trade].toString().includes(this.tradeSelectValue) && (this.brandSelectValue === 'Toutes' || this.brandSelectValue === null)) {
                    return categories.push([brand.category].toString().split(','))
                } else if ([brand.name].toString().includes(this.brandSelectValue) && (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null)) {
                    return categories.push([brand.category].toString().split(','))
                } else if (brand.category !== null && (this.brandSelectValue === 'Toutes' || this.brandSelectValue === null) && (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null)) {
                    return categories.push([brand.category].toString().split(','))
                }
            })
            this.optionsCategories = categories.flat()
        },
        generateTradesOptions() {
            this.optionsTrades = []
            let trades = ['Tous']
            this.brandsList.filter(brand => {
                if ([brand.name].toString().includes(this.brandSelectValue) && [brand.category].toString().includes(this.categorySelectValue)) {
                    return trades.push([brand.trade].toString().split(','))
                } else if ([brand.category].toString().includes(this.categorySelectValue) && (this.brandSelectValue === 'Toutes' || this.brandSelectValue === null)) {
                    return trades.push([brand.trade].toString().split(','))
                } else if ([brand.name].toString().includes(this.brandSelectValue) && (this.categorySelectValue === 'Toutes' || this.categorySelectValue === null)) {
                    return trades.push([brand.trade].toString().split(','))
                } else if (brand.trade !== null && (this.brandSelectValue === 'Toutes' || this.brandSelectValue === null) && (this.categorySelectValue === 'Toutes' || this.categorySelectValue === null)) {
                    return trades.push([brand.trade].toString().split(','))
                }
            })
            this.optionsTrades = trades.flat()
        },
        hydrateBrandsFilter() {
            this.filterBrands = []
            if ((this.brandSelectValue === 'Toutes' || this.brandSelectValue === null)) {

                if (this.categorySelectValue === 'Toutes' || this.categorySelectValue === null) {

                    if (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList

                    } else if (this.tradeSelectValue !== 'Tous') {
                        this.filterBrands = this.brandsList.filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                    }

                } else if (this.categorySelectValue !== 'Toutes') {

                    if (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                    } else if (this.tradeSelectValue !== 'Tous') {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                            .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                    }
                }

            } else if (this.brandSelectValue !== 'Toutes') {
                if (this.categorySelectValue === 'Toutes' || this.categorySelectValue === null) {

                    if (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList.filter(brand => [brand.name].toString().includes(this.brandSelectValue))

                    } else if (this.tradeSelectValue !== 'Tous') {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                            .filter(brand => [brand.trade].toString().includes(this.tradeSelectValue))
                    }

                } else if (this.categorySelectValue !== 'Toutes') {

                    if (this.tradeSelectValue === 'Tous' || this.tradeSelectValue === null) {
                        this.filterBrands = this.brandsList
                            .filter(brand => [brand.name].toString().includes(this.brandSelectValue))
                            .filter(brand => [brand.category].toString().includes(this.categorySelectValue))
                    } else if (this.tradeSelectValue !== 'Tous') {
                        this.filterBrands = this.brandsList
                            .filter(brand => {
                                if ([brand.name].toString().includes(this.brandSelectValue) || this.brandSelectValue === null) {
                                    if ([brand.category].toString().includes(this.categorySelectValue) || this.categorySelectValue === null) {
                                        return [brand.name].toString().includes(this.brandSelectValue)
                                            && [brand.category].toString().includes(this.categorySelectValue)
                                    } else if ([brand.trade].toString().includes(this.tradeSelectValue) || this.tradeSelectValue === null) {
                                        return [brand.name].toString().includes(this.brandSelectValue)
                                            && [brand.trade].toString().includes(this.tradeSelectValue)
                                    } else if (([brand.category].toString().includes(this.categorySelectValue) || this.categorySelectValue === null)
                                        && ([brand.trade].toString().includes(this.tradeSelectValue) || this.tradeSelectValue === null)) {
                                        return [brand.name].toString().includes(this.brandSelectValue)
                                            && [brand.category].toString().includes(this.categorySelectValue)
                                            && [brand.trade].toString().includes(this.tradeSelectValue)
                                    } else return [brand.name].toString().includes(this.brandSelectValue)
                                } else if ([brand.category].toString().includes(this.categorySelectValue) || this.categorySelectValue === null) {
                                    if ([brand.trade].toString().includes(this.tradeSelectValue) || this.tradeSelectValue === null) {
                                        return [brand.trade].toString().includes(this.tradeSelectValue)
                                            && [brand.category].toString().includes(this.categorySelectValue)
                                    } else [brand.category].toString().includes(this.categorySelectValue)
                                }
                            })
                    }
                }
            }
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
    },
    created() {
        // console.log('created')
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
