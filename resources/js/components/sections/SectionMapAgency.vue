<template>
    <v-container class="section-map-agency">
        <BlocMap
            :agencies="agencesList"
            :chantiers="chantiersList"
        />
    </v-container>
</template>

<script>
import store from "../../stores/app"
import BlocMap from "../subcomponents/BlocMap";

export default {
    name: "SectionMapAgency",
    components: {BlocMap},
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
