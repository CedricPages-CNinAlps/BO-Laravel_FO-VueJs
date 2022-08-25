<template>
    <v-container
        style="display: flex;
    justify-content: center;">
        <v-icon x-large color="white">mdi-magnify</v-icon>
        <v-autocomplete style="max-width: 600px"
                        color="white"
                        auto-select-first
                        clearable
                        v-model="value"
                        :items="items"
    ></v-autocomplete>
    </v-container>
</template>

<script>
import '@mdi/font/css/materialdesignicons.css'

export default {
    name: "SectionSearch",
    data: () => ({
        items: ['foo', 'bar', 'fizz', 'buzz'],
        value: null,
    })
}
</script>

<style scoped>

</style>
