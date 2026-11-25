<template>
    <!-- Carte de service. Accueil : lien vers la page du groupe ; page du groupe : la description se déplie dans la carte. -->
    <router-link v-if="accueil" class="carte" :to="{path: '/le-groupe', hash: '#' + ancre}" v-incline
                 itemscope itemtype="https://schema.org/Service">
        <div class="carte__media">
            <span class="badge badge--sombre carte__numero">{{ String(rang).padStart(2, '0') }}</span>
            <img :src="activity.homeImg || activity.img" :alt="activity.homeAlt || activity.alt || ''" loading="lazy" itemprop="image">
        </div>
        <div class="carte__corps"><h3 itemprop="name">{{ activity.homeName || activity.name }}</h3></div>
        <div class="carte__pied"><span class="lien-fleche">En savoir plus →</span></div>
    </router-link>

    <article v-else class="carte carte--survol" :id="ancre" itemscope itemtype="https://schema.org/Service">
        <div class="carte__media">
            <span class="badge badge--sombre carte__numero">{{ String(rang).padStart(2, '0') }}</span>
            <img :src="activity.img" :alt="activity.alt || ''" loading="lazy" itemprop="image">
        </div>
        <div class="carte__corps">
            <h3 itemprop="name">{{ activity.name }}</h3>
            <v-expand-transition>
                <div v-show="ouvert" class="prose" itemprop="description" v-safe-html="activity.description"></div>
            </v-expand-transition>
        </div>
        <div class="carte__pied">
            <button type="button" class="lien-fleche" :aria-expanded="String(ouvert)" @click="ouvert = !ouvert">
                {{ ouvert ? 'Fermer' : 'En savoir plus' }} <span aria-hidden="true">{{ ouvert ? '↑' : '↓' }}</span>
            </button>
        </div>
    </article>
</template>

<script>
import {defilerVers} from "../../design/animations"

export default {
    name: 'BlocActivity',
    props: {
        activity: Object,
        rang: {type: Number, default: 1},
        accueil: {type: Boolean, default: false},
    },
    data: () => ({
        ouvert: false,
    }),
    computed: {
        ancre() {
            return 'service-' + this.activity.id
        },
    },
    mounted() {
        // arrivée depuis l'accueil (/le-groupe#service-3) : la carte visée s'ouvre
        if (!this.accueil && this.$route.hash === '#' + this.ancre) {
            this.ouvert = true
            this.$nextTick(() => defilerVers('#' + this.ancre))
        }
    },
}
</script>
