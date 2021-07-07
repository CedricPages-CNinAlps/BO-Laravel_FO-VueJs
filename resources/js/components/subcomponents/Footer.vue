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
                               :src="item.image" :alt="item.alt"/>
                        <v-img class="img-footer"
                               v-for="(image, i) in item.images"
                               :key="i"
                               :src="image.src" max-height="50px" :alt="image.alt"/>
                        <v-img class="icon-footer"
                               v-for="(reseau, i) in item.reseaux"
                               :key="i"
                               :src="reseau.src" :alt="reseau.alt" />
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

<style scoped>

</style>
