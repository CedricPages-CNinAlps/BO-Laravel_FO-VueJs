<template>
    <v-hover v-slot="{ hover }">
        <v-card class="mx-auto my-12 agency-bloc" elevation="8" itemscope itemtype="https://schema.org/Organization">
            <v-img class="white--text align-end" max-height="200px" :src="agencyImg" :alt="agencyAlt"></v-img>

            <v-card-title class="localisation-agency"><span itemprop="name">Agence {{ agencyName }}</span>
            </v-card-title>
            <v-card-text class="body-1 grey--text text--darken-1 text-center"><span
                itemprop="addressLocality">{{ agencyLocalisation }}</span></v-card-text>
            <v-fade-transition>
                <router-link class="detail" to="/agences" itemprop="targetUrl" @click.native="$scrollToTop">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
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
    width: 374px;

    .localisation-agency,
    .button-agency {
        display: flex;
        justify-content: center;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .detail {
        text-decoration: none;
    }

    @media only screen and (min-width: 800px) {
        .agency-bloc {
            max-width: 350px !important;
        }
    }
}
</style>
