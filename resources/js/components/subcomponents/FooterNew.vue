<template>
    <div>
        <v-footer
            class="footer"
            color="#11A84B"
            padless
        >
            <v-row
                justify="center"
                no-gutters
                v-for="item in footerItemsList"
                :key="item.item"
            >
                <v-btn
                    color="white"
                    text
                    rounded
                    class="my-2"
                    @click="show = !show"
                >
                    {{ item.item }}
                </v-btn>

                <v-col
                    class="text-center white--text details"
                    cols="12"
                >
                    <v-expand-transition>

                        <div v-show="show" class="showBlock">
                            <v-col>
                                <div v-html="item.content"></div>
                                <div v-html="item.champs_1"></div>
                                <div v-html="item.champs_2"></div>
                                <div v-html="item.champs_3"></div>
                                <div v-html="item.champs_4"></div>
                                <div v-html="item.champs_5"></div>
                                <div v-html="item.champs_6"></div>
                                <div v-html="item.champs_7"></div>
                                <div v-html="item.champs_8"></div>
                                <div v-html="item.champs_9"></div>
                                <div v-html="item.champs_10"></div>
                                <div v-html="item.champs_11"></div>
                                <div v-html="item.champs_12"></div>
                            </v-col>
                            <div
                                align="center"
                                v-for="logo in footerLogosList"
                                :key="logo.id">
                                <a :href="logo.urlLogo" target="_blank" class="logos">
                                    <v-img
                                        contain
                                        class="img-footer"

                                        v-if="logo.footers_id === item.id"
                                        :src="logo.srcLogo"
                                        :height="logo.heightLogo == null ? '150' : logo.heightLogo"
                                        :width="logo.widthLogo == null ? '200' : logo.widthLogo"
                                        :alt="logo.altLogo"
                                    />
                                </a>
                                <p
                                    v-if="logo.footers_id === item.id"
                                    v-html="logo.nameLogo"></p>
                            </div>
                            <div
                                align="center"
                                v-for="reseau in footerNetworksList"
                                :key="reseau.nameNetwork">
                                <a :href="reseau.urlNetwork" target="_blank" class="network">
                                    <v-img
                                        contain
                                        class="icon-footer"
                                        v-if="reseau.footers_id === item.id"
                                        :src="reseau.srcNetwork"
                                        :alt="reseau.altNetwork"/>
                                </a>
                            </div>

                        </div>
                    </v-expand-transition>
                </v-col>
            </v-row>
        </v-footer>

        <div>
            <v-col class="py-4 text-center white--text basFooter">
                <v-img
                    class="pb-4"
                    alt="Groupe MO Logo"
                    contain
                    src="/assets/logos/Groupe_MO.png"
                    width="100"
                />
                {{ new Date().getFullYear() }} <br>
            </v-col>
        </div>
        <v-footer
            class="footer"
            color="#079e39"
        >
            <v-row
                justify="center"
                no-gutters
            >
                <v-btn
                    color="white"
                    text
                    rounded
                    class="my-2"
                    @click="showRGPD = !showRGPD"
                >
                    Gestion de l'accord de suivi de navigation
                </v-btn>

                <v-col
                    class="text-center white--text details"
                    cols="12"
                >
                    <v-expand-transition>
                        <div v-show="showRGPD">
                                <iframe
                                    style="border: 0; height: auto; width: 2000px; text-align: center;"
                                    src="http://localhost/matomo/index.php?module=CoreAdminHome&action=optOut&language=fr&backgroundColor=079e39&fontColor=ffffff&fontSize=&fontFamily="
                                ></iframe>
                        </div>
                    </v-expand-transition>
                </v-col>
            </v-row>
        </v-footer>
    </div>
</template>

<script>
import {mapState} from "vuex";

export default {
    name: "FooterNew",
    data: () => ({
        show: false,
        showRGPD: false,
    }),
    mounted() {
        this.$store.dispatch('loadFooterItemsList'),
            this.$store.dispatch('loadFooterLogosList'),
            this.$store.dispatch('loadFooterNetworksList')
    },
    computed: {
        ...mapState([
            'footerItemsList',
            'footerLogosList',
            'footerNetworksList'
        ])
    }
}
</script>

<style lang="scss" scoped>

.v-footer {
    display: flex;
    align-items: flex-start;

    .details {
        display: flex;
        flex-direction: column;
    }

    .showBlock {
        background-color: #11A84B;
        /* height: 300px;*/
    }

    #vuetify-theme-stylesheet > .showBlock > a {
        color: white !important;
    }

    .img-footer {
        /*max-height: 250px;
        max-width: 250px;*/
        margin-top: 10px;
        margin-right: 40px !important;
        margin-left: 40px !important;
        justify-content: center !important;
        align-items: flex-start !important;
    }

    .icon-footer {
        max-height: 50px;
        max-width: 50px;
        margin: 10px;
        justify-content: center !important;
        align-items: flex-start !important;
        color: white;
    }

    ::v-deep .v-expansion-panel-content__wrap {
        display: flex;
    }

}

.basFooter {
    background-color: #11A84B;
    display: flex;
    flex-direction: column;
    align-items: center
}

</style>
