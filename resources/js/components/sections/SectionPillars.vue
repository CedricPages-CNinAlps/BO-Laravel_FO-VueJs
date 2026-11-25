<template>
    <!-- Piliers (valeurs) : titre qui reste à l'écran à gauche, liste qui défile à droite -->
    <section v-if="piliers.length" class="section">
        <div class="conteneur valeurs">
            <div class="valeurs__titre">
                <SectionSubTitle Title="La conciergerie dont rêvent les bâtisseurs" sur-titre="Nos valeurs"
                                 chapeau="Nous souhaitons accompagner les professionnels de la construction selon plusieurs piliers."/>
            </div>
            <div v-revele:decale>
                <BlocPillars v-for="pillar in piliers" :key="pillar.id" :pillar="pillar"/>
            </div>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocPillars from "../subcomponents/BlocPillars"

export default {
    name: "SectionPillars",
    components: {SectionSubTitle, BlocPillars},
    computed: {
        pillarsList() {
            return store.getters['content/pillarsList']
        },
        piliers() {
            return this.pillarsList.filter(pillar => pillar.visibility === 'on')
        },
    },
}
</script>

<style scoped>
.valeurs { display: grid; grid-template-columns: 5fr 7fr; gap: var(--e-9); align-items: start; }
.valeurs__titre { position: sticky; top: 120px; }
@media (max-width: 959px) { .valeurs { grid-template-columns: 1fr; gap: 0; } .valeurs__titre { position: static; } }
</style>
