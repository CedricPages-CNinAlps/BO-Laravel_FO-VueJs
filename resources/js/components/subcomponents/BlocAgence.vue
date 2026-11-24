<template>
    <v-hover v-slot="{ isHovering: hover, props: hoverProps }">
        <v-card v-bind="hoverProps" v-if="agencyName !== 'Démo Shop'" itemscope itemtype="https://schema.org/LocalBusiness" class="my-12 agency-bloc" elevation="8" :id="agencyName">
            <v-img class="text-white align-end" max-height="150px" :src="agencyImg" :alt="agencyAlt" itemprop="logo" cover></v-img>
            <v-card-title class="localisation-agency"><h3><span itemprop="name">Agence {{ agencyName }}</span></h3>
            </v-card-title>
            <v-card-text itemprop="address" itemscope itemtype="https://schema.org/PostalAddress" class="text-body-1 text-grey-darken-1 text-center"><span
                itemprop="addressLocality">{{ agencyLocalisation }}</span></v-card-text>
            <v-fade-transition>
                <router-link class="detail" to="/agences" itemprop="url" @click="$jump(agencyName)">
                    <v-overlay
                        v-if="hover"
                        contained :model-value="true" persistent class="align-center justify-center"
                        scrim="#036358" opacity="0.46"
                    >
                        <v-btn color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
            </v-fade-transition>
        </v-card>
        <v-card v-bind="hoverProps" v-else itemscope itemtype="https://schema.org/LocalBusiness" class="my-12 agency-bloc" elevation="8" :id="agencyName">
            <v-img class="text-white align-end" max-height="150px" :src="agencyImg" :alt="agencyAlt" itemprop="logo" cover></v-img>
            <v-card-title class="localisation-agency"><h3><span itemprop="name">Agence {{ agencyName }}</span></h3>
            </v-card-title>
            <v-card-text itemprop="address" itemscope itemtype="https://schema.org/PostalAddress" class="text-body-1 text-grey-darken-1 text-center"><span
                itemprop="addressLocality">{{ agencyLocalisation }}</span></v-card-text>
            <v-fade-transition>
                <a class="detail" href="https://boutique.groupe-demo.example" target="_blank" itemprop="url" @click="$jump(agencyName)">
                    <v-overlay
                        v-if="hover"
                        contained :model-value="true" persistent class="align-center justify-center"
                        scrim="#036358" opacity="0.46"
                    >
                        <v-btn color="#079e39">Commander en ligne</v-btn>
                    </v-overlay>
                </a>
            </v-fade-transition>
        </v-card>
    </v-hover>
</template>

<script>
export default {
    name: 'BlocAgence',
    props: {
        agencyImg: String,
        agencyName: String,
        agencyLocalisation: String,
        agencyAlt: String,
    },
    data: () => ({
        overlay: false,
    }),
}
</script>

<style lang="scss" scoped>
.agency-bloc {
    margin-top: 20px;
    margin-bottom: 20px;
    width: 280px;

    .localisation-agency {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc {
            max-width: 300px !important;
        }
    }
}
</style>
