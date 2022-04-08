<template>
    <v-container>
        <h2 class="content-title text-h2 active mb-1 py-2 transition-swing"
            align="center" v-html="Title"></h2>
    </v-container>
</template>

<script>

export default {
    name: "SectionSubTitle",
    props: {
        Title: {
            type: String,
            default: 'Titre manquant'
        }
    }
}
</script>

<style lang="scss" scoped>
</style>
