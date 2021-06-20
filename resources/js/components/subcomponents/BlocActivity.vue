<template>
    <div class="activity-bloc">
        <v-card
            class="mx-auto"
            max-width="1200"
        >

            <v-card-title>{{ titleActivity }}</v-card-title>

            <v-card-text class="body-1 grey--text text--darken-1">
                {{ contentActivity }}
            </v-card-text>

        </v-card>
    </div>
</template>

<script>
export default {
    name: "BlocActivity",
    props : {
        titleActivity: String,
        contentActivity: String
    }
}
</script>

<style lang="scss" scoped>

.activity-bloc{
margin-top: 20px;
margin-bottom: 20px;
}

</style>
