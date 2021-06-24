<template>
    <v-app id="agences">

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content" />

        <v-container>
            <h1 class="text-h1 active mb-1 py-16 transition-swing"
            >Nos agences</h1>
            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>
        </v-container>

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

export default {
    name: "Agences",
    components: {Jumbotron, BlocAgenceDetail, BlocMap, LightJumbotron},
    data: () => ({
        idPage: 4,
        jumbotronsList: {},
        agencesList: {},
        chantiersList: {},
    }),
    created() {
        axios.all([
            axios.get('http://127.0.0.1:8000/jumbotronsList'),
            axios.get('http://127.0.0.1:8000/agencesList'),
            axios.get('http://127.0.0.1:8000/chantiersList'),
        ])
            .then(
                axios.spread((
                    jumbotronsListResponse,
                    agencesListResponse,
                    chantiersListResponse
                ) => {
                    this.jumbotronsList = jumbotronsListResponse.data;
                    this.agencesList = agencesListResponse.data;
                    this.chantiersList = chantiersListResponse.data;
                })
            )
    },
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
