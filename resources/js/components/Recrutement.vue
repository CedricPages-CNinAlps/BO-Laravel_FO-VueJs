<template>
<!--    <div id="recrutment" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">-->
    <div id="recrutment">
        <SectionJumbotron :idPage="idPage" id="recrutement" sur-titre="Nous rejoindre">
            <router-link class="bouton" v-aimant :to="{name: 'contact', state: {serv: 'Recrutement', subj: 'Candidature spontanée'}}">
                Candidature spontanée <span class="fleche" aria-hidden="true">→</span>
            </router-link>
        </SectionJumbotron>
        <SectionContent :idPage="idPage" position="top"/>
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
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Recrutement'
        } else {
            document.title = 'Preprod Groupe MO - Recrutement'
        }
        // document.title = 'Groupe MO - Nos marques'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Nos offres d\'emplois au sein du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez nos offres d\'emplois au sein des agences du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Groupe MO, Groupe-MO, marques, nos offres d\'emplois, Offres d\'emplois Groupe MO, Offres d\'emplois agence CMO, Offres d\'emplois agence DMO, CMO, DMO, Offres d\'emplois Groupe MO Saint-Egrève 38120, Offres d\'emplois agence CMO Saint-Egrève 38120, Offres d\'emplois agence DMO Chambéry 73000, Offres d\'emplois CMO Saint-Egrève 38120, Offres d\'emplois DMO Chambéry 73000')
        // this.formDefault = { ...this.formOriginal } // Copy of formOriginal into formDefault
        window.scrollTo(0, 0)
    },
}
</script>

<style lang="scss" scoped>

</style>
