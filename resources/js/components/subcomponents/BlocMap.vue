<template>
    <div class="map" style="height: 60vh" itemscope itemtype="https://schema.org/Organization">
        <LMap :zoom="zoom" :center="center">
            <l-control-scale position="topright" :imperial="false" :metric="true"></l-control-scale>
            <LTileLayer :url="url" :attribution="attribution"></LTileLayer>
            <LMarker v-for="agency in agencies" :key="agency.name" :lat-lng="[agency.latitude, agency.longitude]">
                <LTooltip>{{ agency.name }}</LTooltip>
                <LPopup>
                    <div>
                        <h3><span itemprop="name">Agence {{ agency.name }}</span></h3>
                        <address>
                            <span itemprop="streetAddress">{{ agency.address }}, </span>
                            <span itemprop="postalCode">{{ agency.postal_code }}</span>
                            <span itemprop="addressLocality">{{ agency.city }}, {{ agency.country }}</span>
                            <br />
                            <br />
                            Tél. <a :href="'tel:' + agency.phone"><span itemprop="telephone">{{ agency.phone }}</span></a
                        >
<!--                            <br />-->
<!--                            Mail. <a :href="'mailto:' + agency.mail"><span itemprop="email">{{ agency.mail }}</span></a>-->
                        </address>
                        <br />
                        <div class="logos">
                            <v-row style="height: 80px;">
                                <v-img class="white--text align-end" max-width="80px" src="/assets/logos/Groupe_MO.png" alt="Groupe MO Logo"> </v-img>
                                <v-img class="white--text align-end" max-width="150px" :src="agency.logo" :alt="agency.alt"> </v-img>
                            </v-row>
                        </div>
                    </div>
                </LPopup>
            </LMarker>
            <LCircleMarker
                v-for="chantier in chantiers"
                :key="chantier.id"
                :lat-lng="[chantier.latitude, chantier.longitude]"
                :radius="circle.radius"
                :color="chantier.agence === 'CMO' ? circle.colorCMO : chantier.agence === 'DMO' ? circle.colorDMO : chantier.agence === 'EMO' ? circle.colorEMO : circle.colorMO"
                :fillColor="
                    chantier.agence === 'CMO' ? circle.colorCMO : chantier.agence === 'DMO' ? circle.colorDMO : chantier.agence === 'EMO' ? circle.colorEMO : circle.colorMO
                "
                :fillOpacity="1"
            >
                <LTooltip>Chantiers fournis par {{ chantier.agence }}</LTooltip>
            </LCircleMarker>
        </LMap>
    </div>
</template>

<script>
import { LMap, LTileLayer, LMarker, LPopup, LTooltip, LCircleMarker, LControlScale } from 'vue2-leaflet'

export default {
    name: 'BlocMap',
    components: {
        LMap,
        LTileLayer,
        LMarker,
        LPopup,
        LTooltip,
        LCircleMarker,
        LControlScale,
    },
    props: {
        agencies: Array,
        chantiers: Array,
    },
    data() {
        return {
            url: 'https://{s}.tile.osm.org/{z}/{x}/{y}.png',
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            zoom: 7,
            center: [45.38648711959771, 5.737524783481884],
            bounds: null,
            circle: {
                radius: 2,
                colorEMO: '#e63b11',
                colorCMO: '#ffd51a',
                colorDMO: '#dc9f2a',
                colorMO: '#079e39',
            },
        }
    },
}
</script>

<style scoped>
.vue2leaflet-map {
    cursor: zoom-in;
}
</style>
