<template>
    <div class="jumbotron">
        <Jumbotron
            v-for="jumbotron in jumbotronsList"
            :key="jumbotron.id"
            v-if="jumbotron.header_onglets_id === idPage"
            :img="jumbotron.img"
            :alt="jumbotron.alt"
            :title="jumbotron.title"
            :content="jumbotron.content"/>
    </div>
</template>

<script>
import store from "../../stores/app"
import Jumbotron from '../subcomponents/Jumbotron'

export default {
    name: "SectionJumbotron",
    components: {Jumbotron},
    props: {
        idPage: {
            type: Number,
            default: null
        }
    },
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
    }
}
</script>

<style scoped>

</style>
