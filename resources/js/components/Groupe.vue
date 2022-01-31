<template>
    <div id="groupe" class="le-groupe">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container class="section-team">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocTeam v-for="team in teamsList" :key="team.id" :id="team.id" :team-name="team.name" :img="team.img" :alt="team.alt" :employees="employeesList" />
        </v-container>

        <LightJumbotron sub-title="Nos activités" />

        <v-container class="section-activity">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocActivity v-for="activity in activitiesList" :key="activity.id" :titleActivity="activity.name" :contentActivity="activity.description" />
        </v-container>

        <LightJumbotron sub-title="Nos agences" />

        <v-container class="section-agency">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocAgence
                v-for="agence in agencesList"
                :key="agence.id"
                :agencyName="agence.name"
                :agencyLocalisation="agence.localisation"
                :agencyImg="agence.logo"
                :agencyAlt="agence.alt"
            />
        </v-container>
    </div>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import BlocAgence from './subcomponents/BlocAgence'
import BlocActivity from './subcomponents/BlocActivity'
import BlocTeam from './subcomponents/BlocTeam'
import LightJumbotron from './subcomponents/LightJumbotron'
import { mapState } from 'vuex'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";

export default {
    name: 'Groupe',
    components: { BlocContent, LightJumbotron, Jumbotron, BlocAgence, BlocActivity, BlocTeam },
    data: () => ({
        idPage: 2,
    }),
    computed: {
        // ...mapState(['jumbotronsList', 'agencesList', 'activitiesList', 'teamsList', 'employeesList', 'contentsList']),
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        agencesList() {
            return store.getters['content/agencesList']
        },
        activitiesList() {
            return store.getters['content/activitiesList']
        },
        teamsList() {
            return store.getters['content/teamsList']
        },
        employeesList() {
            return store.getters['content/employeesList']
        },
    },
    created() {
        document.title = 'Groupe MO - Le Groupe MO'
        document.querySelector('meta[name="title"]').setAttribute('content', 'A propos du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez l\'histoire de la création du Groupe MO, avec ses activités, ses équipes et ses agences')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, activités, équipes, agences, agences CMO, agences DMO, agences EMO')
    }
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
