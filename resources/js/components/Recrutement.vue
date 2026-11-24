<template>
<!--    <div id="recrutment" v-if="preprod === 'https://www.preprod.groupe-demo.example'">-->
    <div id="recrutment">
        <SectionJumbotron :idPage="idPage" id="recrutement"/>
        <SectionContent :idPage="idPage" position="top"/>
        <router-link class="buttonRecrutment" :to="{
                    name: 'contact',
                    state: {
                        serv: 'Recrutement',
                        subj: 'Candidature spontanée',
                    },}" @click="$scrollToTop">
            <v-btn
                color="#079e39" style="color: white !important;">
                Candidature spontanée
            </v-btn>
        </router-link>
        <SectionRecrutment/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";
import SectionRecrutment from "./sections/SectionRecrutment";

export default {
    name: "Recrutement",
    components: {SectionRecrutment, SectionContent, SectionJumbotron},
    data() {
        return {
            idPage: 8,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Recrutement'
        } else {
            document.title = 'Preprod Groupe Démo - Recrutement'
        }
        // document.title = 'Groupe Démo - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos offres d\'emplois au sein du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez nos offres d\'emplois au sein des agences du Groupe Démo')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe Démo, Groupe-Démo, marques, nos offres d\'emplois, Offres d\'emplois Groupe Démo, Offres d\'emplois agence AMN, Offres d\'emplois agence AMS, AMN, AMS, Offres d\'emplois Groupe Démo Saint-Exemple 99120, Offres d\'emplois agence AMN Saint-Exemple 99120, Offres d\'emplois agence AMS Montsud 99730, Offres d\'emplois AMN Saint-Exemple 99120, Offres d\'emplois AMS Montsud 99730')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
        window.scrollTo(0, 0)
    },
}
</script>

<style lang="scss" scoped>

</style>
