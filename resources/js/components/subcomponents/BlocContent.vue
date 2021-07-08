<template>
    <v-container>
        <h3 class="text-h3 active mb-1 py-2 transition-swing" v-html="title"></h3>
        <p class="paragraphe text-justify py-4" v-html="content"></p>
    </v-container>
</template>

<script>
export default {
    name: "BlocContent",
    props: {
        title: String,
        content: String
    }
}
</script>

<style scoped>

</style>
