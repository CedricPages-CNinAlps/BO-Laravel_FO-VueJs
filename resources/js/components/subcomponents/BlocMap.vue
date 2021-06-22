<template>
    <div class="map" style="height: 60vh">
        <LMap :zoom="zoom" :center="center">
            <l-control-scale position="topright" :imperial="false" :metric="true"></l-control-scale>
            <LTileLayer :url="url"></LTileLayer>
<!--            <LCircleMarker-->
<!--                v-for="(siteConstruction, i) in constructionSites"-->
<!--                :key="i"-->
<!--                :lat-lng="[siteConstruction.constructionSiteLatitude, siteConstruction.constructionSiteLongitude]"-->
<!--                :radius="circle.radius"-->
<!--                :color='siteConstruction.constructionSiteAgence === "CMO" ? circle.colorCMO : siteConstruction.constructionSiteAgence === "DMO" ? circle.colorDMO : siteConstruction.constructionSiteAgence === "EMO" ? circle.colorEMO : circle.colorMO '-->
<!--                :fillColor='siteConstruction.constructionSiteAgence === "CMO" ? circle.colorCMO : siteConstruction.constructionSiteAgence === "DMO" ? circle.colorDMO : siteConstruction.constructionSiteAgence === "EMO" ? circle.colorEMO : circle.colorMO '-->
<!--                fillOpacity="1"-->
<!--            >-->
<!--                <LTooltip>Chantiers fournis par {{ siteConstruction.constructionSiteAgence }}</LTooltip>-->
<!--            </LCircleMarker>-->
            <LMarker
                v-for="agency in agencies"
                :key=agency.id
                :lat-lng="[agency.latitude, agency.longitude]">
                <LTooltip>{{ agency.name }}</LTooltip>
                <LPopup>
                    <div @click="innerClick">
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
                            <v-img
                                class="white--text align-end"
                                max-width="90px"
                                src="../assets/Groupe_MO.png"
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
        agencies: Object,
    },
    data() {
        return {
            url: "https://{s}.tile.osm.org/{z}/{x}/{y}.png",
            zoom: 7,
            center: [45.38648711959771, 5.737524783481884],
            bounds: null,
            circle: {
                radius: 2.5,
                colorEMO: '#F04923',
                colorCMO: '#FED332',
                colorDMO: '#DAC029',
                colorMO: '#11A84B'
            },
        }
    }
}
</script>

<style scoped>

</style>
