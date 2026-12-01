<template>
    <article class="carte carte--survol offre">
        <div class="carte__corps">
            <div class="offre__badges">
                <span class="badge badge--sombre" v-safe-html="job.agency"></span>
                <span v-if="contrat" class="badge badge--vert" v-safe-html="contrat"></span>
            </div>
            <h3 v-safe-html="job.title"></h3>
            <p class="offre__lieu"><span v-safe-html="job.localisation"></span> · <span v-safe-html="'Réf. ' + job.refoffer"></span></p>
            <div class="carte__texte resume" v-safe-html="job.abstract"></div>
        </div>
        <div class="carte__pied">
            <button type="button" class="bouton bouton--petit" @click="dialog = true">Voir l'offre</button>
            <router-link class="bouton bouton--contour bouton--petit" :to="candidature">Candidater</router-link>
        </div>

        <v-dialog v-model="dialog" max-width="880" scrollable transition="dialog-bottom-transition">
            <div class="offre-detail" data-lenis-prevent>
                <header class="offre-detail__tete">
                    <div>
                        <span class="sur-titre" v-safe-html="'Réf. ' + job.refoffer"></span>
                        <h2 v-safe-html="job.title"></h2>
                    </div>
                    <button type="button" class="fermer" aria-label="Fermer l'offre" @click="dialog = false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path :d="iconeFermer"/></svg>
                    </button>
                </header>
                <div class="offre-detail__corps">
                    <div class="prose" v-safe-html="job.abstract"></div>
                    <dl class="details">
                        <template v-if="job.agency !== null"><dt>Entreprise</dt><dd v-safe-html="job.agency"></dd></template>
                        <template v-if="job.localisation !== null"><dt>Localisation du poste</dt><dd v-safe-html="job.localisation"></dd></template>
                        <template v-if="job.qualifications !== null"><dt>Qualifications</dt><dd v-safe-html="job.qualifications"></dd></template>
                        <template v-if="salaire || job.workperiods">
                            <dt>{{ salaire && job.workperiods ? 'Salaire et volume horaire' : salaire ? 'Salaire' : 'Volume horaire' }}</dt>
                            <dd v-safe-html="[salaire, job.workperiods].filter(Boolean).join(' - ')"></dd>
                        </template>
                        <template v-if="dateLimite"><dt>Candidature jusqu'au</dt><dd>{{ dateLimite }}</dd></template>
                        <template v-if="contrat"><dt>Type de contrat</dt><dd v-safe-html="contrat"></dd></template>
                        <template v-if="job.advantage !== null"><dt>Avantages</dt><dd v-safe-html="job.advantage"></dd></template>
                    </dl>
                    <template v-if="job.description !== null">
                        <h3>Description du poste</h3>
                        <div class="prose" v-safe-html="job.description"></div>
                    </template>
                </div>
                <footer class="offre-detail__pied">
                    <button type="button" class="bouton bouton--contour bouton--petit" @click="dialog = false">Fermer</button>
                    <router-link class="bouton bouton--petit" :to="candidature" @click="dialog = false">Candidater <span class="fleche" aria-hidden="true">→</span></router-link>
                </footer>
            </div>
        </v-dialog>
    </article>
</template>

<script>
import {mdiClose} from '@mdi/js'
import {couper, poserMeta, texteBrut} from '../../seo.js'

export default {
    name: "BlocJobOffer",
    props: {
        job: Object,
        ouverte: Boolean, // R11 : l'adresse de la page est celle de cette offre
    },
    data() {
        return {dialog: this.ouverte, iconeFermer: mdiClose}
    },
    watch: {
        ouverte(valeur) {
            this.dialog = valeur
        },
        // R11 : l'offre ouverte a sa propre adresse (partageable, indexée par Google pour l'emploi)
        dialog(ouvert) {
            const adresse = '/' + this.job.adresse
            if (ouvert) {
                this.metas()
                if (this.$route.path !== adresse) this.$router.replace(adresse)
            } else if (this.$route.path === adresse) {
                this.$router.replace('/nous-rejoindre')
            }
        },
    },
    created() {
        if (this.dialog) this.metas()
    },
    methods: {
        metas() {
            poserMeta(texteBrut(this.job.title), couper(texteBrut(this.job.abstract), 200))
        },
    },
    computed: {
        // texte saisi, sinon salaire chiffré (R11)
        salaire() {
            return this.job.salary || this.job.salaire_chiffre
        },
        dateLimite() {
            return this.job.date_limite ? new Date(this.job.date_limite + 'T12:00').toLocaleDateString('fr-FR', {day: 'numeric', month: 'long', year: 'numeric'}) : null
        },
        contrat() {
            return [this.job.contract, this.job.jobtype].filter(v => v !== null).join(' - ')
        },
        candidature() {
            return {
                name: 'contact',
                state: {
                    agenc: this.job.agency,
                    serv: 'Recrutement',
                    subj: 'Candidature à l\'offre ' + this.job.refoffer + ' - ' + this.job.title,
                },
            }
        },
    },
}
</script>

<style scoped>
.offre__badges { display: flex; flex-wrap: wrap; gap: var(--e-2); }
.offre__lieu { font-size: var(--t-petit); font-weight: 600; color: var(--texte-2); }
.resume { display: -webkit-box; -webkit-line-clamp: 4; line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
.resume :deep(*) { font-size: inherit !important; margin: 0; }

.offre-detail { display: flex; flex-direction: column; max-height: 90vh; background: var(--blanc); border-radius: var(--r-grand); overflow: hidden; font-family: var(--police); }
.offre-detail__tete { display: flex; justify-content: space-between; gap: var(--e-5); align-items: start; padding: var(--e-6); background: var(--encre); color: var(--blanc); }
.offre-detail__tete .sur-titre { color: var(--vert-vif); }
.v-application .offre-detail__tete h2 { font-size: var(--t-h3); margin-top: var(--e-2); }
.fermer { width: 44px; height: 44px; flex-shrink: 0; border: 0; border-radius: 50%; background: rgba(255,255,255,.1); color: var(--blanc); cursor: pointer; display: grid; place-items: center; transition: background-color var(--d-rapide), transform var(--d-moyen) var(--courbe-sortie); }
.fermer:hover { background: rgba(255,255,255,.2); transform: rotate(90deg); }
.fermer svg { width: 22px; height: 22px; fill: currentColor; }
.offre-detail__corps { padding: var(--e-6); overflow-y: auto; display: grid; gap: var(--e-6); }
.v-application .offre-detail__corps h3 { font-size: 1.1rem; }
.details { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--e-4) var(--e-6); margin: 0; padding: var(--e-5); border-radius: var(--r-moyen); background: var(--fond); }
.details dt { font-size: var(--t-sur); font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--vert); }
.details dd { margin: var(--e-1) 0 0; }
.offre-detail__pied { display: flex; justify-content: flex-end; gap: var(--e-3); padding: var(--e-4) var(--e-6); border-top: 1px solid var(--trait); }
</style>
