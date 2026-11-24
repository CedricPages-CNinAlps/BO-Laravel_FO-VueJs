<template>
    <div class="header" itemscope itemtype="https://schema.org/Organization">
        <span itemprop="name" hidden>Groupe Démo</span>
        <h2 v-if="preprod === 'https://www.preprod.groupe-demo.example'"
            style="color: red; border: dashed red;margin: 20px 50px 20px 50px;padding-bottom: 20px; padding-top: 20px !important">
            PREPRODUCTION --> <a href="/bo-groupe-mo" target="_blank">Backoffice Preprod</a></h2>
        <v-container
            style="display: flex !important; flex-direction: column !important; align-items: center !important; margin-top: 20px; padding-bottom: unset">
            <v-row itemprop="brand" no-gutters itemscope itemtype="https://schema.org/Brand">
                <router-link to="/" @click="$scrollToTop">
                    <span itemprop="name" hidden>Groupe Démo logo</span>
                    <v-img itemprop="logo" alt="Groupe Démo Logo" class="shrink logo-groupe"
                           src="/assets/logos/logo-groupe.svg"/>
                    <!--                    transition="scale-transition"-->
                </router-link>
            </v-row>
            <v-row>
                <!--                    <v-btn large color="#ffd51A" style="margin-top: 20px"-->
                <!--                           href="https://my.weezevent.com/evenement-demo-2022-amn-saint-exemple" target="_blank"-->
                <!--                           title="1ères journées de l'innovation du Groupe Démo à Saint-Exemple">-->
                <!--                        <v-icon-->
                <!--                            color="black"-->
                <!--                            class="pr-5"-->
                <!--                            large-->
                <!--                        >mdi-calendar-->
                <!--                        </v-icon>-->
                <!--                        30 juin 2022 - AMN Saint-Exemple-->
                <!--                        <br>-->
                <!--                        Inscrivez-vous aux JIMO-->
                <!--                    </v-btn>-->
<!--                <SearchModule/>-->
            </v-row>
        </v-container>
        <!--        <SectionBanner />-->
        <v-toolbar flat color="white" class="nav-toolbar" height="auto">
            <!--MENU DESKTOP-->
            <v-app-bar-nav-icon @click=" drawer = !drawer " size="x-large"
                                class="text-green burger-icon">
            </v-app-bar-nav-icon>
            <div class="movingButton">
                <div v-for="tab in activateOngletsList"
                     :key="tab.id">
                    <v-btn color="grey-lighten-4" variant="elevated"
                           class="navigation"
                           :to="tab.route"
                           v-if="tab.route !== '/shop'"
                    >
                        <v-icon
                            color="#079e39"
                            class="pr-5"
                            size="36"
                        >
                            {{ tab.icon }}
                        </v-icon>
                        {{ tab.onglet }}
                    </v-btn>
                    <v-btn v-else color="grey-lighten-4" variant="elevated"
                           class="navigation"
                           :href="witchShop"
                           target="_blank"
                    >
                        <v-icon
                            color="#079e39"
                            class="pr-5"
                            size="36"
                        >
                            {{ tab.icon }}
                        </v-icon>
                        {{ tab.onglet }}
                    </v-btn>
                </div>
            </div>
        </v-toolbar>

        <!--            MENU MOBILE-->
        <!--        transition="dialog-bottom-transition center"-->
        <v-dialog class="dialMenu" v-model="drawer" style="width: 260px !important;"
                  transition="dialog-bottom-transition center">
            <v-card style="width: 260px !important;">
                <v-row class="pa-6">
                    <v-spacer></v-spacer>
                    <router-link to="/" class="logo-mobile">
                        <v-img
                            @click="drawer = !drawer"
                            alt="Groupe Démo Logo" class="shrink" src="/images/import/logos/20220323094635.svg"
                            width="100"></v-img>
                    </router-link>
                </v-row>

                <v-list style="display: grid; justify-content: center">
                    <v-list-item-title style="width: 220px !important">
                        <div>
                            <div v-for="tab in activateOngletsList"
                                 :key="tab.id">
                            <v-btn style="margin-bottom: 20px"
                                   color="grey-lighten-4" variant="elevated"
                                   @click="drawer = !drawer"
                                   v-if="tab.route !== '/shop'"
                                   :to="tab.route">
                                <v-icon
                                    end
                                    color="#079e39"
                                    class="pr-5"
                                >
                                    {{ tab.icon }}
                                </v-icon>
                                {{ tab.onglet }}
                            </v-btn>
                            <v-btn style="margin-bottom: 20px"
                                   v-else
                                   color="grey-lighten-4" variant="elevated"
                                   @click="drawer = !drawer"
                                   :href="witchShop"
                                   target="_blank"
                                   >
                                <v-icon
                                    end
                                    color="#079e39"
                                    class="pr-5"
                                >
                                    {{ tab.icon }}
                                </v-icon>
                                {{ tab.onglet }}
                            </v-btn>
                            </div>
                        </div>
                    </v-list-item-title>
                </v-list>
            </v-card>
        </v-dialog>
        <!--                </v-toolbar>-->

    </div>
</template>

<script>
import '@mdi/font/css/materialdesignicons.css'
import store from "../../stores/app";
import SearchModule from "../sections/SearchModule";
import SectionBanner from "../sections/SectionBanner";

export default {
    name: 'Header',
    components: {SectionBanner, SearchModule},
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
        shop: "https://boutique.groupe-demo.example",
        preshop: "https://preprod-boutique.groupe-demo.example",
        drawer: false,
        scope: '',
        icons: {
            iconfont: 'mdi', // default - only for display purposes
        },
    }),
    computed: {
        ongletsList() {
            return store.getters['general/ongletsList']
        },
        activateOngletsList() {
            return this.ongletsList.filter(onglets => {
                if (onglets.visibility === 'on') {
                    return onglets
                }
            })
        },
        witchShop() {
            return this.preprod === 'https://www.preprod.groupe-demo.example' ? this.preshop : this.shop
        }
    },
    // filters: {
    //     ongletRoute: function (route, numberOfProduct) {
    //         return route === '/nos-produits' && numberOfProduct === null ? null : route
    //     },
    //     ongletProduct: function (onglet, numberOfProduct) {
    //         return onglet === 'Nos produits' && numberOfProduct === null ? null : onglet
    //     },
    //     ongletIcon: function (icon, numberOfProduct) {
    //         return icon === 'mdi-barcode-scan' && numberOfProduct === null ? null : icon
    //     }
    // }
}
</script>

<style lang="scss" scoped>

.navigation {
    margin: 10px 30px 10px 30px;
    /*margin-right: 30px;
    margin-left: 30px;
    margin-bottom: 10px;
    margin-top: 10px;*/
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    align-content: center;
    font-weight: bold;
    text-decoration: none;
    background-color: transparent;

    /*:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b !important;
        background-color: #00a12c2a;
        padding: 10px;
    }*/

    .btn-navigation {
        background-color: transparent;
    }
}

.logo-groupe {
    width: 200px;
}

.nav-toolbar {
    margin-top: 20px;
    display: flex;
    align-items: center;
    flex-direction: column;
    align-content: center;
}

.movingButton {
    height: auto !important;
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    padding-bottom: 10px;
}

.burger-icon {
    display: none;
}


.logo-mobile {
    display: flex;
    justify-content: center;
}

@media (max-width: 950px) {

    .logo-mobile {
        display: flex;
        justify-content: center;
    }

    .burger-icon {
        display: block;
    }

    .navigation {
        display: none;
    }

    .logo-groupe {
        width: 150px;
    }
}

</style>
