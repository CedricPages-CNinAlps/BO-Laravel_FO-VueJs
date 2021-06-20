<template>
    <v-app id="agences">
        <v-container class="col-md-8">
            <h1 class="text-h1 active mb-1 py-16 transition-swing"
            >Nos agences</h1>
            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>
        </v-container>
    </v-app>
</template>

<script>
export default {
    name: "Agences",
    data: () => ({
        agencesList: {},
    }),
    created() {
        axios.get('http://127.0.0.1:8000/agencesList')
            .then(response => this.agencesList = response.data)
            .catch(error => console.log(error))
    },
}
</script>

<style scoped>

</style>
