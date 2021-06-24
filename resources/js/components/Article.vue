<template>
    <v-app id="article">
        <v-container className="col-md-8">
            <h1 className="text-h1 active mb-1 py-16 transition-swing"
            >Article</h1>
            <v-card className="card">
                <v-card-title className="card-header">Example Component</v-card-title>

                <v-card-text className="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>
        </v-container>
    </v-app>
</template>

<script>
export default {
    name: "Article",
    components: {}
}
</script>

<style scoped>

</style>
