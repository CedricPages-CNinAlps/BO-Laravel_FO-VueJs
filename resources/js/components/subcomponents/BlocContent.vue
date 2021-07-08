<template>
    <v-container>
        <h2 class="text-h2 active mb-1 py-2 transition-swing">{{ titre_h2 }}</h2>

        <v-card class="card">
            <v-card-text class="card-body">
                {{ content }}
            </v-card-text>
        </v-card>

    </v-container>
</template>

<script>
export default {
    name: "BlocContent",
    props: {
        titre_h2: String,
        content: String
    }
}
</script>

<style scoped>

</style>
