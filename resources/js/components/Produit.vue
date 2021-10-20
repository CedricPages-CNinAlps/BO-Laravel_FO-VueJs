<template>
    <div class="product-pages">
        <v-container
            class="mx-auto my-12 productID"
            max-width="1200"
        >
            <h1 class="text-h1 text-center">{{ product.name }}</h1>

            <h3 class="my-4 text-h3 text-center"> Marque : {{ product.brand }}</h3>

            <v-rating
                align="center"
                :value="product.rating"
                color="#FED332"
                background-color="#F04923"
                dense
                half-increments
                readonly
                size="30"
            ></v-rating>

            <router-link
                @click.native="$scrollToTop"
                class="detail"
                to="/catalogue">
                <v-btn class="btn-product"
                       type="button"
                       color="#11a84b"
                       text
                >
                    Retour au catalogue
                </v-btn>
            </router-link>

            <v-row>
                <v-col
                    class="my-4"
                >
                    <v-img
                        contain
                        height="450"
                        max-width="600"
                        :src="product.src"
                        :alt="product.alt"
                    ></v-img>
                    <v-row
                        align="center"
                        class="mx-0"
                    >
                        <v-img
                            contain
                            height="125"
                            max-width="125"
                            :src="product.src1"
                            :alt="product.alt1"
                        ></v-img>
                        <v-img
                            contain
                            height="125"
                            max-width="125"
                            :src="product.src2"
                            :alt="product.alt2"
                        ></v-img>
                        <v-img
                            contain
                            height="125"
                            max-width="125"
                            :src="product.src3"
                            :alt="product.alt3"
                        ></v-img>
                        <v-img
                            contain
                            height="125"
                            max-width="125"
                            :src="product.src4"
                            :alt="product.alt4"
                        ></v-img>
                    </v-row>
                </v-col>

                <v-col>

                    <v-card-text>

                        <v-card-title>Informations générales</v-card-title>

                        <v-row
                            align="center"
                            class="my-4"
                        >
                            <p class="grey--text mx-4">
                                Note de notre clientèle : {{ product.rating }} / 5
                            </p>
                        </v-row>

                        <v-chip
                            class="white--text">
                            <a :href="product.pdf" target="_blank">Fiche fournisseur</a>
                        </v-chip>

                        <p class="my-4" v-html="product.description"></p>

                        <v-card-title>
                            Certifications, normes et agréments
                        </v-card-title>
                        <p v-html="product.certification"></p>

                        <h4 class="text-h4 my-3">A part de {{ product.price }} €ht</h4>

                    </v-card-text>

                    <v-divider class="mx-4"></v-divider>

                    <v-card-text>
                        <v-card-title>Informations complémentaires</v-card-title>
                        <p class="my-4" v-html="product.detail"></p>
                    </v-card-text>
                </v-col>
            </v-row>

            <router-link
                @click.native="$scrollToTop"
                class="detail"
                to="/catalogue">
                <v-btn class="btn-product"
                       type="button"
                       color="#11a84b"
                       text
                >
                    Retour au catalogue
                </v-btn>
            </router-link>

        </v-container>
    </div>
</template>

<script>
import LightJumbotron from "./subcomponents/LightJumbotron";

export default {
    name: "Produit",
    components: {LightJumbotron},
    created () {
        this.product = this.$route.params.product ;

    },
    mounted() {
        this.$matomo && this.$matomo.trackPageView(this.product.name);
        // let matomoScript = document.createElement('script')
        // matomoScript.setAttribute('src', 'vue-matomo/dist/vue-matomo.js')
        // document.head.appendChild(matomoScript)
    },
}
</script>

<style lang="scss" scoped>

.product-pages {

    .btn-product {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .btn-product:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11A84B;
        background-color: #00A12C2A;
    }

    .detail {
        text-decoration: none;
    }

}
</style>
