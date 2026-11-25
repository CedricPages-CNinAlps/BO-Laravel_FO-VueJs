<template>
    <!-- Rangée défilante (défilement natif aimanté + flèches) : accessible au clavier, au doigt et à la molette -->
    <div class="rangee-defilante">
        <ul ref="piste" class="piste" data-lenis-prevent-horizontal>
            <li v-for="product in products" :key="product.id">
                <router-link class="carte produit" :to="{name: 'produit', params: {urlProduct: product.urlProduct}}" v-incline
                             itemscope itemtype="https://schema.org/Product">
                    <div class="carte__media carte__media--logo">
                        <img itemprop="image" :src="product.src" :alt="product.alt || ''" loading="lazy">
                    </div>
                    <div class="carte__corps">
                        <img v-if="logo(product)" class="produit__marque" :src="logo(product).src" :alt="'Logo marque ' + logo(product).alt" loading="lazy">
                        <span v-else class="badge">{{ product.brand }}</span>
                        <span itemprop="brand" hidden>{{ product.brand }}</span>
                        <h3 itemprop="name" v-safe-html="product.name"></h3>
                        <v-rating v-if="product.rating !== null" :model-value="product.rating" active-color="var(--jaune)" color="var(--jaune)"
                                  density="compact" half-increments readonly size="18" aria-hidden="true"></v-rating>
                    </div>
                    <div class="carte__pied"><span class="lien-fleche">Voir le produit →</span></div>
                </router-link>
            </li>
        </ul>
        <div class="fleches">
            <button type="button" class="fleche-nav" aria-label="Produits précédents" @click="defiler(-1)">←</button>
            <button type="button" class="fleche-nav" aria-label="Produits suivants" @click="defiler(1)">→</button>
        </div>
    </div>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'Slider',
    props: {
        products: Array,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
    },
    methods: {
        logo(product) {
            return this.brandsList.find(brand => brand.name === product.brand && brand.src)
        },
        defiler(sens) {
            const piste = this.$refs.piste
            piste.scrollBy({left: sens * piste.clientWidth * .8, behavior: 'smooth'})
        },
    },
}
</script>

<style scoped>
.piste { display: grid; grid-auto-flow: column; grid-auto-columns: min(300px, 80%); gap: var(--e-5); overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-inline: 2px; padding: var(--e-2) 2px var(--e-5); margin: 0; list-style: none; scrollbar-width: thin; }
.piste > li { scroll-snap-align: start; }
.produit .carte__media { aspect-ratio: 1; }
.produit__marque { height: 36px; width: auto; max-width: 120px; object-fit: contain; }
.produit h3 { font-size: 1.05rem; }
.fleches { display: flex; justify-content: flex-end; gap: var(--e-2); margin-top: var(--e-3); }
.fleche-nav { width: 48px; height: 48px; border-radius: 50%; border: 2px solid var(--encre); background: transparent; color: var(--encre); font-size: 1.2rem; cursor: pointer; transition: background-color var(--d-rapide), color var(--d-rapide), transform var(--d-moyen) var(--courbe-sortie); }
.fleche-nav:hover { background: var(--encre); color: var(--blanc); transform: scale(1.06); }
</style>
