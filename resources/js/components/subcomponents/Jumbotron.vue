<template>
    <!-- En-tête de page unique (remplace Jumbotron, JumbotronArticle, JumbotronBrand, JumbotronProduct, LightJumbotron).
         Avec image : photo plein cadre assombrie ; sans image (court) : fond encre et halos aux couleurs du logo. -->
    <section class="hero-page" :class="{'hero-page--court': !img}">
        <!-- image décorative : le titre de la page est juste dessous -->
        <div v-if="img" class="hero-page__image"><img :src="img" alt="" fetchpriority="high"></div>
        <div class="conteneur">
            <ol class="fil-ariane" v-revele>
                <li><router-link to="/">Accueil</router-link></li>
                <li v-if="parent"><router-link :to="parent.to">{{ parent.label }}</router-link></li>
                <li aria-current="page">{{ ariane || texte }}</li>
            </ol>
            <div v-if="logo" class="hero-page__logo" v-revele="1"><img :src="logo" :alt="logoAlt || ''"></div>
            <span v-if="surTitre" class="sur-titre" v-revele="1">{{ surTitre }}</span>
            <h1 v-titre="title"></h1>
            <div v-if="content && content !== 'NULL'" class="hero-page__chapeau" v-revele="3" v-safe-html="content"></div>
            <div v-if="$slots.default" class="actions hero-page__actions" v-revele="4"><slot></slot></div>
        </div>
    </section>
</template>

<script>
export default {
    name: 'Jumbotron',
    props: {
        img: {type: String, default: null},
        alt: String,
        title: String,
        content: String,
        surTitre: {type: String, default: null},
        logo: {type: String, default: null},
        logoAlt: String,
        parent: {type: Object, default: null}, // {to, label} : page parente dans le fil d'Ariane
        ariane: {type: String, default: null}, // libellé court du fil d'Ariane (sinon le titre)
    },
    computed: {
        texte() {
            return new DOMParser().parseFromString(this.title || '', 'text/html').body.textContent.trim()
        },
    },
}
</script>
