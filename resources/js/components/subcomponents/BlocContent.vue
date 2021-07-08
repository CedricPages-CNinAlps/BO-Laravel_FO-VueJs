<template>
    <v-container>
        <h2 class="text-h2 active mb-1 py-2 transition-swing">{{ title }}</h2>

        <p class="paragraphe text-justify py-4">
            {{ content }}
        </p>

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
