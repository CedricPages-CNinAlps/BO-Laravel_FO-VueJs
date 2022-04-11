<template>
    <div>
        <div style="background-color: darkred">
            <h3 align="center" style="color: white">Espace test</h3>
            <v-container class="section-categories">
                <BlocCategoriesHome v-for="catego in categories" :key="catego.id" :category="catego"/>
            </v-container>
        </div>
        <v-container class="section-categories">
            <BlocCategoriesHome category="EPI"/>
            <BlocCategoriesHome category="Electroportatif"/>
            <BlocCategoriesHome category="Chimie"/>
            <BlocCategoriesHome category="Gros Oeuvre"/>
        </v-container>
    </div>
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
                    elements.name === "categorie" ? this.categoriesList.push(elements.category) : null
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
</style>
