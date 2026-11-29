<template>
    <!-- Équipe : onglets par équipe (saisies dans le BO) et cartes des équipiers qui se réordonnent en glissant -->
    <section v-if="equipes.length" class="section section--fond" itemscope itemtype="https://schema.org/Organization">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('groupe.equipe.titre')" :sur-titre="$texte('groupe.equipe.sur')"/>
            <div class="onglets" role="tablist" aria-label="Filtrer l'équipe" v-revele>
                <button v-for="onglet in onglets" :key="onglet.id" ref="onglets" type="button" role="tab"
                        :aria-selected="String(filtre === onglet.id)" @click="choisir(onglet.id)">{{ onglet.name }}</button>
                <span class="onglets__indicateur" :style="indicateur" aria-hidden="true"></span>
            </div>
            <TransitionGroup tag="div" name="equipe" class="grille grille--4 equipe" role="tabpanel">
                <BlocTeam v-for="employee in affiches" :key="employee.id" :employee="employee" :equipe="nomEquipe(employee.teams_id)"/>
            </TransitionGroup>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import BlocTeam from "../subcomponents/BlocTeam.vue"
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionTeam",
    components: {BlocTeam, SectionSubTitle},
    data: () => ({
        filtre: 'tous',
        indicateur: {},
    }),
    computed: {
        teamsList() {
            return store.getters['content/teamsList']
        },
        employeesList() {
            return store.getters['content/employeesList']
        },
        equipes() {
            return this.teamsList.filter(team => team.visibility === 'on')
        },
        onglets() {
            return [{id: 'tous', name: "Toute l'équipe"}, ...this.equipes]
        },
        // ordre tiré au hasard une fois, comme avant ; seules les équipes visibles
        equipiers() {
            const visibles = this.equipes.map(team => team.id)
            return this.employeesList
                .filter(employee => employee.visibility === 'on' && visibles.includes(employee.teams_id))
                .sort(() => Math.random() - 0.5)
        },
        affiches() {
            return this.filtre === 'tous' ? this.equipiers : this.equipiers.filter(employee => employee.teams_id === this.filtre)
        },
    },
    methods: {
        nomEquipe(id) {
            return this.equipes.find(team => team.id === id)?.name
        },
        choisir(id) {
            this.filtre = id
            this.$nextTick(this.placer)
        },
        placer() {
            const i = this.onglets.findIndex(onglet => onglet.id === this.filtre)
            const bouton = this.$refs.onglets?.[i]
            if (bouton) this.indicateur = {width: bouton.offsetWidth + 'px', height: bouton.offsetHeight + 'px', translate: `${bouton.offsetLeft}px ${bouton.offsetTop}px`}
        },
    },
    watch: {
        onglets() {
            this.$nextTick(this.placer)
        },
    },
    mounted() {
        this.$nextTick(this.placer)
        addEventListener('resize', this.placer)
    },
    beforeUnmount() {
        removeEventListener('resize', this.placer)
    },
}
</script>

<style scoped>
.onglets { position: relative; display: inline-flex; flex-wrap: wrap; gap: var(--e-1); padding: var(--e-1); border-radius: var(--r-moyen); background: var(--blanc); border: 1px solid var(--trait); margin-bottom: var(--e-7); }
.onglets button { position: relative; z-index: 1; min-height: 40px; padding: 0 var(--e-5); border: 0; border-radius: var(--r-pilule); background: transparent; font: 700 var(--t-petit) var(--police); color: var(--texte-2); cursor: pointer; transition: color var(--d-moyen); }
.onglets button[aria-selected="true"] { color: var(--blanc); }
.onglets__indicateur { position: absolute; top: 0; left: 0; border-radius: var(--r-pilule); background: var(--encre); transition: translate var(--d-moyen) var(--courbe-sortie), width var(--d-moyen) var(--courbe-sortie); }
.equipe { position: relative; }
.equipe-move, .equipe-enter-active, .equipe-leave-active { transition: transform var(--d-lent) var(--courbe-sortie), opacity var(--d-moyen); }
.equipe-enter-from, .equipe-leave-to { opacity: 0; transform: scale(.9); }
.equipe-leave-active { position: absolute; }
</style>
