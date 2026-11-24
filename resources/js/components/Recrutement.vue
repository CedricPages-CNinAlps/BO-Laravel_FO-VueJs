<template>
<!--    <div id="recrutment" v-if="preprod === 'https://www.preprod.groupe-mo.fr'">-->
    <div id="recrutment">
        <SectionJumbotron :idPage="idPage" id="recrutement"/>
        <SectionContent :idPage="idPage" position="top"/>
        <router-link class="buttonRecrutment" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Recrutement',
                        subj: 'Candidature spontanée',
                    },}" @click.native="$scrollToTop">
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
