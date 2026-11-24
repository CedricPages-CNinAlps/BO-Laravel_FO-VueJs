<template>
    <div class="map" style="height: 60vh" itemscope itemtype="https://schema.org/LocalBusiness">
        <LMap :zoom="zoom" :center="center" :options="{scrollWheelZoom: false}" :use-global-leaflet="false">
            <l-control-scale position="topright" :imperial="false" :metric="true"></l-control-scale>
            <LTileLayer :url="url" :attribution="attribution"></LTileLayer>
            <LMarker v-for="agency in agencies" :key="agency.name" :lat-lng="[agency.latitude, agency.longitude]"
                     itemscope itemtype="https://schema.org/LocalBusiness">
                <LTooltip itemprop="name">{{ agency.name }}</LTooltip>
                <LPopup>
                    <div class="adresse" v-if="agency.address !== ''">
                        <h3><span itemprop="name">Agence {{ agency.name }}</span></h3>
                        <address itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                            <span itemprop="streetAddress">{{ agency.address }}, </span>
                            <span itemprop="postalCode">{{ agency.postal_code }}</span>
                            <span itemprop="addressLocality">{{ agency.city }}, {{ agency.country }}</span>
                            <br/>
                            <br/>
                            Tél. <a :href="'tel:' + agency.phone"><span itemprop="telephone">{{
                                agency.phone
                            }}</span></a>
                            <!--                            <br />-->
                            <!--                            Mail. <a :href="'mailto:' + agency.mail"><span itemprop="email">{{ agency.mail }}</span></a>-->
                        </address>
                        <v-card-actions class="button-contact" itemprop="contactPoint">
                            <router-link class="detail" :to="{name: 'contact', state: {agenc: agency.name}}"
                                         @click="$scrollToTop">
                                <v-btn class="btn-contact" color="#079e39" variant="text" rounded elevation="1">
                                    Nous contacter
                                </v-btn>
                                <br><br>
                            </router-link>
                        </v-card-actions>
                        <div class="logos">
                            <v-row class="rowLogo" style="height: 80px;">
                                <v-img class="text-white align-end" height="80px" width="150px" :src="agency.logo"
                                       :alt="agency.alt" itemprop="logo" style="margin-right: 10px" cover></v-img>
                                <v-img class="text-white align-end" max-width="80px" src="/assets/logos/logo-groupe.svg"
                                       alt="Groupe Démo Logo" itemprop="logo" cover></v-img>
                            </v-row>
                        </div>
                    </div>
                    <div class="adresse" v-else>
                        <h3><span itemprop="name">Agence {{ agency.name }}</span></h3>
                        <v-card-actions class="button-contact">
                            <a class="mo-shop e-commerce groupe-mo" href="https://boutique.groupe-demo.example">
                                <v-btn class="btn-contact" color="#079e39"
                                       variant="text" rounded elevation="1" target="_blank"
                                >Commander sur le Démo Shop
                                </v-btn>
                            </a>
                        </v-card-actions>
                        <div class="logos">
                            <a href="https://boutique.groupe-demo.example" target="_blank">
                                <v-row class="rowLogo" style="height: 80px; margin: unset">
                                    <v-img class="text-white align-end" height="80px" width="150px" :src="agency.logo"
                                           :alt="agency.alt" itemprop="logo" style="margin-right: 10px" cover></v-img>
                                    <v-img class="text-white align-end" max-width="80px"
                                           src="/assets/logos/logo-groupe.svg"
                                           alt="Groupe Démo Logo" itemprop="logo" cover></v-img>
                                </v-row>
                            </a>
                        </div>
                    </div>
                </LPopup>
            </LMarker>
            <LCircleMarker
                v-for="chantier in chantiers"
                :key="chantier.id"
                :lat-lng="[chantier.latitude, chantier.longitude]"
                :radius="circle.radius"
                :color="chantier.agence === 'AMN' ? circle.colorCMO : chantier.agence === 'AMS' ? circle.colorDMO : circle.colorMO"
                :fillColor="
                    chantier.agence === 'AMN' ? circle.colorCMO : chantier.agence === 'AMS' ? circle.colorDMO : circle.colorMO
                "
                :fillOpacity="1"
            >
                <LTooltip>Chantiers fournis par {{ chantier.agence }}</LTooltip>
            </LCircleMarker>
        </LMap>
    </div>
</template>

<script>
import {LMap, LTileLayer, LMarker, LPopup, LTooltip, LCircleMarker, LControlScale} from '@vue-leaflet/vue-leaflet'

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
            zoom: 9,
            center: [44.25511834963353, 4.0355365193666], // démo : décalé comme les agences et chantiers (DemoContenuFictif::SHIFT)
            bounds: null,
            circle: {
                radius: 2,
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

.adresse {
    display: flex;
    flex-direction: column;
    align-content: center;
    align-items: center;
}

.button-contact {
    display: flex;
    justify-content: center;
    padding-top: 20px;
}

.logos {
    padding-bottom: 20px;
}

.rowLogo {
    height: 80px;
    flex-direction: column;
    align-content: center;
}
</style>
