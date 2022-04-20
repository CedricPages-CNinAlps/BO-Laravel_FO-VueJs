<template>
    <v-container>
        <h2 v-html="Title"></h2>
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
