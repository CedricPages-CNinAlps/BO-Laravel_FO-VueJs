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

<!--            <v-row>-->
<!--                <v-col>-->
                    <label for="brand-select">Filtrer par marques : </label>
                    <select v-model="selectedBrand" name="genre" id="brand-select">
                        <option v-for="brand in selectBrand" :key="brand" :value="brand">{{ brand | capitalize }}
                        </option>
                    </select>
<!--                </v-col>-->

<!--                <v-col>-->
<!--                    <label for="category-select">Filtrer par catégorie : </label>-->
<!--                    <select v-model="selectedBrand" name="genre" id="category-select">-->
<!--                        <option v-for="brand in selectBrand" :key="brand" :value="brand">{{ brand | capitalize }}-->
<!--                        </option>-->
<!--                    </select>-->
<!--                </v-col>-->

<!--                <v-col>-->
<!--                    <label for="trade-select">Filtrer par métier : </label>-->
<!--                    <select v-model="selectedBrand" name="genre" id="trade-select">-->
<!--                        <option v-for="brand in selectBrand" :key="brand" :value="brand">{{ brand | capitalize }}-->
<!--                        </option>-->
<!--                    </select>-->
<!--                </v-col>-->
<!--            </v-row>-->

        </v-container>

        <v-container class="section-produits">
            <BlocProduit class="products" v-for="product in filteredProducts" :key="product.id" :product="product"/>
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
        selectedBrand: 'all',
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
            let brandFiltre = ["all"]
            this.brandsList.forEach(brand => {
                brandFiltre.push(brand.name)
            })
            return brandFiltre
        },
        filteredProducts() {
            if (this.selectedBrand === 'all') return this.productsList
            return this.productsList.filter(
                productBrand => productBrand.brand.includes(this.selectedBrand)
            )
        }
    },
    filters: {
        capitalize: function (value) {
            if (!value) {
                return "";
            } else {
                value = value.toString();
                return value.toUpperCase();
            }
        },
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
