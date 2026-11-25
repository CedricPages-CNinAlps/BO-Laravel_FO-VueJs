<template>
    <div class="defilant marques" :style="{'--duree': Math.max(brands.length * 2.5, 20) + 's'}" v-revele itemscope itemtype="https://schema.org/Brand">
        <ul v-for="n in 2" :key="n" class="defilant__piste" :aria-hidden="n === 2 ? 'true' : undefined">
            <li v-for="brand in brands" :key="brand.id">
                <router-link :to="{name: 'marque', params: {urlBrand: brand.urlBrand}}" :tabindex="n === 2 ? -1 : undefined"
                             :title="brand.name" itemprop="url">
                    <img class="logo-marque" itemprop="logo" :src="brand.src" :alt="n === 2 ? '' : brand.alt">
                </router-link>
            </li>
        </ul>
    </div>
</template>

<script>
export default {
    name: "SliderBrands",
    props: {
        brands: Array,
    },
}
</script>

<style scoped>
/* vitesse proportionnelle au nombre de logos : ~2,5 s par logo */
.defilant__piste { list-style: none; margin: 0; padding-left: 0; }
.logo-marque { height: 64px; width: 150px; object-fit: contain; filter: grayscale(1); opacity: .6; transition: filter var(--d-moyen), opacity var(--d-moyen), transform var(--d-moyen) var(--courbe-sortie); }
a:hover .logo-marque, a:focus-visible .logo-marque { filter: none; opacity: 1; transform: scale(1.08); }
</style>
