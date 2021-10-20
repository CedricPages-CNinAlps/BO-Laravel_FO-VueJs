<template>
    <v-app id="catalogue">
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

        <BlocContent
            v-for="content in contentsList"
            :key="content.titre_h2"
            v-if="content.header_onglets_id === idPage && content.position === 'top'"
            :content="content.content"
            :title="content.titre_h2"/>

        <v-container class="section-produits">
            <BlocProduit class="products"
                v-for="product in productsList"
                :key="product.id"
                :product="product"
            />
        </v-container>

        <BlocContent
            v-for="content in contentsList"
            :key="content.titre_h2"
            v-if="content.header_onglets_id === idPage && content.position === 'center'"
            :content="content.content"
            :title="content.titre_h2"/>

        <BlocContent
            v-for="content in contentsList"
            :key="content.titre_h2"
            v-if="content.header_onglets_id === idPage && content.position === 'bottom'"
            :content="content.content"
            :title="content.titre_h2"/>

    </v-app>
</template>

<script>
import {mapState} from "vuex";
import BlocContent from "./subcomponents/BlocContent";
import Jumbotron from "./subcomponents/Jumbotron";
import BlocProduit from "./subcomponents/BlocProduit";

export default {
    name: "Catalogue",
    components: {BlocProduit, BlocContent, Jumbotron},
    data: () => ({
        idPage: 3,
    }),
    computed: {
        ...mapState([
            'jumbotronsList',
            'contentsList',
            'productsList'
        ])
    },
    mounted() {
        this.$matomo && this.$matomo.trackPageView(this.name);
        // let matomoScript = document.createElement('script')
        // matomoScript.setAttribute('src', 'vue-matomo/dist/vue-matomo.js')
        // document.head.appendChild(matomoScript)
    },
}
</script>

<style lang="scss" scoped>

.section-produits{
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}

</style>
