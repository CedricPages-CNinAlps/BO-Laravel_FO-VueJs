<template>
    <v-container class="section-team" itemscope itemtype="https://schema.org/Organization" itemprop="memberOf"
                 v-if="teamsList.length !== 0">
        <BlocTeam
            v-for="team in activateTeamsList"
            :key="team.id"
            :id="team.id"
            :team-name="team.name"
            :img="team.img"
            :alt="team.alt"
            :employees="activateEmployeesList"
        />
    </v-container>
</template>

<script>
import store from "../../stores/app"
import BlocTeam from "../subcomponents/BlocTeam.vue"

export default {
    name: "SectionTeam",
    components: {BlocTeam},
    computed: {
        teamsList() {
            return store.getters['content/teamsList']
        },
        activateTeamsList() {
            return this.teamsList.filter(teams => {
                if (teams.visibility === 'on') {
                    return teams
                }
            })
        },
        randomTeamsList() {
            return this.teamsList.sort((a, b) => {
                return Math.random() - 0.5
            })
        },
        employeesList() {
            return store.getters['content/employeesList']
        },
        activateEmployeesList() {
            return this.employeesList.filter(employees => {
                if (employees.visibility === 'on') {
                    return employees
                }
            }).sort((a, b) => {
                return Math.random() - 0.5
            })
        }
    }
}
</script>

<style scoped>
.section-team {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}
</style>
