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
                    <label><i>Filtrer par catégories TEST :</i></label>
                    <v-select
                        v-model="bisSelectedCateg"
                        :items="uniqueCategory"
                        dense
                        solo
                    ></v-select>
                </v-col>

                <v-col cols="4">
                    <label><i>Filtrer par métiers TEST :</i></label>
                    <v-select
                        v-model="bisSelectedTrad"
                        :items="uniqueTrade"
                        dense
                        solo
                    ></v-select>
                </v-col>

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par catégories :</i></label>-->
                <!--                    <v-select-->
                <!--                        v-model="selectedCategory"-->
                <!--                        :items="selectCategory"-->
                <!--                        dense-->
                <!--                        solo-->
                <!--                    ></v-select>-->
                <!--                </v-col>-->

                <!--                <v-col cols="4">-->
                <!--                    <label><i>Filtrer par métiers :</i></label>-->
                <!--                    <v-select-->
                <!--                        v-model="selectedTrade"-->
                <!--                        :items="selectTrade"-->
                <!--                        dense-->
                <!--                        solo-->
                <!--                    ></v-select>-->
                <!--                </v-col>-->
            </v-row>
        </v-container>

        <v-container class="section-marques">
            <BlocMarque class="marques" v-for="brand in testBrandsFilter" :key="brand.id" :brand="brand"/>
            <!--            <BlocMarque class="marques" v-for="brand in brandsFilter" :key="brand.id" :brand="brand"/>-->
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
        selectedCategory: 'Toutes',
        selectedTrade: 'Tous',
        // Valeurs TEST
        bisSelectedCateg: 'Toutes',
        bisSelectedTrad: 'Tous',
    }),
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
        selectCategory() {
            let categoryFiltre = ['Toutes']
            this.brandsList.filter(brand => {
                if (brand.category !== null) {
                    return categoryFiltre.push(
                        [brand.category].toString().split(',')
                    )
                }
            })
            return categoryFiltre.flat()
        },
        selectTrade() {
            let tradeFiltre = ['Tous']
            this.brandsList.filter(brand => {
                if (brand.trade !== null) {
                    tradeFiltre.push(
                        [brand.trade].toString().split(',')
                    )
                }
            })
            return tradeFiltre.flat()
        },
        brandsFilter() {
            if (this.selectedCategory !== 'Toutes') {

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
        },
        uniqueCategory() {
            let categUnique = ["Toutes"]
            let tradeValue = this.bisSelectedTrad

            this.brandsList.filter(brand => {

                if (brand.category !== null && tradeValue === 'Tous') {
                    return categUnique.push(
                        [brand.category].toString().split(',')
                    )
                } else {
                    [brand].map(categoryTrade => {
                        if ([categoryTrade.trade].toString().split(',').includes(tradeValue) && categoryTrade.category !== null)
                            return categUnique.push([categoryTrade.category].toString().split(','))
                    })
                }
            })

            return categUnique.flat()

        },
        uniqueTrade() {
            let tradeUnique = ["Tous"]
            let categoryValue = this.bisSelectedCateg

            this.brandsList.filter(brand => {
                if (brand.trade !== null && categoryValue === 'Toutes') {
                    return tradeUnique.push(
                        [brand.trade].toString().split(',')
                    )
                }
                else {
                    [brand].map(tradeCategory => {
                        if ([tradeCategory.category].toString().split(',').includes(categoryValue) && tradeCategory.trade !== null)
                            return tradeUnique.push([tradeCategory.trade].toString().split(','))
                    })
                }
            })

            return tradeUnique.flat()
        },
        testBrandsFilter() {
            if (this.bisSelectedCateg !== 'Toutes') {

                if (this.bisSelectedTrad !== 'Tous') {
                    return this.brandsList
                        .filter(
                            brandCategory => [brandCategory.category].toString().split(',').includes(this.bisSelectedCateg))
                        .filter(
                            brandTrade => [brandTrade.trade].toString().split(',').includes(this.bisSelectedTrad)
                        )
                }

                return this.brandsList.filter(
                    brandCategory =>
                        [brandCategory.category].toString().split(',').includes(this.bisSelectedCateg)
                )

            } else if (this.bisSelectedTrad !== 'Tous') {
                return this.brandsList.filter(
                    brandTrade => [brandTrade.trade].toString().split(',').includes(this.bisSelectedTrad)
                )

            } else return this.brandsList
        },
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
</style>
