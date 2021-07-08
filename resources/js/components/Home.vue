<template>
    <v-app id="home">

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

        <BlocText/>

        <!--        <LightJumbotron sub-title="Nos derniers activités"/>-->

    </v-app>
</template>

<script>

import Jumbotron from "./subcomponents/Jumbotron";
import LightJumbotron from "./subcomponents/LightJumbotron";
import {mapState} from 'vuex'
import BlocText from "./subcomponents/BlocText";

export default {
    name: "Home",
    components: {BlocText, Jumbotron, LightJumbotron},
    data: () => ({
        idPage: 1,
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList')
    },
    computed: {
        ...mapState([
            'jumbotronsList',
        ])
    }
}
</script>

<style lang="scss" scoped>

</style>
