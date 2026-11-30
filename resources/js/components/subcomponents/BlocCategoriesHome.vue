<template>
    <a class="carte categorie" :href="category.linkshop" target="_blank" rel="noopener" v-incline>
        <div class="carte__media">
            <img :src="category.img" :alt="category.alt || ''" loading="lazy">
        </div>
        <div class="carte__corps">
            <h3>{{ category.category }}</h3>
        </div>
        <div class="carte__pied"><span class="lien-fleche">Voir sur le MO Shop ↗</span></div>
    </a>
</template>

<script>
export default {
    name: "BlocCategoriesHome",
    props: {
        category: Object,
    },
}
</script>
