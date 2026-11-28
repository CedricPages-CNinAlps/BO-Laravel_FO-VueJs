<template>
    <!-- Agence en résumé : magasin → page des agences ; MO Shop → boutique en ligne -->
    <component :is="enLigne ? 'a' : 'router-link'" class="carte" v-bind="lien" v-incline
               itemscope itemtype="https://schema.org/LocalBusiness" :id="agence.name">
        <div class="carte__media carte__media--logo"><img :src="agence.logo" :alt="agence.alt || ''" loading="lazy" itemprop="logo"></div>
        <div class="carte__corps">
            <div class="agence__tete">
                <h3><span itemprop="name">{{ enLigne ? agence.name : 'Agence ' + agence.name }}</span></h3>
                <span v-if="enLigne" class="badge badge--vert"><span class="point-vivant"></span> 24 h/24</span>
                <OuvertMaintenant v-else :agence="agence"/>
            </div>
            <p itemprop="address" itemscope itemtype="https://schema.org/PostalAddress"><span itemprop="addressLocality">{{ agence.localisation }}</span></p>
        </div>
        <div class="carte__pied"><span class="lien-fleche">{{ enLigne ? 'Commander en ligne ↗' : 'Horaires et contact →' }}</span></div>
    </component>
</template>

<script>
import OuvertMaintenant from "./OuvertMaintenant.vue";

export default {
    name: 'BlocAgence',
    components: {OuvertMaintenant},
    props: {
        agence: Object,
    },
    computed: {
        enLigne() {
            return this.agence.address === ''
        },
        lien() {
            return this.enLigne
                ? {href: 'https://shop.groupe-mo.fr', target: '_blank', rel: 'noopener'}
                : {to: {path: '/agences', hash: '#agence-' + this.agence.id}}
        },
    },
}
</script>

<style scoped>
.carte__corps { text-align: center; }
.carte__pied { justify-content: center; }
.agence__tete { display: flex; flex-direction: column; justify-content: center; align-items: center; gap: var(--e-3); flex-wrap: wrap; }
</style>
