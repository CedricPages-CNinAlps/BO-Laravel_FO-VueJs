<template>
    <section v-if="agencesList.length" class="section" itemscope itemtype="https://schema.org/Organization">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('agences.horaires.titre')" :sur-titre="$texte('agences.horaires.sur')"/>
            <div class="grille grille--3" itemprop="branchOf" v-revele:decale>
                <BlocAgenceDetail v-for="agence in agencesList" :key="agence.id" :agence="agence"/>
            </div>
            <SectionButtonRecrutment/>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import BlocAgenceDetail from "../subcomponents/BlocAgenceDetail.vue"
import SectionSubTitle from "./SectionSubTitle";
import SectionButtonRecrutment from "./SectionButtonRecrutment";

export default {
    name: "SectionAgencyDetail",
    components: {BlocAgenceDetail, SectionSubTitle, SectionButtonRecrutment},
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        }
    }
}
</script>
