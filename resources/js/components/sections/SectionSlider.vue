<template>
    <!-- Offres du moment : produits visibles dont la priorité est sous la limite « products » du BO -->
    <section v-if="limit && produits.length" class="section">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('accueil.offres.titre')" :sur-titre="$texte('accueil.offres.sur')"/>
            <Slider :products="produits"/>
        </div>
    </section>
</template>

<script>
import Slider from '../subcomponents/Slider'
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionSlider",
    components: {SectionSubTitle, Slider},
    props: {
        limit: {type: Boolean, default: false},
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        limitsList() {
            return store.getters['general/limitsList']
        },
        limite() {
            return this.limitsList.find(limite => limite.name === "products")?.limitvalue ?? null
        },
        produits() {
            if (this.limite === null) return []
            return this.productsList.filter(product => product.visibility === 'on' && product.priority <= this.limite)
        },
    },
}
</script>
