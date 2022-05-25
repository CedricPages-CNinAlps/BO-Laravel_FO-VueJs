<template>
    <div>
        <SectionSubTitle Title="UN ANCRAGE LOCAL POUR UN SERVICE DURABLE"/>
        <v-container class="section-map-agency">
            <p style="text-align: center; margin-bottom: 16px !important;"><i>Nos magasins et les chantiers soutenus pas nos équipes</i></p>
            <BlocMap
                :agencies="agencesList"
                :chantiers="chantiersList"
            />
        </v-container>
    </div>
</template>

<script>
import store from "../../stores/app"
import BlocMap from "../subcomponents/BlocMap";
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionMapAgency",
    components: {BlocMap,SectionSubTitle},
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        },
        chantiersList() {
            return store.getters['content/chantiersList']
        },
    },
}
</script>

<style scoped>
</style>
