<template>
    <v-card class="my-12 agency-bloc-detail" elevation="8">
        <v-card-title class="name-agency-detail">
            <h3 v-safe-html="job.title" style="text-align: center !important"></h3>
        </v-card-title>
        <v-card-text class="body-1 grey--text text--darken-1 agency-detail">
            <p style="font-size: small !important; text-align: center !important;"
               v-safe-html="'Ref. ' + job.refoffer"></p>
            <p style="font-size: small !important; font-weight: bold; text-align: center !important;"
               v-safe-html="job.agency + ' - ' + job.localisation"></p>
        </v-card-text>
        <v-card-text class="body-1 grey--text text--darken-1 agency-detail" style="font-size: medium !important;">
            <p style="font-size: medium !important;"
               v-safe-html="this.$options.filters.truncate(job.abstract, 400, '  ... En savoir plus')"></p>
        </v-card-text>
        <v-card-text class="body-1 grey--text text--darken-1 agency-detail">

            <p v-if="job.contract !== null && job.jobtype !== null"
            style="font-size: small !important; font-weight: bold; text-align: center !important;"
               v-safe-html="job.contract + ' - ' + job.jobtype"></p>

            <p v-if="job.contract !== null && job.jobtype === null"
               style="font-size: small !important; font-weight: bold; text-align: center !important;"
               v-safe-html="job.contract"></p>

            <p v-if="job.contract === null && job.jobtype !== null"
               style="font-size: small !important; font-weight: bold; text-align: center !important;"
               v-safe-html="job.jobtype"></p>

            <p v-else v-safe-html=""></p>

            <!--            <p v-if="job.contract !== null && job.salary !== null && job.jobtype !== null && job.workperiods === null"-->
<!--                style="font-size: small !important; font-weight: bold; text-align: center !important;" v-safe-html="job.contract + ' - ' + job.salary + ' - ' + job.jobtype"></p>-->
<!--            <p v-else-if="job.contract !== null && job.salary !== null && job.jobtype === null && job.workperiods === null"-->
<!--                style="font-size: small !important; font-weight: bold; text-align: center !important;" v-safe-html="job.contract + ' - ' + job.salary"></p>-->
<!--            <p v-else-if="job.contract !== null && job.salary !== null && job.jobtype === null && job.workperiods !== null"-->
<!--                style="font-size: small !important; font-weight: bold; text-align: center !important;" v-safe-html="job.contract + ' - ' + job.salary + ' - ' + job.jobtype"></p>-->
<!--            <p v-else-if="job.contract !== null && job.salary === null && job.jobtype === null && job.workperiods === null"-->
<!--                style="font-size: small !important; font-weight: bold; text-align: center !important;" v-safe-html="job.contract"></p>-->
<!--            <p v-else-->
<!--                style="font-size: small !important; font-weight: bold; text-align: center !important;" v-safe-html="job.contract + ' - ' + job.salary + ' - ' + job.jobtype + ' - ' + job.workperiods"></p>-->


        </v-card-text>
        <v-card-actions class="button-contact" itemprop="contactPoint">
            <v-row justify="center">
                <v-dialog
                    v-model="dialog"
                    fullscreen
                    hide-overlay
                    transition="dialog-bottom-transition"
                >
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn
                            color="#079e39"
                            dark
                            v-bind="attrs"
                            v-on="on"
                            width="140"
                        >
                            En savoir plus
                        </v-btn>
                    </template>
                    <v-card style="overflow:auto !important; max-height: 600px !important;">
                        <v-toolbar
                            dark
                            color="#079e39"
                        >
                            <v-btn
                                icon
                                dark
                                @click="dialog = false"
                            >
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                            <v-toolbar-title v-safe-html="job.title"></v-toolbar-title>
                            <v-spacer></v-spacer>
                            <v-toolbar-items style="align-items: center !important;">
                                <v-btn
                                    dark
                                    text
                                    @click="dialog = false"
                                >
                                    Fermer
                                </v-btn>
                                <router-link class="detail" :to="{
                                                    name: 'contact',
                                                    params: {
                                                        agenc: job.agency,
                                                        serv: 'Recrutement',
                                                        subj: 'Candidature à l\'offre ' + job.refoffer + ' - ' + job.title,
                                                    },}" @click.native="$scrollToTop" itemprop="potentialAction">
                                    <v-btn
                                        dark
                                        text
                                        @click="dialog = false"
                                    >
                                        Candidater
                                    </v-btn>
                                </router-link>
                            </v-toolbar-items>
                        </v-toolbar>
                        <v-card-text>
                            <br>
                            <p v-safe-html="job.abstract"></p>
                            <v-divider></v-divider>
                            <h4>Détails du poste</h4>
                            <v-card-text v-safe-html="'Ref. ' + job.refoffer"></v-card-text>
                            <v-row no-gutters>
                                <v-col
                                    cols="12"
                                    sm="6"
                                >
                                    <ul>
                                        <span v-if="job.agency !== null">
                                        <li><h5 style="margin-top: 20px">
                                            Entreprise</h5>
                                        </li>
                                        <p v-if="job.agency !== 'Groupe MO'"
                                           v-safe-html="job.agency"></p>
                                        <p v-else v-safe-html="job.agency"></p>
                                            </span>

                                        <span v-if="job.localisation !== null">
                                        <li><h5 style="margin-top: 20px">
                                            Localisation
                                            du
                                            poste</h5></li>
                                        <p v-safe-html="job.localisation"></p>
                                        </span>

                                        <span v-if="job.qualifications !== null">
                                        <li><h5 style="margin-top: 20px">
                                            Qualifications</h5></li>
                                        <p v-safe-html="job.qualifications"></p>
                                        </span>

                                    </ul>
                                </v-col>
                                <v-col
                                    cols="12"
                                    sm="6"
                                >
                                    <ul>
                                        <span v-if="job.salary !== null && job.workperiods !== null">
                                            <li><h5 style="margin-top: 20px">
                                            Salaire et volume horaire</h5>
                                            </li>
                                            <p v-safe-html="job.salary + ' - ' + job.workperiods"></p>
                                        </span>
                                        <span v-if="job.salary !== null && job.workperiods === null">
                                            <li><h5 style="margin-top: 20px">
                                            Salaire</h5>
                                            </li>
                                            <p v-safe-html="job.salary"></p>
                                        </span>
                                        <span v-if="job.salary === null && job.workperiods !== null">
                                            <li><h5 style="margin-top: 20px">
                                            Volume horaire</h5>
                                            </li>
                                            <p v-safe-html="job.workperiods"></p>
                                        </span>

                                        <span v-if="job.contract !== null">
                                            <li><h5 style="margin-top: 20px">
                                            Type de contrat</h5></li>
                                            <p v-if="job.jobtype !== null" v-safe-html="job.contract + ' - ' + job.jobtype"></p>
                                            <p v-else v-safe-html="job.contract"></p>
                                        </span>

                                        <span v-if="job.advantage !== null">
                                            <li><h5 style="margin-top: 20px">
                                            Avantages</h5>
                                            </li>
                                            <p v-safe-html="job.advantage"></p>
                                        </span>
                                    </ul>
                                </v-col>
                            </v-row>
                            <v-divider></v-divider>
                            <br><h4 v-if="job.description !== null">Description du poste</h4>
                            <p
                                v-safe-html="job.description"></p>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn
                                color="#079e39"
                                text
                                @click="dialog = false"
                            >
                                Fermer
                            </v-btn>
                            <router-link class="detail" :to="{
                                                            name: 'contact',
                                                            params: {
                                                                agenc: job.agency,
                                                                serv: 'Recrutement',
                                                                subj: 'Candidature à l\'offre ' + job.refoffer + ' - ' + job.title,
                                                            },}" @click.native="$scrollToTop"
                                         itemprop="potentialAction">
                                <v-btn
                                    color="#079e39"
                                    text
                                    @click="dialog = false"
                                >
                                    Candidater
                                </v-btn>
                            </router-link>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
            </v-row>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    name: "BlocJobOffer",
    props: {
        job: Object,
    },
    data() {
        return {
            dialog: false,
        }
    },
    filters: {
        truncate: function (text, length, suffix) {
            if (text.length > length) {
                return text.substring(0, length) + suffix;
            } else {
                return text;
            }
        },
    }
    // data: () => ({
    //     dialog: false,
    // }),
}
</script>

<style lang="scss" scoped>
.jobDialog {
    overflow: auto !important;
    max-height: 600px !important;
}

.agency-bloc-detail {
    width: 360px;
    margin-top: 20px;
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;

    .name-agency-detail {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .agency-detail {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center !important;
    }

    .button-contact {
        display: flex;
        justify-content: center;
        padding-top: 20px;
        padding-bottom: 25px;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc-detail {
            max-width: 450px !important;
        }
    }
}
</style>
