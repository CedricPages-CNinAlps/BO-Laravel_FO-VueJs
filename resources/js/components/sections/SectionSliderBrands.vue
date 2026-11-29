<template>
    <!-- Marques partenaires : logos qui défilent en continu (pause au survol) -->
    <section v-if="marques.length" class="section">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('accueil.marques.titre')" :sur-titre="$texte('accueil.marques.sur')" centre/>
        </div>
        <SliderBrands :brands="marques"/>
        <div class="conteneur actions actions--centre suite">
            <router-link class="bouton bouton--contour" to="/nos-marques" v-revele>Toutes nos marques <span class="fleche" aria-hidden="true">→</span></router-link>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app";
import SliderBrands from "../subcomponents/SliderBrands";
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionSliderBrands",
    components: {SectionSubTitle, SliderBrands},
    props: {
        limit: {type: Boolean, default: false},
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        limitsList() {
            return store.getters['general/limitsList']
        },
        limite() {
            return this.limit ? this.limitsList.find(limite => limite.name === "brands")?.limitvalue ?? null : null
        },
        marques() {
            const visibles = this.brandsList.filter(brand => brand.visibility === 'on' && brand.src !== null)
            return this.limite !== null
                ? visibles.filter(brand => brand.priority <= this.limite).sort((a, b) => a.priority - b.priority)
                : visibles.sort(() => Math.random() - 0.5)
        },
    },
}
</script>

<style scoped>
.suite { margin-top: var(--e-7); }
</style>
