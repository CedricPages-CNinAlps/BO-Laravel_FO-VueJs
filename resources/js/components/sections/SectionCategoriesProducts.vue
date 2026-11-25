<template>
    <!-- Catégories mises en avant (BO : Limites, nom « categorie », avec lien vers la boutique) -->
    <section v-if="categories.length" class="section section--fond">
        <div class="conteneur">
            <SectionSubTitle Title="Nos principales catégories produits" sur-titre="Le MO Shop"
                             chapeau="Retrouvez toutes nos références en ligne, ou en magasin autour d'un café."/>
            <div class="grille grille--4" v-revele:decale>
                <BlocCategoriesHome v-for="category in categories" :key="category.id" :category="category"/>
            </div>
        </div>
    </section>
</template>

<script>
import BlocCategoriesHome from "../subcomponents/BlocCategoriesHome";
import SectionSubTitle from "../sections/SectionSubTitle";
import store from "../../stores/app"

export default {
    name: "SectionCategoriesProducts",
    components: {BlocCategoriesHome, SectionSubTitle},
    computed: {
        limitsList() {
            return store.getters['general/limitsList']
        },
        // (l'ancienne version ajoutait les catégories à un tableau à chaque recalcul : doublons possibles)
        categories() {
            return this.limitsList.filter(limite => limite.name === "categorie" && limite.visibility === 'on' && limite.linkshop !== null)
        },
    }
}
</script>
