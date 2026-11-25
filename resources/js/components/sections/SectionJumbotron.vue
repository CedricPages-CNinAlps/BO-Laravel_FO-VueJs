<template>
    <!-- En-tête de la page idPage, saisi dans le BO (Jumbotrons) -->
    <Jumbotron
        v-if="jumbotron"
        :img="jumbotron.img"
        :alt="jumbotron.alt"
        :title="jumbotron.title"
        :content="jumbotron.content"
        :sur-titre="surTitre">
        <slot></slot>
    </Jumbotron>
</template>

<script>
import store from "../../stores/app"
import Jumbotron from '../subcomponents/Jumbotron'

export default {
    name: "SectionJumbotron",
    components: {Jumbotron},
    props: {
        idPage: {type: Number, default: null},
        surTitre: {type: String, default: null},
    },
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        jumbotron() {
            return this.jumbotronsList.find(jumbotron => jumbotron.header_onglets_id === this.idPage)
        },
    }
}
</script>
