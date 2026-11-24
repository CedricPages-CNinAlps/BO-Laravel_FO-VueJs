<template>
    <div id="agency">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionAgencyDetail/>
        <SectionButtonRecrutment />
        <SectionContent :idPage="idPage" position="center"/>
        <SectionMapAgency  style="background-color: #EEF1F1"/>
        <SectionContent :idPage="idPage" position="bottom"/>
        <SectionContent :idPage="idPage" position="bottom-2"/>
    </div>
</template>

<script>
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionMapAgency from "./sections/SectionMapAgency";
import SectionAgencyDetail from "./sections/SectionAgencyDetail";
import SectionContent from "./sections/SectionContent";
import SectionButtonRecrutment from "./sections/SectionButtonRecrutment";

export default {
    name: 'Agences',
    components: {
        SectionButtonRecrutment,
        SectionContent,
        SectionAgencyDetail,
        SectionMapAgency, SectionJumbotron
    },
    data() {
        return {
            idPage: 6,
            preprod: import.meta.env.MIX_APP_URL,
        }
    },
    created() {
        // document.title = 'Groupe Démo - Nos agences'
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Nos agences'
        } else {
            document.title = 'Preprod Groupe Démo - Nos agences'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Agences commerciales AMN AMS du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez les agences commerciales AMN AMS du Groupe Démo sur la région Région Démo, pour venir acheter les produits d\'outillage et matériel pour les professionnels du BTP qu\'il vous faut.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Localisation agence AMN - Centre Matériel et Outillage, Localisation agence AMS - Distribution Matériel et Outillage, Groupe Démo, Agence AMN, Agence AMS, Groupe-Démo, Agence-AMN, Agence-AMS, AMN, AMS, Groupe Démo Saint-Exemple 99120, Groupe-Démo Saint-Exemple 99120, Agence AMN Saint-Exemple 99120, Agence AMS Montsud 99730,AMN Saint-Exemple 99120, AMS Montsud 99730')
    }
}
</script>

<style lang="scss" scoped>
</style>
