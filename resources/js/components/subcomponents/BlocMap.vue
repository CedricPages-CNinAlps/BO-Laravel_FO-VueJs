<template>
    <div class="carte-agences" itemscope itemtype="https://schema.org/LocalBusiness">
        <LMap :zoom="zoom" :center="center" :options="{scrollWheelZoom: false}" :use-global-leaflet="false">
            <l-control-scale position="topright" :imperial="false" :metric="true"></l-control-scale>
            <LTileLayer :url="url" :attribution="attribution"></LTileLayer>
            <LCircleMarker
                v-for="chantier in chantiers"
                :key="chantier.id"
                :lat-lng="[chantier.latitude, chantier.longitude]"
                :radius="3"
                :color="couleur(chantier.agence)"
                :fill-color="couleur(chantier.agence)"
                :fill-opacity="1"
                :weight="1"
            >
                <LTooltip>Chantiers fournis par {{ chantier.agence }}</LTooltip>
            </LCircleMarker>
            <LMarker v-for="agency in agencies" :key="agency.name" :lat-lng="[agency.latitude, agency.longitude]" :icon="repere(agency.name)"
                     itemscope itemtype="https://schema.org/LocalBusiness">
                <LTooltip itemprop="name">{{ agency.name }}</LTooltip>
                <LPopup>
                    <div class="bulle">
                        <img class="bulle__logo" :src="agency.logo" :alt="agency.alt || ''" itemprop="logo">
                        <h3><span itemprop="name">{{ agency.address !== '' ? 'Agence ' : '' }}{{ agency.name }}</span></h3>
                        <address v-if="agency.address !== ''" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                            <span itemprop="streetAddress">{{ agency.address }}</span>,
                            <span itemprop="postalCode">{{ agency.postal_code }}</span>
                            <span itemprop="addressLocality">{{ agency.city }}</span><br>
                            <a :href="'tel:' + agency.phone.replace(/\s/g, '')"><span itemprop="telephone">{{ agency.phone }}</span></a>
                        </address>
                        <router-link v-if="agency.address !== ''" class="bouton bouton--petit" :to="{name: 'contact', state: {agenc: agency.name}}">Nous contacter</router-link>
                        <a v-else class="bouton bouton--petit" href="https://shop.groupe-mo.fr" target="_blank" rel="noopener">Commander sur le MO Shop ↗</a>
                    </div>
                </LPopup>
            </LMarker>
        </LMap>
        <ul class="legende" aria-label="Légende">
            <li v-for="(couleurAgence, nom) in couleurs" :key="nom"><span :style="{background: couleurAgence}"></span>Chantiers {{ nom === 'MO' ? 'du groupe' : nom }}</li>
        </ul>
    </div>
</template>

<script>
import {LMap, LTileLayer, LMarker, LPopup, LTooltip, LCircleMarker, LControlScale} from '@vue-leaflet/vue-leaflet'
import {divIcon} from 'leaflet'

// Couleurs des agences sur la carte : jaune (CMO), orange (DMO), vert (groupe), reprises des jetons du design
const COULEURS = {CMO: '#f0c83b', DMO: '#dc5829', MO: '#00b36c'}

export default {
    name: 'BlocMap',
    components: {LMap, LTileLayer, LMarker, LPopup, LTooltip, LCircleMarker, LControlScale},
    props: {
        agencies: Array,
        chantiers: Array,
    },
    data: () => ({
        url: 'https://{s}.tile.osm.org/{z}/{x}/{y}.png',
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        zoom: 9,
        center: [45.45511834963353, 5.6355365193666],
        couleurs: COULEURS,
    }),
    methods: {
        couleur(agence) {
            return COULEURS[agence] ?? COULEURS.MO
        },
        // repère rond qui pulse, à la couleur de l'agence
        repere(nom) {
            return divIcon({
                className: '',
                html: `<div class="repere-agence" style="background:${this.couleur(nom)};width:22px;height:22px"><span></span></div>`,
                iconSize: [22, 22],
                iconAnchor: [11, 11],
                popupAnchor: [0, -14],
            })
        },
    },
}
</script>

<style scoped>
.carte-agences { position: relative; }
.carte-agences :deep(.leaflet-container) { height: 60vh; min-height: 420px; box-shadow: var(--o-2); }
.bulle { display: grid; gap: var(--e-2); min-width: 200px; font-family: var(--police); }
.bulle__logo { height: 48px; width: auto; max-width: 160px; object-fit: contain; }
.bulle h3 { font-size: 1.05rem; }
.bulle address { font-style: normal; color: var(--texte-2); }
.bulle .bouton { justify-self: start; color: #fff; }
.legende { display: flex; flex-wrap: wrap; gap: var(--e-5); margin: var(--e-4) 0 0; padding: 0; list-style: none; font-size: var(--t-petit); color: var(--texte-2); }
.legende li { display: inline-flex; align-items: center; gap: var(--e-2); }
.legende span { width: 12px; height: 12px; border-radius: 50%; }
</style>
