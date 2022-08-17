<template xmlns="http://www.w3.org/1999/html">
    <v-container class="section-agency" itemscope itemtype="https://schema.org/Organization" itemprop="branchOf"
                 v-if="agencesList.length !== 0">
        <BlocAgenceDetail
            v-for="agence in agencesList"
            :key="agence.id"
            :agency-name="agence.name"
            :agency-img="agence.logo"
            :agency-alt="agence.alt"
            :agency-address="agence.address"
            :agency-zip="agence.postal_code"
            :agency-city="agence.city"
            :agency-country="agence.country"
            :agency-hours-week="agence.hours_week"
            :agency-hour-end-week="agence.hours_end_week"
            :agency-hour-week-end="agence.hours_weekend"
            :agency-tel="agence.phone"
            :agency-mail="agence.mail"
        />
    </v-container>
</template>

<script>
import store from "../../stores/app"
import BlocAgenceDetail from "../subcomponents/BlocAgenceDetail.vue"

export default {
    name: "SectionAgencyDetail",
    components: {BlocAgenceDetail},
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
    justify-content: space-between;
}

@media (max-width: 1264px) {
    .section-agency {
        justify-content: space-around
    }
}
</style>
