<template>
    <section v-if="activites.length" class="section" :class="{'section--fond': fond}">
        <div class="conteneur">
            <SectionSubTitle Title="Tout ce qu'il faut pour que le chantier avance" sur-titre="Nos services"
                             chapeau="Des services pensés pour les contraintes des professionnels du bâtiment, du conseil au comptoir jusqu'à la livraison sur site."/>
            <div class="services" v-revele:decale>
                <BlocActivity v-for="(activity, i) in activites" :key="activity.id" :activity="activity" :rang="i + 1"
                              :accueil="!surPageGroupe"/>
            </div>
        </div>
    </section>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocActivity from "../subcomponents/BlocActivity"

export default {
    name: "SectionActivity",
    components: {SectionSubTitle, BlocActivity},
    props: {
        fond: {type: Boolean, default: false},
    },
    computed: {
        activitiesList() {
            return store.getters['content/activitiesList']
        },
        activites() {
            return this.activitiesList.filter(activite => activite.visibility === 'on')
        },
        surPageGroupe() {
            return this.$route.path === '/le-groupe'
        },
    },
}
</script>

<style scoped>
/* Les deux premiers services en grand, les suivants par trois */
.services { display: grid; gap: var(--e-5); grid-template-columns: repeat(6, 1fr); }
.services > :nth-child(-n+2) { grid-column: span 3; }
.services > :nth-child(n+3) { grid-column: span 2; }
.services > :nth-child(-n+2) :deep(.carte__media) { aspect-ratio: 16 / 9; }
@media (max-width: 959px) { .services { grid-template-columns: 1fr 1fr; } .services > :nth-child(n) { grid-column: auto; } }
@media (max-width: 599px) { .services { grid-template-columns: 1fr; } }
</style>
