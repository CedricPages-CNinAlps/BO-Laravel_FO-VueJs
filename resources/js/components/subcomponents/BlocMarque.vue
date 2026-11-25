<template>
    <router-link class="carte marque" :to="{name: 'marque', params: {urlBrand: brand.urlBrand}}" v-incline
                 itemscope itemtype="https://schema.org/Brand" :title="brand.name">
        <div class="carte__media carte__media--logo">
            <img v-if="brand.src !== null" :src="brand.src" :alt="brand.alt || brand.name" loading="lazy" itemprop="logo">
            <span v-else class="marque__nom" v-safe-html="brand.name"></span>
        </div>
        <span itemprop="name" v-safe-html="brand.name" hidden></span>
        <span itemprop="url" hidden>{{ base + '/nos-marques/' + brand.urlBrand }}</span>
    </router-link>
</template>

<script>
export default {
    name: 'BlocMarque',
    props: {
        brand: Object,
    },
    data: () => ({
        base: import.meta.env.MIX_APP_URL,
    }),
}
</script>

<style scoped>
.marque .carte__media { aspect-ratio: 4 / 3; }
.marque__nom { font-weight: 800; font-size: 1.1rem; text-align: center; }
.marque img { filter: grayscale(.6); transition: filter var(--d-moyen); }
.marque:hover img { filter: none; }
</style>
