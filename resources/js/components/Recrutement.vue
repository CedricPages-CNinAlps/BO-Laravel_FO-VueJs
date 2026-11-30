<template>
<!--    <div id="recrutment" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">-->
    <div id="recrutment">
        <SectionJumbotron :idPage="idPage" id="recrutement" :sur-titre="$texte('recrutement.sur')">
            <router-link class="bouton" v-aimant :to="{name: 'contact', state: {serv: 'Recrutement', subj: 'Candidature spontanée'}}">
                Candidature spontanée <span class="fleche" aria-hidden="true">→</span>
            </router-link>
        </SectionJumbotron>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionRecrutment :adresse-offre="adresseOffre"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";
import SectionRecrutment from "./sections/SectionRecrutment";

export default {
    name: "Recrutement",
    components: {SectionRecrutment, SectionContent, SectionJumbotron},
    props: {adresseOffre: String},
    data() {
        return {
            idPage: 8,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
        window.scrollTo(0, 0)
    },
}
</script>

<style lang="scss" scoped>

</style>
