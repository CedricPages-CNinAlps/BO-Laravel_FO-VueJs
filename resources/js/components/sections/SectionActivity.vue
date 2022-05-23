<template>
    <div v-if="activitiesList.length !== 0">
        <SectionSubTitle Title="Nos services"/>
        <v-container class="section-activity">
<!--        <BlocActivity-->
<!--            v-for="activity in activitiesList"-->
<!--            :key="activity.id"-->
<!--            :titleActivity="activity.name"-->
<!--            :contentActivity="activity.description"-->
<!--        />-->
        <BlocActivity
            v-for="activity in activitiesList"
            :key="activity.id"
            :activity="activity"
        />
    </v-container>
    </div>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocActivity from "../subcomponents/BlocActivity"

export default {
    name: "SectionActivity",
    components: {SectionSubTitle, BlocActivity},
    computed: {
        activitiesList() {
            return store.getters['content/activitiesList']
        },
    },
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
