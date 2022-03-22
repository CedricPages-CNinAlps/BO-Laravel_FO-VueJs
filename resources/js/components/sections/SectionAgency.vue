<template>
    <v-container class="section-agency">
        <BlocAgence
            v-for="agence in agencesList"
            :key="agence.id"
            :agencyName="agence.name"
            :agencyLocalisation="agence.localisation"
            :agencyImg="agence.logo"
            :agencyAlt="agence.alt"
        />
    </v-container>
</template>

<script>
import store from "../../stores/app"
import BlocAgence from "../subcomponents/BlocAgence.vue"

export default {
    name: "SectionAgency",
    components: {BlocAgence},
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        }
    }
}
</script>

<style scoped>
.section-agency {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}
</style>
