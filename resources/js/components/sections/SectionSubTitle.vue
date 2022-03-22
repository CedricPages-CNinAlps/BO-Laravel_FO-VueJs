<template>
    <v-container>
        <h3 class="content-title text-h3 active mb-1 py-2 transition-swing "
            align="center" v-html="Title"></h3>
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
