<template>
    <!-- Agences en résumé (accueil, page du groupe) ; le détail est sur /agences -->
    <section v-if="agencesList.length" class="section section--fond" itemscope itemtype="https://schema.org/Organization">
        <div class="conteneur">
            <SectionSubTitle :Title="titre" sur-titre="Nos agences"/>
            <div class="grille grille--3" itemprop="branchOf" v-revele:decale>
                <BlocAgence v-for="agence in agencesList" :key="agence.id" :agence="agence"/>
            </div>
            <SectionButtonRecrutment/>
        </div>
    </section>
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
        },
        titre() {
            const magasins = this.agencesList.filter(agence => agence.address !== '').length
            return magasins > 1 ? `${magasins} magasins en Rhône-Alpes, une même équipe` : 'Notre magasin en Rhône-Alpes'
        },
    },
}
</script>
