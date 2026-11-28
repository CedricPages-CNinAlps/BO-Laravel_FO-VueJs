<template>
    <article class="carte carte--survol agence" :id="'agence-' + agence.id" itemscope itemtype="https://schema.org/LocalBusiness">
        <component :is="enLigne ? 'a' : 'router-link'" class="carte__media carte__media--logo" v-bind="lienPrincipal" itemprop="contactPoint">
            <img v-if="!enLigne" :src="agence.logo" :alt="agence.alt || ''" loading="lazy" itemprop="logo">
            <img v-else class="capture-shop" src="/images/import/Screenshot-MO-Shop.jpg" alt="Le MO Shop, boutique en ligne du Groupe MO" loading="lazy">
        </component>
        <div class="carte__corps">
            <div class="agence__tete">
                <h3><span itemprop="name">{{ enLigne ? agence.name : 'Agence ' + agence.name }}</span></h3>
                <span v-if="enLigne" class="badge badge--vert"><span class="point-vivant"></span> 24 h/24</span>
                <OuvertMaintenant v-else :agence="agence"/>
            </div>

            <template v-if="!enLigne">
                <address itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                    <span itemprop="streetAddress">{{ agence.address }}</span><br>
                    <span itemprop="postalCode">{{ agence.postal_code }}</span> <span itemprop="addressLocality">{{ agence.city }}</span>
                    <span v-if="agence.country">, {{ agence.country }}</span>
                </address>
                <dl class="horaires">
                    <dt>Lundi – jeudi</dt><dd><time itemprop="openingHours" :datetime="'Mo-Th ' + agence.hours_week">{{ agence.hours_week }}</time></dd>
                    <dt>Vendredi</dt><dd><time itemprop="openingHours" :datetime="'Fr ' + agence.hours_end_week">{{ agence.hours_end_week }}</time></dd>
                    <dt>Samedi</dt><dd><time itemprop="openingHours" :datetime="'Sa ' + agence.hours_weekend">{{ agence.hours_weekend }}</time></dd>
                    <dt>Dimanche</dt><dd><time itemprop="openingHours" datetime="Su close">Fermé</time></dd>
                </dl>
            </template>
            <dl v-else class="horaires">
                <dt>Tous les jours</dt><dd><time itemprop="openingHours" datetime="Mo-Su">24 h/24, 7 j/7</time></dd>
            </dl>
        </div>
        <div class="carte__pied">
            <template v-if="!enLigne">
                <a class="bouton bouton--petit" :href="'tel:' + agence.phone.replace(/\s/g, '')" itemprop="telephone">{{ agence.phone }}</a>
                <router-link class="bouton bouton--contour bouton--petit" :to="{name: 'contact', state: {agenc: agence.name}}">Nous écrire</router-link>
            </template>
            <a v-else class="bouton bouton--petit" href="https://shop.groupe-mo.fr" target="_blank" rel="noopener">Commander sur le MO Shop ↗</a>
        </div>
        <div class="reseaux">
            <a href="https://www.linkedin.com/company/groupe-mo" target="_blank" rel="noopener" :aria-label="agence.name + ' sur LinkedIn'">
                <img src="/images/import/networks/20220309080136.svg" alt=""></a>
            <a href="https://www.instagram.com/groupe_mo" target="_blank" rel="noopener" :aria-label="agence.name + ' sur Instagram'">
                <img src="/images/import/networks/20220309112252.svg" alt=""></a>
            <a v-if="facebook" :href="facebook.url" target="_blank" rel="noopener" :aria-label="agence.name + ' sur Facebook'">
                <img :src="facebook.icone" alt=""></a>
        </div>
    </article>
</template>

<script>
import OuvertMaintenant from "./OuvertMaintenant.vue";

const FACEBOOK = {
    CMO: {url: 'https://www.facebook.com/cmo38', icone: '/images/import/networks/20220620153256.svg'},
    DMO: {url: 'https://www.facebook.com/DistributionMaterielOutillage73', icone: '/images/import/networks/20220620153318.svg'},
}

export default {
    name: 'BlocAgenceDetail',
    components: {OuvertMaintenant},
    props: {
        agence: Object,
    },
    computed: {
        enLigne() {
            return this.agence.address === ''
        },
        lienPrincipal() {
            return this.enLigne
                ? {href: 'https://shop.groupe-mo.fr', target: '_blank', rel: 'noopener'}
                : {to: {name: 'contact', state: {agenc: this.agence.name}}}
        },
        facebook() {
            return FACEBOOK[this.agence.name]
        },
    },
    mounted() {
        // arrivée depuis une carte d'agence (/agences#agence-1) : la fiche est mise en vue
        if (this.$route.hash === '#agence-' + this.agence.id) this.$el.scrollIntoView({block: 'center'})
    },
}
</script>

<style scoped>
.carte__corps { text-align: center; }
.agence__tete { display: flex; flex-direction: column; justify-content: center; align-items: center; gap: var(--e-3); flex-wrap: wrap; }
.capture-shop { object-fit: cover; object-position: top; }
address { font-style: normal; color: var(--texte-2); }
.horaires { display: grid; grid-template-columns: auto auto; justify-content: center; text-align: left; gap: var(--e-1) var(--e-4); margin: 0; font-size: .9375rem; }
.horaires dt { color: var(--texte-2); }
.horaires dd { margin: 0; font-weight: 600; }
.carte__pied { justify-content: center; }
.reseaux { display: flex; justify-content: center; gap: var(--e-2); padding: 0 var(--e-5) var(--e-5); }
.reseaux a { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 50%; background: var(--fond); transition: transform var(--d-moyen) var(--courbe-sortie), background-color var(--d-rapide); }
.reseaux a:hover { transform: translateY(-3px); background: var(--vert-pale); }
.reseaux img { width: 22px; height: 22px; }
</style>
