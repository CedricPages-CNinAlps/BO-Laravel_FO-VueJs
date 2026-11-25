<template>
    <!-- Titre de section unique du site : sur-titre (trait au dégradé), titre qui apparaît mot par mot, chapeau facultatif -->
    <div class="titre-section" :class="{'titre-section--centre': centre}">
        <span v-if="surTitre" class="sur-titre" v-revele>{{ surTitre }}</span>
        <h2 v-titre="Title"></h2>
        <p v-if="chapeau" v-revele="2">{{ chapeau }}</p>
        <slot></slot>
    </div>
</template>

<script>
export default {
    name: "SectionSubTitle",
    props: {
        Title: {type: String},
        surTitre: {type: String, default: null},
        chapeau: {type: String, default: null},
        centre: {type: Boolean, default: false},
    },
}
</script>
