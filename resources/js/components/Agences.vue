<template>
    <div id="agency">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container class="section-map-agency">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocMap :agencies="agencesList" :chantiers="chantiersList"/>
        </v-container>

        <LightJumbotron sub-title="Où nous trouver"/>

        <v-container class="section-agency">
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'center'"
                :content="content.content"
                :title="content.titre_h2"
            />

            <BlocAgenceDetail
                v-for="agence in agencesList"
                :key="agence.id"
                :agency-name="agence.name"
                :agency-img="agence.logo"
                :agency-alt="agence.alt"
                :agency-address="agence.address"
                :agency-zip="agence.postal_code"
                :agency-city="agence.city"
                :agency-country="agence.country"
                :agency-hours-week="agence.hours_week"
                :agency-hour-end-week="agence.hours_end_week"
                :agency-hour-week-end="agence.hours_weekend"
                :agency-tel="agence.phone"
                :agency-mail="agence.mail"
            />

            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
                :content="content.content"
                :title="content.titre_h2"
            />

        </v-container>
    </div>
</template>

<script>
import BlocAgenceDetail from './subcomponents/BlocAgenceDetail'
import BlocMap from './subcomponents/BlocMap'
import Jumbotron from './subcomponents/Jumbotron'
import LightJumbotron from './subcomponents/LightJumbotron'
import {mapState} from 'vuex'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";

export default {
    name: 'Agences',
    components: {BlocContent, Jumbotron, BlocAgenceDetail, BlocMap, LightJumbotron},
    data: () => ({
        idPage: 5,
    }),
    computed: {
        // ...mapState(['jumbotronsList', 'agencesList', 'chantiersList', 'contentsList']),
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        agencesList() {
            return store.getters['content/agencesList']
        },
        chantiersList() {
            return store.getters['content/chantiersList']
        },
    },
    created() {
        document.title = 'Groupe MO - Nos agences'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Agences commerciales du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Retouvez les agences commerciales du Groupe MO sur la région Auvergne-Rhône-Aples, pour venir acheter les produits qu\'il vous faut')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Localisation agence CMO - Centre Matériel et Outillage, Localisation agence DMO - Distribution Matériel et Outillage, Localisation agence EMO - Equipement Matériel et Outillage')
    }
}
</script>

<style lang="scss" scoped>
.section-agency {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}
</style>
