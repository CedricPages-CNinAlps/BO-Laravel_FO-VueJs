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
                    <label><i>Rechercher une marque :</i></label>
                    <v-autocomplete
                        id="brand-our-brands"
                        v-model="selectedBrand"
                        :items="selectBrand  || 'Toutes'"
                        auto-select-first
                        dense
                        eager
                        color="green darken-3"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="4">
                    <label><i>Rechercher une catégories :</i></label>
                    <v-autocomplete
                        id="category-our-brands"
                        v-model="selectedCategory"
                        :items="selectCategory"
                        auto-select-first
                        dense
                        eager
                        color="green darken-3"
                    ></v-autocomplete>
                </v-col>

                <v-col cols="4">
                    <label><i>Rechercher un métier :</i></label>
                    <v-autocomplete
                        id="trade-our-brands"
                        v-model="selectedTrade"
                        :items="selectTrade"
                        auto-select-first
                        dense
                        eager
                        color="green darken-3"
                    ></v-autocomplete>
                </v-col>

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par catégories :</i></label>-->
                <!--                    <v-select-->
                <!--                        v-model="selectedCategory"-->
                <!--                        :items="selectCategory"-->
                <!--                        dense-->
                <!--                        eager-->
                <!--                    ></v-select>-->
                <!--                </v-col>-->

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par métiers :</i></label>-->
                <!--                    <v-select-->
                <!--                        id="trade"-->
                <!--                        v-model="selectedTrade"-->
                <!--                        :items="selectTrade"-->
                <!--                        dense-->
                <!--                        eager-->
                <!--                    ></v-select>-->
                <!--                </v-col>-->
            </v-row>
        </v-container>

        <v-container class="section-marques">
            <BlocMarque class="marques" v-for="brand in brandsFilter" :key="brand.id" :brand="brand"/>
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
    data: () => ({
        idPage: 3,
        selectedBrand: 'Toutes',
        selectedCategory: 'Toutes',
        selectedTrade: 'Tous',
        // Valeurs TEST
        // selectedCategory: 'Toutes',
        // bisSelectedTrad: 'Tous',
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
        brandsList() {
            return store.getters['content/brandsList']
        },
        // selectBrand() {
        //     let brandFiltre = ['Toutes']
        //     this.brandsList.filter(brand => {
        //         if (brand.name !== 'Toutes') {
        //             return brandFiltre.push(brand.name)
        //         }
        //     })
        //     return brandFiltre.flat()
        // },
        selectBrand() {
            let brandFiltre = ['Toutes']
            let categoryValue = this.selectedCategory
            let tradeValue = this.selectedTrade
            this.brandsList.filter(brand => {
                if (brand.name !== null && categoryValue === 'Toutes' && tradeValue === 'Tous') {
                    return brandFiltre.push(brand.name)
                } else if (categoryValue === 'Toutes' && tradeValue !== 'Tous') {
                    [brand].map(categoryTrade => {
                        if ([categoryTrade.trade].toString().split(',').includes(tradeValue))
                            return brandFiltre.push([categoryTrade.name].toString().split(','))
                    })
                } else if (categoryValue !== 'Toutes' && tradeValue === 'Tous') {
                    [brand].map(tradeCategory => {
                        if ([tradeCategory.category].toString().split(',').includes(categoryValue))
                            return brandFiltre.push([tradeCategory.name].toString().split(','))
                    })
                } else if (categoryValue !== 'Toutes' && tradeValue !== 'Tous') {
                    [brand].map(all => {
                        if ([all.category].toString().split(',').includes(categoryValue)
                            && [all.trade].toString().split(',').includes(tradeValue)
                            && all.category !== null && all.trade !== null)
                            return brandFiltre.push([all.name].toString().split(','))
                    })
                }
            })
            return brandFiltre.flat()
        },
        selectCategory() {
            let categoryFiltre = ["Toutes"]
            let tradeValue = this.selectedTrade
            this.brandsList.filter(brand => {
                if (brand.category !== null && tradeValue === 'Tous') {
                    return categoryFiltre.push(
                        [brand.category].toString().split(',')
                    )
                } else {
                    [brand].map(categoryTrade => {
                        if ([categoryTrade.trade].toString().split(',').includes(tradeValue) && categoryTrade.category !== null)
                            return categoryFiltre.push([categoryTrade.category].toString().split(','))
                    })
                }
            })
            return categoryFiltre.flat()
        },
        selectTrade() {
            let tradeFiltre = ["Tous"]
            let categoryValue = this.selectedCategory
            this.brandsList.filter(brand => {
                if (brand.trade !== null && categoryValue === 'Toutes') {
                    return tradeFiltre.push(
                        [brand.trade].toString().split(',')
                    )
                } else {
                    [brand].map(tradeCategory => {
                        if ([tradeCategory.category].toString().split(',').includes(categoryValue) && tradeCategory.trade !== null)
                            return tradeFiltre.push([tradeCategory.trade].toString().split(','))
                    })
                }
            })
            return tradeFiltre.flat()
        },
        brandsFilter() {
            if (this.selectedBrand !== 'Toutes') {

                if (this.selectedCategory !== 'Toutes') {

                    if (this.selectedTrade !== 'Tous') {
                        return this.brandsList
                            .filter(
                                brandBrand => [brandBrand.name].includes(this.selectedBrand))
                            .filter(
                                brandCategory => [brandCategory.category].toString().split(',').includes(this.selectedCategory)
                            )
                            .filter(
                                brandTrade => [brandTrade.trade].toString().split(',').includes(this.selectedTrade)
                            )
                    }

                    return this.brandsList
                        .filter(
                            brandBrand => [brandBrand.name].includes(this.selectedBrand))
                        .filter(
                            brandCategory => [brandCategory.category].toString().split(',').includes(this.selectedCategory)
                        )
                } else if (this.selectedTrade !== 'Tous') {
                    return this.brandsList
                        .filter(
                            brandBrand => [brandBrand.name].includes(this.selectedBrand))
                        .filter(
                            brandTrade => [brandTrade.trade].toString().split(',').includes(this.selectedTrade)
                        )
                }

                return this.brandsList.filter(
                    brandBrand => [brandBrand.name].includes(this.selectedBrand)
                )
            } else if (this.selectedCategory !== 'Toutes') {

                if (this.selectedTrade !== 'Tous') {
                    return this.brandsList
                        .filter(
                            brandCategory => [brandCategory.category].toString().split(',').includes(this.selectedCategory))
                        .filter(
                            brandTrade => [brandTrade.trade].toString().split(',').includes(this.selectedTrade)
                        )
                }

                return this.brandsList.filter(
                    brandCategory => [brandCategory.category].toString().split(',').includes(this.selectedCategory)
                )
            } else if (this.selectedTrade !== 'Tous') {
                return this.brandsList.filter(
                    brandTrade => [brandTrade.trade].toString().split(',').includes(this.selectedTrade)
                )
            } else return this.brandsList
        }
        // uniqueCategory() {
        //     let categUnique = ["Toutes"]
        //     let tradeValue = this.bisSelectedTrad
        //
        //     this.brandsList.filter(brand => {
        //
        //         if (brand.category !== null && tradeValue === 'Tous') {
        //             return categUnique.push(
        //                 [brand.category].toString().split(',')
        //             )
        //         } else {
        //             [brand].map(categoryTrade => {
        //                 if ([categoryTrade.trade].toString().split(',').includes(tradeValue) && categoryTrade.category !== null)
        //                     return categUnique.push([categoryTrade.category].toString().split(','))
        //             })
        //         }
        //     })
        //
        //     return categUnique.flat()
        //
        // },
        // uniqueTrade() {
        //     let tradeUnique = ["Tous"]
        //     let categoryValue = this.bisSelectedCateg
        //
        //     this.brandsList.filter(brand => {
        //         if (brand.trade !== null && categoryValue === 'Toutes') {
        //             return tradeUnique.push(
        //                 [brand.trade].toString().split(',')
        //             )
        //         }
        //         else {
        //             [brand].map(tradeCategory => {
        //                 if ([tradeCategory.category].toString().split(',').includes(categoryValue) && tradeCategory.trade !== null)
        //                     return tradeUnique.push([tradeCategory.trade].toString().split(','))
        //             })
        //         }
        //     })
        //
        //     return tradeUnique.flat()
        // },
        // testBrandsFilter() {
        //     if (this.bisSelectedCateg !== 'Toutes') {
        //
        //         if (this.bisSelectedTrad !== 'Tous') {
        //             return this.brandsList
        //                 .filter(
        //                     brandCategory => [brandCategory.category].toString().split(',').includes(this.bisSelectedCateg))
        //                 .filter(
        //                     brandTrade => [brandTrade.trade].toString().split(',').includes(this.bisSelectedTrad)
        //                 )
        //         }
        //
        //         return this.brandsList.filter(
        //             brandCategory =>
        //                 [brandCategory.category].toString().split(',').includes(this.bisSelectedCateg)
        //         )
        //
        //     } else if (this.bisSelectedTrad !== 'Tous') {
        //         return this.brandsList.filter(
        //             brandTrade => [brandTrade.trade].toString().split(',').includes(this.bisSelectedTrad)
        //         )
        //
        //     } else return this.brandsList
        // },
    },
    created() {
        document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos marques vendu au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez nos marques de produits et promotions du moment dans notre catalogue de nos produits les plus demandés au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, marques, nos marques, marques produits, marques promotions, catalogue marques')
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
