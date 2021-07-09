<template>
    <v-card
        class="mx-auto my-12"
        max-width="374"
    >
        <template slot="progress">
            <v-progress-linear
                color="deep-purple"
                height="10"
                indeterminate
            ></v-progress-linear>
        </template>

        <v-img
            height="250"
            src="https://cdn.vuetifyjs.com/images/cards/cooking.png"
        ></v-img>

        <v-card-title>Cafe Badilico</v-card-title>

        <v-card-text>
            <v-row
                align="center"
                class="mx-0"
            >
                <v-rating
                    :value="4.5"
                    color="amber"
                    dense
                    half-increments
                    readonly
                    size="14"
                ></v-rating>

                <div class="grey--text ms-4">
                    4.5 / 5
                </div>
            </v-row>

            <div class="my-4 text-subtitle-1">
                $ • Italian, Cafe
            </div>

            <div>Small plates, salads & sandwiches - an intimate setting with 12 indoor seats plus patio seating.</div>
        </v-card-text>

        <v-card-actions>
            <router-link
                @click.native="$scrollToTop"
                class="detail"
                :to="{
                    name:'produit',
                    params:{
                        id:id,
                        url_title:url_title,
                        product:product
                    }}">
            <v-btn
                color="deep-purple lighten-2"
                text
            >
                Plus d'information
            </v-btn>
            </router-link>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    name: "BlocProduit",
    props: {
        product: Object
    }
}
</script>

<style scoped>

</style>
