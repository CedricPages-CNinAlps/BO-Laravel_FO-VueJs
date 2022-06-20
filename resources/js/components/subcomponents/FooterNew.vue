<template>
    <div class="section-footer">
        <v-footer class="footer" color="#11A84B" padless>
            <v-row justify="center" no-gutters v-for="item in footerItemsList" :key="item.item"
                   style="background-color: #11a84b; width: 300px !important;">
                <v-expansion-panels flat>
                    <!--                    v-for="item in footerItemsList" :key="item.item"-->
                    <v-expansion-panel
                        style="background-color: #11a84b; color: white; flex: unset !important; display: contents">
                        <!--                        margin-top: unset; border-radius: unset; border: unset;-->
                        <v-btn color="#079e39" rounded width="200" class="my-3" style="color: white">
                            <v-expansion-panel-header>
                                {{ item.item }}
                            </v-expansion-panel-header>
                        </v-btn>
                        <v-expansion-panel-content color="#079e39"
                                                   style="max-width: 350px;
                                                   border-radius: 25px;
                                                   box-shadow: 0 3px 1px -2px rgba(0,0,0,.2),0 2px 2px 0 rgba(0,0,0,.14),0 1px 5px 0 rgba(0,0,0,.12);
                                                   justify-content: center;">
                            <div class="showBlock">
                                <v-col v-if="item.content !== null">
                                    <div v-html="item.content"></div>
                                    <div v-if="item.champs_1 !== null" v-html="item.champs_1"></div>
                                    <div v-if="item.champs_2 !== null" v-html="item.champs_2"></div>
                                    <div v-if="item.champs_3 !== null" v-html="item.champs_3"></div>
                                    <div v-if="item.champs_4 !== null" v-html="item.champs_4"></div>
                                    <div v-if="item.champs_5 !== null" v-html="item.champs_5"></div>
                                    <div v-if="item.champs_6 !== null" v-html="item.champs_6"></div>
                                    <div v-if="item.champs_7 !== null" v-html="item.champs_7"></div>
                                    <div v-if="item.champs_8 !== null" v-html="item.champs_8"></div>
                                    <div v-if="item.champs_9 !== null" v-html="item.champs_9"></div>
                                    <div v-if="item.champs_10 !== null" v-html="item.champs_10"></div>
                                    <div v-if="item.champs_11 !== null" v-html="item.champs_11"></div>
                                    <div v-if="item.champs_12 !== null" v-html="item.champs_12"></div>
                                </v-col>
                                <div class="logos-line2">
                                    <div align="center" v-for="logo in footerLogosList" :key="logo.id">
                                        <router-link v-if="logo.urlLogo !== null" :to="logo.urlLogo"
                                                     class="logos"
                                                     style="text-decoration: none" @click.native="$jump(logo.agence)">
                                            <v-img
                                                contain
                                                class="img-footer"
                                                v-if="logo.footers_id === item.id"
                                                :src="logo.srcLogo"
                                                :height="logo.heightLogo == null ? '150' : logo.heightLogo"
                                                :width="logo.widthLogo == null ? '200' : logo.widthLogo"
                                                :alt="logo.altLogo"
                                            />
                                            <p v-if="logo.footers_id === item.id && item.item !== 'Récompense'"
                                               v-html="logo.nameLogo"></p>
                                        </router-link>
                                    </div>
                                </div>
                                <div class="networks-line">
                                    <div align="center" v-for="reseau in footerNetworksList" :key="reseau.nameNetwork">
                                        <a :href="reseau.urlNetwork" target="_blank" class="network">
                                            <v-img contain class="icon-footer" v-if="reseau.footers_id === item.id"
                                                   :src="reseau.srcNetwork" :alt="reseau.altNetwork"/>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </v-expansion-panel-content>
                    </v-expansion-panel>
                </v-expansion-panels>


                <!--                <v-btn color="white" text rounded width="200" class="my-2 mx-6" @click="show = !show">-->
                <!--                    {{ item.item }}-->
                <!--                </v-btn>-->

                <!--                <v-col v-if="item.content !== null || footerLogosList !== null || footerNetworksList !== null" class="text-center white&#45;&#45;text details" cols="12">-->
                <!--                    <v-expand-transition>-->
                <!--                        <div v-show="show" class="showBlock">-->
                <!--                            <v-col v-if="item.content !== null">-->
                <!--                                <div v-html="item.content"></div>-->
                <!--                                <div v-if="item.champs_1 !== null" v-html="item.champs_1"></div>-->
                <!--                                <div v-if="item.champs_2 !== null" v-html="item.champs_2"></div>-->
                <!--                                <div v-if="item.champs_3 !== null" v-html="item.champs_3"></div>-->
                <!--                                <div v-if="item.champs_4 !== null" v-html="item.champs_4"></div>-->
                <!--                                <div v-if="item.champs_5 !== null" v-html="item.champs_5"></div>-->
                <!--                                <div v-if="item.champs_6 !== null" v-html="item.champs_6"></div>-->
                <!--                                <div v-if="item.champs_7 !== null" v-html="item.champs_7"></div>-->
                <!--                                <div v-if="item.champs_8 !== null" v-html="item.champs_8"></div>-->
                <!--                                <div v-if="item.champs_9 !== null" v-html="item.champs_9"></div>-->
                <!--                                <div v-if="item.champs_10 !== null" v-html="item.champs_10"></div>-->
                <!--                                <div v-if="item.champs_11 !== null" v-html="item.champs_11"></div>-->
                <!--                                <div v-if="item.champs_12 !== null" v-html="item.champs_12"></div>-->
                <!--                            </v-col>-->
                <!--                            <div class="logos-line">-->
                <!--                                <div align="center" v-for="logo in footerLogosList" :key="logo.id">-->
                <!--                                    <a v-if="logo.urlLogo !== null" :href="logo.urlLogo" target="_blank" class="logos" style="text-decoration: none">-->
                <!--                                        <v-img-->
                <!--                                            contain-->
                <!--                                            class="img-footer"-->
                <!--                                            v-if="logo.footers_id === item.id"-->
                <!--                                            :src="logo.srcLogo"-->
                <!--                                            :height="logo.heightLogo == null ? '150' : logo.heightLogo"-->
                <!--                                            :width="logo.widthLogo == null ? '200' : logo.widthLogo"-->
                <!--                                            :alt="logo.altLogo"-->
                <!--                                        />-->
                <!--                                        <p v-if="logo.footers_id === item.id && item.item !== 'Récompense'" v-html="logo.nameLogo"></p>-->
                <!--                                    </a>-->
                <!--                                </div>-->
                <!--                            </div>-->
                <!--                            <div class="networks-line">-->
                <!--                                <div align="center" v-for="reseau in footerNetworksList" :key="reseau.nameNetwork">-->
                <!--                                    <a :href="reseau.urlNetwork" target="_blank" class="network">-->
                <!--                                        <v-img contain class="icon-footer" v-if="reseau.footers_id === item.id"-->
                <!--                                               :src="reseau.srcNetwork" :alt="reseau.altNetwork"/>-->
                <!--                                    </a>-->
                <!--                                </div>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </v-expand-transition>-->
                <!--                </v-col>-->
            </v-row>
        </v-footer>

        <v-footer
            color="#11A84B"
            padless
            style="color: white"
        >
            <v-row
                justify="center"
                no-gutters
            >
                <v-col v-for="item in footerItemsList" :key="item.item" center>
                    <v-col style="background-color: #11a84b; color: white; font-weight: bold; flex: unset !important; display: flex; justify-content: center">
                        {{ item.item }}
                    </v-col>
                    <div class="showBlock">
                        <v-col v-if="item.content !== null">
                            <div v-html="item.content" style="font-size: 10px !important;"></div>
                            <div v-if="item.champs_1 !== null" v-html="item.champs_1"></div>
                            <div v-if="item.champs_2 !== null" v-html="item.champs_2"></div>
                            <div v-if="item.champs_3 !== null" v-html="item.champs_3"></div>
                            <div v-if="item.champs_4 !== null" v-html="item.champs_4"></div>
                            <div v-if="item.champs_5 !== null" v-html="item.champs_5"></div>
                            <div v-if="item.champs_6 !== null" v-html="item.champs_6"></div>
                            <div v-if="item.champs_7 !== null" v-html="item.champs_7"></div>
                            <div v-if="item.champs_8 !== null" v-html="item.champs_8"></div>
                            <div v-if="item.champs_9 !== null" v-html="item.champs_9"></div>
                            <div v-if="item.champs_10 !== null" v-html="item.champs_10"></div>
                            <div v-if="item.champs_11 !== null" v-html="item.champs_11"></div>
                            <div v-if="item.champs_12 !== null" v-html="item.champs_12"></div>
                        </v-col>
                        <div class="logos-line2">
                            <div align="center" v-for="logo in footerLogosList" :key="logo.id">
                                <router-link v-if="logo.urlLogo !== null" :to="logo.urlLogo"
                                             class="logos"
                                             style="text-decoration: none" @click.native="$jump(logo.agence)">
                                    <v-img
                                        contain
                                        class="img-footer"
                                        v-if="logo.footers_id === item.id"
                                        :src="logo.srcLogo"
                                        :height="logo.heightLogo == null ? '150' : logo.heightLogo"
                                        :width="logo.widthLogo == null ? '200' : logo.widthLogo"
                                        :alt="logo.altLogo"
                                    />
                                    <p v-if="logo.footers_id === item.id && item.item !== 'Récompense'"
                                       style="font-size: 14px !important;">{{ logo.nameLogo }}</p>
                                </router-link>
                            </div>
                        </div>
                        <div class="networks-line">
                            <div align="center" v-for="reseau in footerNetworksList" :key="reseau.nameNetwork">
                                <a :href="reseau.urlNetwork" target="_blank" class="network">
                                    <v-img contain class="icon-footer" v-if="reseau.footers_id === item.id"
                                           :src="reseau.srcNetwork" :alt="reseau.altNetwork"/>
                                </a>
                            </div>
                        </div>
                    </div>
                </v-col>
            </v-row>
        </v-footer>

        <div>
            <v-col class="py-4 text-center white--text basFooter">
                <router-link to="/" @click.native="$scrollToTop">
                    <v-img class="pb-4" alt="Groupe MO Logo" contain src="/assets/logos/Groupe_MO.svg" width="100"/>
                </router-link>
                ©Copyright Groupe MO {{ new Date().getFullYear() }}. Tous droits réservés <br/>
            </v-col>
        </div>
    </div>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'FooterNew',
    data: () => ({
        show: false,
        reveal: false,
    }),
    computed: {
        footerItemsList() {
            return store.getters['general/footerItemsList']
        },
        footerLogosList() {
            return store.getters['general/footerLogosList']
        },
        footerNetworksList() {
            return store.getters['general/footerNetworksList']
        },
    },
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
        //background-color: #11a84b;
        width: auto;
        font-size: 10pt !important;
        //height: 300px;
    }

    .img-footer {
        //max-height: 250px;
        //max-width: 250px;
        margin-top: 10px;
        margin-bottom: 10px;
        margin-right: 40px !important;
        margin-left: 40px !important;
        justify-content: center !important;
        align-items: flex-start !important;
    }

    .icon-footer {
        max-height: 40px;
        max-width: 40px;
        margin: 10px;
        justify-content: center !important;
        align-items: flex-start !important;
        color: white;
    }

    ::v-deep .v-expansion-panel-content__wrap {
        display: flex;
    }

    .logos-line {
        display: flex;
        justify-content: center;

        p {
            text-align: center !important;
        }
    }

    .logos-line2 {
        display: flex;
        flex-direction: column;

        p {
            text-align: center !important;
        }
    }

    .networks-line {
        display: flex;
        justify-content: center;
    }

    .matomoConsent {
        height: 200px;
        width: 1200px
    }

    @media (max-width: 768px) {
        .logos-line {
            display: grid;
        }

        .matomoConsent {
            width: 350px !important
        }

        .consentTall {
            font-size: x-small;
        }
    }

    @media (max-width: 1200px) {
        .matomoConsent {
            width: 600px
        }
    }

    .consentTracking {
        display: flex;
        justify-content: center;
    }
}

.basFooter {
    background-color: #11a84b;
    display: flex;
    flex-direction: column;
    align-items: center;
}
</style>
