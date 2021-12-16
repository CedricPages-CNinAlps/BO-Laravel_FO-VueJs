<template>
    <div class="product-pages">
        <v-container class="mx-auto my-12 productID" max-width="1200" itemscope itemtype="https://schema.org/Product">
            <h1 class="text-h1 text-center">
                <span itemprop="name">{{ product.name }}</span>
            </h1>

            <h3 class="my-4 text-h3 text-center">
            <span itemprop="brand">Marque : {{ product.brand }}</span>
            </h3>

            <v-rating itemprop="review" align="center" :value="product.rating" color="#FED332" background-color="#F04923" dense
                      half-increments readonly size="30"></v-rating>

            <router-link @click.native="$scrollToTop" class="detail" to="/catalogue">
                <v-btn class="btn-product" type="button" color="#11a84b" text> Retour au catalogue</v-btn>
            </router-link>

            <v-row>
                <v-col class="my-4">
                    <v-img itemprop="image" contain height="450" max-width="600" :src="product.src" :alt="product.alt"></v-img>
                    <v-row align="center" class="mx-0">
                        <v-img itemprop="image" contain height="125" max-width="125" :src="product.src1" :alt="product.alt1"></v-img>
                        <v-img itemprop="image" contain height="125" max-width="125" :src="product.src2" :alt="product.alt2"></v-img>
                        <v-img itemprop="image" contain height="125" max-width="125" :src="product.src3" :alt="product.alt3"></v-img>
                        <v-img itemprop="image" contain height="125" max-width="125" :src="product.src4" :alt="product.alt4"></v-img>
                    </v-row>
                </v-col>

                <v-col>
                    <v-card-text>
                        <v-card-title>Informations générales</v-card-title>

                        <v-row align="center" class="my-4">
                            <p class="grey--text mx-4">
                                <span itemprop="review">Note de notre clientèle : {{ product.rating }} / 5</span>
                            </p>
                        </v-row>

                        <v-chip class="white--text">
                            <span itemprop="potentialAction"><a :href="product.pdf" target="_blank">Fiche fournisseur</a></span>
                        </v-chip>

                        <span itemprop="description"><p class="my-4" v-html="product.description"></p></span>

                        <v-card-title> Certifications, normes et agréments</v-card-title>
                        <p v-html="product.certification"></p>

                        <h4 class="text-h4 my-3"><span itemprop="award">A part de {{ product.price }} €ht</span></h4>
                    </v-card-text>

                    <v-divider class="mx-4"></v-divider>

                    <v-card-text>
                        <v-card-title>Informations complémentaires</v-card-title>
                        <span itemprop="disambiguatingDescription"><p class="my-4" v-html="product.detail"></p></span>
                    </v-card-text>
                </v-col>
            </v-row>

            <router-link @click.native="$scrollToTop" class="detail" to="/catalogue">
                <v-btn class="btn-product" type="button" color="#11a84b" text> Retour au catalogue</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'

export default {
    name: 'Produit',
    components: {LightJumbotron},
    created() {
        this.product = this.$route.params.product
            document.title = 'Groupe MO - ' + this.product.name + 'de la marque ' + this.product.brand
            document.querySelector('meta[name="title"]').setAttribute('content', 'Produit ' + this.product.name + ' de la marque ' + this.product.brand )
            document.querySelector('meta[name="description"]').setAttribute('content', 'Produit ' + this.product.name + ' de la marque ' + this.product.brand + ' ,Prix de ' + this.product.price + '€ ,description : ' + this.product.description)
            document.querySelector('meta[name="keywords"]').setAttribute('content', 'Produit ' + this.product.name + ' ,Marque '+ this.product.brand + ' ,Prix ' + this.product.price + '€ ,Evaluation client ' + this.product.rating + '/5')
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
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .detail {
        text-decoration: none;
    }
}
</style>
