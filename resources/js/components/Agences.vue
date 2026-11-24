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
        // document.title = 'Groupe MO - Nos agences'
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Nos agences'
        } else {
            document.title = 'Preprod Groupe MO - Nos agences'
        }
        document.querySelector('meta[name="title"]').setAttribute('content', 'Agences commerciales CMO DMO du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retrouvez les agences commerciales CMO DMO du Groupe MO sur la région Auvergne-Rhône-Alpes, pour venir acheter les produits d\'outillage et matériel pour les professionnels du BTP qu\'il vous faut.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Localisation agence CMO - Centre Matériel et Outillage, Localisation agence DMO - Distribution Matériel et Outillage, Groupe MO, Agence CMO, Agence DMO, Groupe-MO, Agence-CMO, Agence-DMO, CMO, DMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000,CMO Saint-Egrève 38120, DMO Chambéry 73000')
    }
}
</script>

<style lang="scss" scoped>
</style>
