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
            preprod: process.env.MIX_APP_URL,
        }
    },
}
</script>

<style lang="scss" scoped>

</style>
