<template>
    <!-- Offres d'emploi visibles, 6 par page -->
    <section class="section">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('recrutement.offres.titre')" :sur-titre="$texte('recrutement.offres.sur')"
                             :chapeau="offres.length ? null : $texte('recrutement.offres.aucune')"/>
            <v-pagination v-if="nombrePages > 1" class="pagination" v-model="page" :length="nombrePages" :total-visible="7"/>
            <div class="grille grille--2" v-revele:decale :key="page">
                <BlocJobOffer v-for="job in offresAffichees" :key="job.id" :job="job" :ouverte="job.adresse === 'nous-rejoindre/' + adresseOffre"/>
            </div>
            <v-pagination v-if="nombrePages > 1" class="pagination" v-model="page" :length="nombrePages" :total-visible="7"/>
        </div>
    </section>
</template>

<script>
import BlocJobOffer from "../subcomponents/BlocJobOffer";
import SectionSubTitle from "./SectionSubTitle";
import store from "../../stores/app"

export default {
    name: "SectionRecrutment",
    components: {BlocJobOffer, SectionSubTitle},
    props: {adresseOffre: String},
    data: () => ({
        page: 1,
        parPage: 6,
    }),
    computed: {
        jobsOfferList() {
            return store.getters['content/jobsOfferList']
        },
        offres() {
            return this.jobsOfferList.filter(job => job.visibility === 'on')
        },
        nombrePages() {
            return Math.ceil(this.offres.length / this.parPage)
        },
        // page de la liste où se trouve l'offre demandée par l'adresse
        pageOffre() {
            const i = this.offres.findIndex(job => job.adresse === 'nous-rejoindre/' + this.adresseOffre)
            return i < 0 ? null : Math.floor(i / this.parPage) + 1
        },
        offresAffichees() {
            return this.offres.slice((this.page - 1) * this.parPage, this.page * this.parPage)
        },
    },
    watch: {
        pageOffre: {
            handler(page) { if (page) this.page = page },
            immediate: true,
        },
    },
}
</script>

<style scoped>
.pagination { margin: var(--e-5) 0; }
</style>
