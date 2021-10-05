<template>
    <v-footer
        class="footer"
        color="green darken-4"
        padless
    >
        <v-row
            justify="center"
            no-gutters
        >
            <v-btn
                v-for="item in footerItemsList"
                :key="item.item"
                color="white"
                text
                rounded
                class="my-2"
                @click="show = !show"
            >
                {{ item.item }}
            </v-btn>
            <v-col
                class="text-center white--text"
                cols="12"
            >
                <v-expand-transition>
                    <div v-show="show">
                        <v-divider></v-divider>

                        <v-card-text v-html="show" />

                    </div>
                </v-expand-transition>
            </v-col>
            <v-col
                class="py-4 text-center white--text"
                cols="12"
            >
                {{ new Date().getFullYear() }} — <strong> Le Groupe MO et ses Agences CMO - DMO - EMO</strong>
            </v-col>
        </v-row>
    </v-footer>
</template>

<script>
import {mapState} from "vuex";

export default {
    name: "FooterNew",
    data: () => ({
        show: false,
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

</style>
