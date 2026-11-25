<template>
    <article class="bloc-contenu">
        <div v-if="title" class="titre-section"><h2 v-titre="title"></h2></div>
        <div class="prose prose--large" v-revele v-safe-html="content"></div>
    </article>
</template>

<script>
export default {
    name: 'BlocContent',
    props: {
        title: String,
        content: String,
    },
}
</script>

<style scoped>
.bloc-contenu + .bloc-contenu { margin-top: var(--section); }
.bloc-contenu .titre-section { margin-bottom: var(--e-6); }
</style>
