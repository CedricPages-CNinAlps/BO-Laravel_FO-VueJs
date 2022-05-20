<template>
    <v-container class="section-activity" v-if="activitiesList.length !== 0">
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
</template>

<script>
import store from "../../stores/app"
import BlocActivity from "../subcomponents/BlocActivity"

export default {
    name: "SectionActivity",
    components: {BlocActivity},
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
