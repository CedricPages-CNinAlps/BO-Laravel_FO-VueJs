<template>
    <!-- Chiffres clés : compteurs qui défilent à l'arrivée à l'écran (accueil : les 4 premiers ; page du groupe : tous) -->
    <section class="section section--sombre">
        <div class="conteneur">
            <SectionSubTitle :Title="$texte('accueil.chiffres.titre')" :sur-titre="$texte('accueil.chiffres.sur')"/>
            <dl class="chiffres" v-revele:decale>
                <div v-for="chiffre in affiches" :key="chiffre.libelle" class="chiffre">
                    <dt class="visuellement-cache">{{ chiffre.libelle }}</dt>
                    <dd>
                        <span class="chiffre__valeur">{{ chiffre.plus ? '+' : '' }}<span v-compteur="chiffre.valeur"></span></span>
                        <span class="chiffre__libelle">{{ chiffre.libelle }}</span>
                    </dd>
                </div>
            </dl>
        </div>
    </section>
</template>

<script>
import SectionSubTitle from "../sections/SectionSubTitle";
import store from "../../stores/app";

export default {
    name: "BlocCounter",
    components: {SectionSubTitle},
    props: {
        compact: {type: Boolean, default: false},
    },
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        },
        chiffres() {
            // Refonte-BO (B2) : saisis dans le BO (Textes des pages) ; un libellé vide masque le chiffre. « + » fixé par position.
            const plus = [false, true, true, true, true, false, true]
            return [{valeur: this.agencesList.length, libelle: this.$texte('accueil.chiffres.agences')}]
                .concat(plus.map((p, i) => ({valeur: Number(this.$texte(`accueil.chiffres.${i + 1}.valeur`)), libelle: this.$texte(`accueil.chiffres.${i + 1}.libelle`), plus: p})))
                .filter(chiffre => chiffre.libelle)
        },
        affiches() {
            return this.compact ? this.chiffres.slice(0, 4) : this.chiffres
        },
    },
}
</script>

<style scoped>
.chiffres { display: grid; grid-template-columns: repeat(4, 1fr); margin: 0; border-top: 1px solid rgba(255,255,255,.1); }
.chiffre { padding: var(--e-7) var(--e-5) var(--e-5); border-right: 1px solid rgba(255,255,255,.1); }
.chiffre:nth-child(4n) { border-right: 0; }
.chiffre:nth-child(n+5) { border-top: 1px solid rgba(255,255,255,.1); }
.chiffre dd { margin: 0; display: grid; gap: var(--e-3); }
.chiffre__valeur { font-size: clamp(2.4rem, 1.4rem + 3vw, 4.5rem); font-weight: 800; letter-spacing: -.05em; line-height: 1; font-variant-numeric: tabular-nums; white-space: nowrap; }
.chiffre__libelle { color: var(--texte-inverse-2); }
@media (max-width: 959px) {
    .chiffres { grid-template-columns: 1fr 1fr; }
    .chiffre:nth-child(2n) { border-right: 0; }
    .chiffre:nth-child(n+3) { border-top: 1px solid rgba(255,255,255,.1); }
}
</style>
