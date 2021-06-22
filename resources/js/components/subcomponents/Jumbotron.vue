<template>
    <v-card
        class="mx-auto"
    >
        <v-container fluid>
            <v-row dense>
                <v-col>
                    <v-card>
                        <v-img
                            :src="img"
                            :alt="alt"
                            class="white--text align-end"
                            gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)"
                            height="200px"
                        >
                            <v-card-title v-text="title"></v-card-title>
                            <v-card-text v-text="content"></v-card-text>
                        </v-img>

                    </v-card>
                </v-col>
            </v-row>
        </v-container>
    </v-card>
</template>

<script>
export default {
    name: "Jumbotron",
    props:{
        title: String,
        content: String,
        img: String,
        alt: String,
    }
}
</script>

<style scoped>

</style>
