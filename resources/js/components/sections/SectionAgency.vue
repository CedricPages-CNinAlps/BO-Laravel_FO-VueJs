<template>
    <div class="section-agencies" itemscope itemtype="https://schema.org/Organization" v-if="agencesList.length !== 0">
        <SectionSubTitle v-if="pathname !== '/le-groupe' && agencesList.length > 1" :Title='agencesList.length + " AGENCES EN RHÔNE-ALPES"'/>
        <SectionSubTitle v-else-if="pathname !== '/le-groupe' && agencesList.length === 1" :Title='agencesList.length + " AGENCE EN RHÔNE-ALPES"'/>
        <v-container itemprop="branchOf" class="section-agency">
            <BlocAgence
                v-for="agence in agencesList"
                :key="agence.id"
                :agencyName="agence.name"
                :agencyLocalisation="agence.localisation"
                :agencyImg="agence.logo"
                :agencyAlt="agence.alt"
            />
        </v-container>
        <SectionButtonRecrutment />
    </div>
</template>

<script>
import store from "../../stores/app";
import BlocAgence from "../subcomponents/BlocAgence.vue";
import SectionSubTitle from "./SectionSubTitle";
import SectionButtonRecrutment from "./SectionButtonRecrutment";

export default {
    name: "SectionAgency",
    components: {SectionButtonRecrutment, SectionSubTitle, BlocAgence},
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        }
    },
    data: () => ({
        pathname: window.location.pathname
    }),
}
</script>

<style scoped>
.section-agency {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-evenly;
}
/*@media (max-width: 1264px) {*/
/*    .section-agency {*/
/*        justify-content: space-around*/
/*    }*/
/*}*/
</style>
