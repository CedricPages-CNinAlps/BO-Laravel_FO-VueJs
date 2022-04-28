<template>
    <div class="my-5" style="width: inherit;" itemscope itemtype="https://schema.org/Organization">
        <v-card class="mx-auto" elevation="8">
            <v-card-title><h3>{{ titleActivity }}</h3></v-card-title>
            <v-card-text class="body-1 grey--text text--darken-1" v-html="contentActivity"> </v-card-text>
        </v-card>
    </div>
</template>

<script>
export default {
    name: 'BlocActivity',
    props: {
        titleActivity: String,
        contentActivity: String,
    },
}
</script>

<style lang="scss" scoped>
</style>
