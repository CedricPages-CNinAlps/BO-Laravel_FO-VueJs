<template>
    <v-row justify="center" class="footer">
        <v-expansion-panels focusable>
            <v-expansion-panel class="footer-items"
                               v-for="item in footerItemsList"
                               :key="item.id"
            >
                <v-expansion-panel-header>
                    <h3 v-html="item.item"></h3>
                </v-expansion-panel-header>
                <v-expansion-panel-content>
                    <div class="text-center footer-items-paragraphe" v-html="item.content"></div>
                    <div class="text-center footer-items-paragraphe" v-html="item.street"></div>
                    <div class="text-center footer-items-paragraphe" v-html="item.city"></div>
                    <div class="text-center footer-items-paragraphe" v-html="item.country"></div>
                    <v-img class="img-footer"
                           v-for="logo in footerLogosList"
                           :key="logo.id"
                           v-if="logo.footers_id === item.id"
                           :src="logo.srcLogo"
                           max-height="'logo.heightLogo' px" max-width="'logo.widthLogo' px" :alt="logo.altLogo"/>
                    <v-img class="icon-footer"
                           v-for="reseau in footerNetworksList"
                           :key="reseau.id"
                           v-if="reseau.footers_id === item.id"
                           :src="reseau.srcNetwork" :alt="reseau.altNetwork"/>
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
        max-height: 150px;
        max-width: 150px;
        margin: 10px;
        justify-content: center !important;
        align-items: center !important;
    }

    .icon-footer {
        max-height: 50px;
        max-width: 50px;
        margin: 10px;
        justify-content: center !important;
        align-items: center !important;
    }

}
</style>
