<template>

</template>

<script>
import {mapState} from "vuex";

export default {
    name: "FooterNew",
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
