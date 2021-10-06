<template>
    <div class="map" style="height: 60vh">
        <LMap :zoom="zoom" :center="center">
            <l-control-scale position="topright" :imperial="false" :metric="true"></l-control-scale>
            <LTileLayer :url="url" :attribution="attribution"></LTileLayer>
            <LCircleMarker
                v-for="chantier in chantiers"
                :key="chantier.id"
                :lat-lng="[chantier.latitude, chantier.longitude]"
                :radius="circle.radius"
                :color='chantier.agence === "CMO" ? circle.colorCMO : chantier.agence === "DMO" ? circle.colorDMO : chantier.agence === "EMO" ? circle.colorEMO : circle.colorMO '
                :fillColor='chantier.agence === "CMO" ? circle.colorCMO : chantier.agence === "DMO" ? circle.colorDMO : chantier.agence === "EMO" ? circle.colorEMO : circle.colorMO '
                :fillOpacity=1
            >
                <LTooltip>Chantiers fournis par {{ chantier.agence }}</LTooltip>
            </LCircleMarker>
            <LMarker
                v-for="agency in agencies"
                :key=agency.name
                :lat-lng="[agency.latitude, agency.longitude]">
                <LTooltip>{{ agency.name }}</LTooltip>
                <LPopup>
                    <div>
                        <h3>{{ agency.name }}</h3>
                        <address>
                            <span itemprop="streetAddress">{{ agency.address }}, </span>
                            <span itemprop="addressLocality">{{ agency.postal_code }} {{ agency.city }}, </span>
                            <span>{{ agency.country }}</span><br>
                            <br>
                            <a :href='"tel:"+ agency.phone' itemprop="telephone">Tél. {{ agency.phone }}</a><br>
                            <a :href='"mailto:"+ agency.mail' itemprop="email">Mail. {{ agency.mail }}</a>
                        </address>
                        <br>
                        <div class="logos">
                            <v-row>
                            <v-img
                                class="white--text align-end"
                                max-width="90px"
                                src="/assets/logos/Groupe_MO.png"
                                alt="Groupe MO Logo"
                            >
                            </v-img>
                            <v-img
                                class="white--text align-end"
                                max-width="150px"
                                :src=agency.logo
                                :alt="agency.alt"
                            >
                            </v-img>
                            </v-row>
                        </div>
                    </div>
                </LPopup>
            </LMarker>
        </LMap>
    </div>
</template>

<script>
import {LMap, LTileLayer, LMarker, LPopup, LTooltip, LCircleMarker, LControlScale} from "vue2-leaflet";

export default {
    name: "BlocMap",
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
            url: "https://{s}.tile.osm.org/{z}/{x}/{y}.png",
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            zoom: 7,
            center: [45.38648711959771, 5.737524783481884],
            bounds: null,
            circle: {
                radius: 5,
                colorEMO: '#F04923',
                colorCMO: '#FED332',
                colorDMO: '#F8B226',
                // colorDMO: '#DAC029',
                colorMO: '#11A84B'
            },
        }
    }
}
</script>

<style scoped>

.vue2leaflet-map {
    cursor: zoom-in;
}
</style>
