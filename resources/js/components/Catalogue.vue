<template>
    <v-app id="catalogue">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

        <BlocContent
            v-for="content in contentsList"
            :key="content.id"
            v-show="content.header_onglets_id === idPage && content.position === 'top'"
            :content="content.content"
            :title="content.titre_h2"/>

        <BlocContent
            v-for="content in contentsList"
            :key="content.id"
            v-show="content.header_onglets_id === idPage && content.position === 'center'"
            :content="content.content"
            :title="content.titre_h2"/>

        <BlocContent
            v-for="content in contentsList"
            :key="content.id"
            v-show="content.header_onglets_id === idPage && content.position === 'bottom'"
            :content="content.content"
            :title="content.titre_h2"/>

    </v-app>
</template>

<script>
import {mapState} from "vuex";
import BlocContent from "./subcomponents/BlocContent";
import Jumbotron from "./subcomponents/Jumbotron";

export default {
    name: "Catalogue",
    components: {BlocContent, Jumbotron},
    data: () => ({
        idPage: 3,
    }),
    beforeCreate() {
        this.$store.dispatch('loadJumbotronsList');
        this.$store.dispatch('loadContentsList');
    },
    computed: {
        ...mapState([
            'jumbotronsList',
            'contentsList',
        ])
    }
}
</script>

<style scoped>

</style>
