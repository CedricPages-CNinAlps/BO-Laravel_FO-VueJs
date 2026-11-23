<template>
    <v-container>
        <h2 v-safe-html="Title"></h2>
    </v-container>
</template>

<script>

export default {
    name: "SectionSubTitle",
    props: {
        Title: {
            type: String,
        }
    }
}
</script>

<style lang="scss" scoped>
</style>
