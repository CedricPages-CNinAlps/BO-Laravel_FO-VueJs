<template>
    <v-app id="agency">

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content" />

            <BlocContent />

            <v-container class="section-map-agency">
                <BlocMap
                    :agencies="agencesList"
                    :chantiers="chantiersList"
                />
            </v-container>

            <LightJumbotron sub-title="Où nous trouver"/>

            <v-container class="section-agency">
                <BlocAgenceDetail v-for="agence in agencesList"
                                  :key="agence.id"
                                  :agency-name="agence.name"
                                  :agency-img="agence.logo"
                                  :agency-alt="agence.alt"
                                  :agency-address="agence.address"
                                  :agency-zip="agence.postal_code"
                                  :agency-city="agence.city"
                                  :agency-country="agence.country"
                                  :agency-hours-week="agence.hours_week"
                                  :agency-hour-end-week="agence.hours_end_week"
                                  :agency-hour-week-end="agence.hours_weekend"
                                  :agency-tel="agence.phone"
                                  :agency-mail="agence.mail"
                />
            </v-container>
    </v-app>
</template>

<script>
import BlocAgenceDetail from "./subcomponents/BlocAgenceDetail";
import BlocMap from "./subcomponents/BlocMap";
import Jumbotron from "./subcomponents/Jumbotron";
import LightJumbotron from "./subcomponents/LightJumbotron";
import {mapState} from "vuex";
import BlocText from "./subcomponents/BlocContent";

export default {
    name: "Agences",
    components: {BlocContent, Jumbotron, BlocAgenceDetail, BlocMap, LightJumbotron},
    data: () => ({
        idPage: 4,
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList');
            this.$store.dispatch('loadAgencesList');
            this.$store.dispatch('loadChantiersList')

    },
    computed: {
        ...mapState([
            'jumbotronsList',
            'agencesList',
            'chantiersList'
        ])
    }
}
</script>

<style lang="scss" scoped>
.section-agency{
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}
</style>
