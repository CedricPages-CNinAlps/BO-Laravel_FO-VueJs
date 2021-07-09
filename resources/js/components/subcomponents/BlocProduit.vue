<template>
    <v-card
        class="mx-auto my-12"
        max-width="374"
    >
        <v-img
            height="250"
            :src="product.src"
            :alt="product.alt"
        ></v-img>

        <v-card-title v-html="product.name"/>

        <v-card-text>
            <v-row
                align="center"
                class="mx-0"
            >
                <v-rating
                    :value="product.rating"
                    color="#FED332"
                    background-color="#F04923"
                    dense
                    half-increments
                    readonly
                    size="30"
                ></v-rating>

                <div class="grey--text ms-4">
                    {{ product.rating }} / 5
                </div>
            </v-row>

            <div class="my-4 text-subtitle-1" v-html="product.brand">
            </div>

            <div v-html="product.description"></div>
        </v-card-text>

        <v-card-actions>
            <router-link
                @click.native="$scrollToTop"
                class="detail"
                :to="{
                    name:'produit',
                    params:{
                        id:product.id,
                        url_title:product.url_title,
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
