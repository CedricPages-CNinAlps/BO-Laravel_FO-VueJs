<template>
    <router-link class="carte produit" :to="{name: 'produit', params: {urlProduct: product.urlProduct}}" v-incline>
        <div class="carte__media carte__media--logo"><img :src="product.src" :alt="product.alt || ''" loading="lazy"></div>
        <div class="carte__corps">
            <span>
                <img v-if="marque && marque.src" class="produit__marque" :src="marque.src" :alt="'Logo marque ' + marque.alt" loading="lazy">
                <span v-else class="badge">{{ product.brand }}</span>
            </span>
            <h3>{{ truncate(product.name, 60, '…') }}</h3>
            <v-rating v-if="product.rating !== null" :model-value="product.rating" active-color="var(--jaune)" color="var(--jaune)"
                      density="compact" half-increments readonly size="18" aria-hidden="true"></v-rating>
            <p>{{ truncate(description, 180, '…') }}</p>
        </div>
        <div class="carte__pied"><span class="lien-fleche">Voir le produit →</span></div>
    </router-link>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'BlocProduit',
    props: {
        product: Object,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        marque() {
            return this.brandsList.find(brand => brand.name === this.product.brand)
        },
        description() {
            // texte brut du HTML saisi dans le BO ; DOMParser n'exécute rien (contrairement à innerHTML sur un élément)
            return new DOMParser().parseFromString(this.product.description || '', 'text/html').body.textContent || ''
        },
    },
    methods: {
        truncate(text, length, suffix) {
            return text.length > length ? text.substring(0, length).trimEnd() + suffix : text
        },
    },
}
</script>

<style scoped>
.produit .carte__media { aspect-ratio: 1; }
.produit__marque { height: 36px; width: auto; max-width: 120px; object-fit: contain; }
.v-application .produit h3 { font-size: 1.1rem; }
</style>
