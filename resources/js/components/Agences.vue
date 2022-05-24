<template>
    <div id="agency">
        <SectionJumbotron :idPage="idPage"/>
        <SectionContent :idPage="idPage" position="top"/>
        <SectionAgencyDetail/>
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

export default {
    name: 'Agences',
    components: {
        SectionContent,
        SectionAgencyDetail,
        SectionMapAgency, SectionJumbotron
    },
    data: () => ({
        idPage: 6,
    }),
    created() {
        document.title = 'Groupe MO - Nos agences'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Agences commerciales du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouver les agences commerciales du Groupe MO sur la région Auvergne-Rhône-Aples, pour venir acheter les produits qu\'il vous faut')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Localisation agence CMO - Centre Matériel et Outillage, Localisation agence DMO - Distribution Matériel et Outillage, Localisation agence EMO - Equipement Matériel et Outillage')
    }
}
</script>

<style lang="scss" scoped>
</style>
