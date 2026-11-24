<template>
    <div v-if="activatePillarsList.length !== 0">
        <SectionSubTitle Title="Les piliers du Groupe Démo"/>
        <v-container class="section-pillars">
            <h3>Nous souhaitons accompagner les professionnels de la construction selon plusieurs piliers :</h3>
            <BlocPillars
                v-for="pillar in activatePillarsList"
                :key="pillar.id"
                :pillar="pillar"
            />
        </v-container>
    </div>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocPillars from "../subcomponents/BlocPillars"

export default {
    name: "SectionPillars",
    components: {SectionSubTitle, BlocPillars},
    computed: {
        pillarsList() {
            return store.getters['content/pillarsList']
        },
        activatePillarsList() {
            return this.pillarsList.filter(pillars => {
                if (pillars.visibility === 'on') {
                    return pillars
                }
            })
        }
    },
}
</script>

<style scoped>
.section-pillars {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}
</style>
