<template>
    <v-app id="agences">
        <v-container class="col-md-8">
            <h1 class="text-h1 active mb-1 py-16 transition-swing"
            >Nos agences</h1>
            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>

            <v-container class="section-map-agency">
                <BlocMap
                    :agencies="agencesList"
                    :chantiers="chantiersList"
                />
            </v-container>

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
        </v-container>
    </v-app>
</template>

<script>
import BlocAgenceDetail from "./subcomponents/BlocAgenceDetail";
import BlocMap from "./subcomponents/BlocMap";

export default {
    name: "Agences",
    components: {BlocAgenceDetail, BlocMap},
    data: () => ({
        agencesList: {},
        chantiersList: {},
    }),
    created() {
        axios.all([
            axios.get('http://127.0.0.1:8000/agencesList'),
            axios.get('http://127.0.0.1:8000/chantiersList'),
        ])
            .then(
                axios.spread((agencesListResponse, chantiersListResponse) => {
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
