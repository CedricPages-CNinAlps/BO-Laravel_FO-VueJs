<template>
    <v-row justify="center" class="footer">
        <v-expansion-panels focusable>
            <v-expansion-panel class="footer-items"
                               v-for="item in footerItemsList"
                               :key="item.item"
            >
                <v-expansion-panel-header>
                    <h3 v-html="item.item"></h3>
                </v-expansion-panel-header>
                <v-expansion-panel-content>
                    <v-col
                        align="center"
                        class="mx-0 footer-items-paragraphe"
                    >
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
                        <a :href="logo.urlLogo" target="_blank">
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
                        v-for="reseau in footerNetworksList"
                        :key="reseau.nameNetwork">
                    <a :href="reseau.urlNetwork" target="_blank">
                    <v-img
                        contain
                        class="icon-footer"
                        v-if="reseau.footers_id === item.id"
                        :src="reseau.srcNetwork"
                        :alt="reseau.altNetwork"/>
                    </a>
                    </div>
                </v-expansion-panel-content>
            </v-expansion-panel>
        </v-expansion-panels>
    </v-row>
</template>

<script>
import {mapState} from "vuex";

export default {
    name: "Footer",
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

.footer {
    margin-top: 20px;


    .footer-items {
        background-color: #00A12C2A !important;
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: center !important;
        align-items: center !important;
    }

    .footer-items-paragraphe {
        color: #000000DB;
    }

    .img-footer {
        /*max-height: 250px;
        max-width: 250px;*/
        margin-top: 10px;
        margin-right: 40px !important;
        margin-left: 40px !important;
        justify-content: center !important;
        align-items: center !important;
    }

    .icon-footer {
        max-height: 50px;
        max-width: 50px;
        margin: 10px;
        justify-content: center !important;
        align-items: center !important;
        fill: white;
    }

    ::v-deep .v-expansion-panel-content__wrap {
        display: flex;
    }

}
</style>
