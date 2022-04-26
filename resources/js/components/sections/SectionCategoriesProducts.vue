<template>
    <v-container class="section-categories my-6">
        <BlocCategoriesHome v-for="category in categories" :key="category.id" :category="category"/>
    </v-container>
</template>

<script>
import BlocCategoriesHome from "../subcomponents/BlocCategoriesHome";
import store from "../../stores/app"

export default {
    name: "SectionCategoriesProducts",
    components: {BlocCategoriesHome},
    data: () => ({
        categoriesList: []
    }),
    computed: {
        limitsList() {
            return store.getters['general/limitsList']
        },
        categories() {
            this.limitsList.filter(
                elements => {
                    elements.name === "categorie" ? this.categoriesList.push(elements) : null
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
    justify-content: space-between;
}

@media (max-width: 1264px) {
    .section-categories {
        justify-content: space-around
    }
}
</style>
