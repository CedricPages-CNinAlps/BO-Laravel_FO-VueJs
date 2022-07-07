<template>
    <div v-if="activateActivitiesList.length !== 0">
        <SectionSubTitle Title="Nos services"/>
        <v-container class="section-activity" v-if="pathname === '/le-groupe'">
            <!--        <BlocActivity-->
            <!--            v-for="activity in activitiesList"-->
            <!--            :key="activity.id"-->
            <!--            :titleActivity="activity.name"-->
            <!--            :contentActivity="activity.description"-->
            <!--        />-->
            <BlocActivity
                v-for="activity in activateActivitiesList"
                :key="activity.id"
                :activity="activity"
            />
        </v-container>
        <v-container class="section-activity" v-else>
            <BlocHomeActivity
                v-for="services in activateActivitiesList"
                :key="services.id"
                :services="services"
            />
        </v-container>
    </div>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocActivity from "../subcomponents/BlocActivity"
import BlocHomeActivity from "../subcomponents/BlocHomeActivity"

export default {
    name: "SectionActivity",
    components: {SectionSubTitle, BlocActivity, BlocHomeActivity},
    computed: {
        activitiesList() {
            return store.getters['content/activitiesList']
        },
        activateActivitiesList() {
            return this.activitiesList.filter(activities => {
                if (activities.visibility === 'on') {
                    return activities
                }
            })
        }
    },
    data: () => ({
        pathname: window.location.pathname
    }),
}
</script>

<style scoped>
.section-activity {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}
</style>
