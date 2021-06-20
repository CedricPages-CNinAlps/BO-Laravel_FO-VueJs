<template>
    <v-app id="groupe" class="le-groupe">
        <v-container class="col-md-8">

            <h1 class="text-h1 active mb-1 py-16 transition-swing">Le groupe MO</h1>

            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>

            <v-container class="section-activity">
                <BlocActivity
                    v-for="activity in activitiesList"
                    :key="activity.id"
                    :titleActivity="activity.name"
                    :contentActivity="activity.description"/>
            </v-container>

            <v-container class="section-agency">
                <BlocAgence v-for="agence in agencesList"
                            :key="agence.id"
                            :agencyLocalisation="agence.name"
                            :agencyImg="agence.logo"
                            :agencyAlt="agence.alt"/>
            </v-container>

        </v-container>
    </v-app>
</template>

<script>
import BlocAgence from "./subcomponents/BlocAgence";
import BlocActivity from "./subcomponents/BlocActivity";

export default {
    name: "Groupe",
    components: {BlocAgence,BlocActivity},
    data: () => ({
        agencesList: {},
        activitiesList: {},
    }),
    created() {

        axios.all([
            axios.get('http://127.0.0.1:8000/agencesList'),
            axios.get('http://127.0.0.1:8000/activitiesList')
        ])
            .then(
                axios.spread((agencesListResponse, activitiesListResponse) => {
                    this.agencesList = agencesListResponse.data;
                    this.activitiesList = activitiesListResponse.data;
                })
            )
    },


}
</script>

<style lang="scss" scoped>
.le-groupe {
    .section-team {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
    }

    .section-activity {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
    }

    .section-agency {
        display: flex;
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
    }
}

</style>
