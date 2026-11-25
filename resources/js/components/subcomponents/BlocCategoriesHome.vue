<template>
    <a class="carte categorie" :href="category.linkshop" target="_blank" rel="noopener" v-incline
       itemscope itemtype="https://schema.org/Product">
        <div class="carte__media">
            <img :src="category.img" :alt="category.alt || ''" loading="lazy" itemprop="image">
        </div>
        <div class="carte__corps">
            <span itemprop="name" hidden>Catégorie {{ category.category }}</span>
            <h3 itemprop="category">{{ category.category }}</h3>
        </div>
        <div class="carte__pied"><span class="lien-fleche" itemprop="url">Voir sur le MO Shop ↗</span></div>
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
