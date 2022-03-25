<template>
    <v-container class="section-activity">
        <BlocActivity
            v-for="activity in activitiesList"
            :key="activity.id"
            :titleActivity="activity.name"
            :contentActivity="activity.description"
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
