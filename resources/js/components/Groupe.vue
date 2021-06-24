<template>
    <v-app id="groupe" class="le-groupe">

        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

        <v-container>

            <h1 class="text-h1 active mb-1 py-16 transition-swing">Le groupe MO</h1>

            <v-card class="card">
                <v-card-title class="card-header">Example Component</v-card-title>

                <v-card-text class="card-body">
                    I'm an example component test.
                </v-card-text>
            </v-card>

        </v-container>

        <v-container class="section-team">
            <v-card-text class="body-1 grey--text text--darken-1">
                Lorem ipsum dolor sit amet, pri veniam forensibus id. Vis maluisset molestiae id, ad semper lobortis
                cum. At
                impetus detraxit incorrupte usu, repudiare assueverit ex eum, ne nam essent vocent admodum.Lorem ipsum
                dolor sit
                amet, pri veniam forensibus id. Vis maluisset molestiae id, ad semper lobortis cum. At impetus detraxit
                incorrupte usu, repudiare assueverit ex eum, ne nam essent vocent admodum.Lorem ipsum dolor sit amet,
                pri veniam
                forensibus id. Vis maluisset molestiae id, ad semper lobortis cum. At impetus detraxit incorrupte usu,
                repudiare
                assueverit ex eum, ne nam essent vocent admodum.Lorem ipsum dolor sit amet, pri veniam forensibus id.
                Vis
                maluisset molestiae id, ad semper lobortis cum. At impetus detraxit incorrupte usu, repudiare assueverit
                ex eum,
                ne nam essent vocent admodum.Lorem ipsum dolor sit amet, pri veniam forensibus id. Vis maluisset
                molestiae id,
                ad semper lobortis cum. At impetus detraxit incorrupte usu, repudiare assueverit ex eum, ne nam essent
                vocent
                admodum.Lorem ipsum dolor sit amet, pri veniam forensibus id. Vis maluisset molestiae id, ad semper
                lobortis
                cum. At impetus detraxit incorrupte usu, repudiare assueverit ex eum, ne nam essent vocent admodum.Lorem
                ipsum
                dolor sit amet, pri veniam forensibus id. Vis maluisset molestiae id, ad semper lobortis cum. At impetus
                detraxit incorrupte usu, repudiare assueverit ex eum, ne nam essent vocent admodum.
            </v-card-text>
            <BlocTeam
                v-for="team in teamsList"
                :key="team.id"
                :id="team.id"
                :team-name="team.name"
                :img="team.img"
                :alt="team.alt"
                :employees="employeesList"
            />
        </v-container>

        <LightJumbotron sub-title="Nos activités"/>

        <v-container class="section-activity">
            <BlocActivity
                v-for="activity in activitiesList"
                :key="activity.id"
                :titleActivity="activity.name"
                :contentActivity="activity.description"/>
        </v-container>

        <LightJumbotron sub-title="Nos agences"/>

        <v-container class="section-agency">
            <BlocAgence v-for="agence in agencesList"
                        :key="agence.id"
                        :agencyLocalisation="agence.name"
                        :agencyImg="agence.logo"
                        :agencyAlt="agence.alt"/>
        </v-container>

    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";
import BlocAgence from "./subcomponents/BlocAgence";
import BlocActivity from "./subcomponents/BlocActivity";
import BlocTeam from "./subcomponents/BlocTeam";
import LightJumbotron from "./subcomponents/LightJumbotron";

export default {
    name: "Groupe",
    components: {LightJumbotron, Jumbotron, BlocAgence, BlocActivity, BlocTeam},
    data: () => ({
        idPage: 2,
        jumbotronsList: {},
        agencesList: {},
        activitiesList: {},
        teamsList: {},
        employeesList: {},
    }),
    created() {

        axios.all([
            axios.get('http://127.0.0.1:8000/jumbotronsList'),
            axios.get('http://127.0.0.1:8000/agencesList'),
            axios.get('http://127.0.0.1:8000/activitiesList'),
            axios.get('http://127.0.0.1:8000/teamsList'),
            axios.get('http://127.0.0.1:8000/employeesList'),
        ])
            .then(
                axios.spread((
                    jumbotronsListResponse,
                    agencesListResponse,
                    activitiesListResponse,
                    teamsListResponse,
                    employeesListResponse
                ) => {
                    this.jumbotronsList = jumbotronsListResponse.data;
                    this.agencesList = agencesListResponse.data;
                    this.activitiesList = activitiesListResponse.data;
                    this.teamsList = teamsListResponse.data;
                    this.employeesList = employeesListResponse.data;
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
