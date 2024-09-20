<template>
    <v-container class="section-categories my-6" v-if="categories.length !== 0 && (categories.length === 4 || categories.length === 8)">
        <SectionSubTitle Title="Nos principales catégories produits"/>
        <BlocCategoriesHome v-for="category in categories" :key="category.id" :category="category"/>
    </v-container>
    <v-container class="section-categories my-6" v-else-if="categories.length !== 0" style="justify-content: space-around;">
        <SectionSubTitle Title="Nos principales catégories produits"/>
        <BlocCategoriesHome v-for="category in categories" :key="category.id" :category="category"/>
    </v-container>
</template>

<script>
import BlocCategoriesHome from "../subcomponents/BlocCategoriesHome";
import SectionSubTitle from "../sections/SectionSubTitle";
import store from "../../stores/app"

export default {
    name: "SectionCategoriesProducts",
    components: {BlocCategoriesHome, SectionSubTitle},
    data() {
        return {
            categoriesList: []
        }
    },
    computed: {
        limitsList() {
            return store.getters['general/limitsList']
        },
        categories() {
            this.limitsList.filter(
                elements => {
                    elements.name === "categorie" && elements.visibility === 'on' && elements.linkshop !== null ? this.categoriesList.push(elements) : null
                }
            )
            return this.categoriesList
        },
    }
}
</script>

<style scoped>
.section-categories {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    width: 920px;
    justify-content: space-between;
}

@media (max-width: 1264px) {
    .section-categories {
        justify-content: space-around
    }
}

@media (max-width: 920px) {
    .section-categories {
        justify-content: space-around;
        width: unset;
    }
}
</style>
