<template>
    <v-container>
        <!--                 v-if="jobList.length !== 0">-->
        <div class="text-center" v-show="numberOfPage !== 1">
            <v-pagination
                color="#079e39"
                v-model="page"
                :length="numberOfPage"
                :total-visible="7"
                prev-icon="mdi-menu-left"
                next-icon="mdi-menu-right"
            />
        </div>
        <div class="section-recrutment">
        <BlocJobOffer
            v-for="job in numberOfJobsOffer"
            :key="job.id"
            :job="job"
        />
        </div>
        <div class="text-center" v-show="numberOfPage !== 1">
            <v-pagination
                color="#079e39"
                v-model="page"
                :length="numberOfPage"
                :total-visible="7"
                prev-icon="mdi-menu-left"
                next-icon="mdi-menu-right"
            />
        </div>
    </v-container>
</template>

<script>
import BlocJobOffer from "../subcomponents/BlocJobOffer";

export default {
    name: "SectionRecrutment",
    components: {BlocJobOffer},
    data() {
        return {
        page: 1,
        numberJobsOffer: 6,
        numberOfPage: 1,
        jobsOffer: [
            {
                id: 1,
                refoffer: 'MO-0001',
                title: 'Job 1',
                agency: 'Groupe MO',
                localisation: 'Saint-Egrève (38)',
                salary: '1800 € brut/mois',
                contract: 'CDI Agent de maîtrise',
                jobtype: 'Temps plein',
                workperiods: '8 h/j sur 5j',
                abstract: 'Blabla blabla blabla blabla blabla blabla',
                description: 'Blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla',
                qualifications: 'Permis B (Souhaité)',
                advantage: 'Titre restaurant'
            },
            {
                id: 2,
                refoffer: 'MO-0002',
                title: 'Job 2',
                agency: 'CMO',
                localisation: 'Saint-Egrève (38)',
                salary: '2800 € brut/mois',
                contract: 'CDI Cadre',
                jobtype: 'Temps plein',
                workperiods: '39 h/s',
                abstract: 'Blabla blabla blabla blabla blabla blabla',
                description: 'Blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla',
                qualifications: 'Permis B (Souhaité)',
                advantage: 'Titre restaurant'
            },
            {
                id: 3,
                refoffer: 'MO-0003',
                title: 'Job 3',
                agency: 'DMO',
                localisation: 'Chambéry (73)',
                salary: '3800 € brut/mois',
                contract: 'CDI Cadre',
                jobtype: 'Temps plein',
                workperiods: '39 h/s',
                abstract: 'Blabla blabla blabla blabla blabla blabla',
                description: 'Blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla',
                qualifications: 'Permis B (Souhaité)',
                advantage: 'Titre restaurant'
            },
            {
                id: 4,
                refoffer: 'MO-0004',
                title: 'Job 4',
                agency: 'EMO',
                localisation: 'Sainte-Blandine (38)',
                salary: '4800 € brut/mois',
                contract: 'CDD Agent de maîtrise',
                jobtype: 'Temps partiel',
                workperiods: '4 h/j sur 5j',
                abstract: 'Blabla blabla blabla blabla blabla blabla',
                description: 'Blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla blabla',
                qualifications: 'Permis B (Souhaité)',
                advantage: ''
            },
        ],
    }},
    watch: {
        page: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateNumberPage()
            }
        },
    },
    methods: {
        generateNumberPage() {
            this.numberOfPage = Math.ceil(this.jobsOffer.length / this.numberJobsOffer)
        },
    },
    computed: {
        numberOfJobsOffer() {
            let startValue = (this.numberJobsOffer * this.page) - this.numberJobsOffer
            let finalValue = (this.numberJobsOffer * this.page)
            let selectJobsOffer = this.jobsOffer.slice(startValue, finalValue)
            return selectJobsOffer
        },
    },
    mounted() {
        if (0 !== this.jobsOffer.length) {
            this.generateNumberPage()
        }
    },
}
</script>

<style scoped>
.section-recrutment {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}

/*@media (max-width: 1264px) {*/
/*    .section-recrutment {*/
/*        justify-content: space-around*/
/*    }*/
/*}*/
</style>
