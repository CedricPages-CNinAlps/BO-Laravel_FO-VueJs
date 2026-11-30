<template>
    <router-link class="carte marque" :to="{name: 'marque', params: {urlBrand: brand.urlBrand}}" v-incline :title="brand.name">
        <div class="carte__media carte__media--logo">
            <img v-if="brand.src !== null" :src="brand.src" :alt="brand.alt || brand.name" loading="lazy">
            <span v-else class="marque__nom" v-safe-html="brand.name"></span>
        </div>
    </router-link>
</template>

<script>
export default {
    name: 'BlocMarque',
    props: {
        brand: Object,
    },
}
</script>

<style scoped>
.marque .carte__media { aspect-ratio: 4 / 3; }
.marque__nom { font-weight: 800; font-size: 1.1rem; text-align: center; }
.marque img { filter: grayscale(.6); transition: filter var(--d-moyen); }
.marque:hover img { filter: none; }
</style>
