<template>
    <v-container>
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
import store from "../../stores/app"

export default {
    name: "SectionRecrutment",
    components: {BlocJobOffer},
    data() {
        return {
            page: 1,
            numberJobsOffer: 6,
            numberOfPage: 1,
        }
    },
    watch: {
        page: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateNumberPage()
            }
        },
    },
    methods: {
        generateNumberPage() {
            this.numberOfPage = Math.ceil(this.activateJobsList.length / this.numberJobsOffer)
        },
    },
    computed: {
        jobsOfferList() {
            return store.getters['content/jobsOfferList']
        },
        activateJobsList() {
            return this.jobsOfferList.filter(jobs => {
                if (jobs.visibility === 'on') {
                    return jobs
                }
            })
        },
        numberOfJobsOffer() {
            let startValue = (this.numberJobsOffer * this.page) - this.numberJobsOffer
            let finalValue = (this.numberJobsOffer * this.page)
            let selectJobsOffer = this.activateJobsList.slice(startValue, finalValue)
            return selectJobsOffer
        },
    },
    mounted() {
        if (0 !== this.activateJobsList.length) {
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
