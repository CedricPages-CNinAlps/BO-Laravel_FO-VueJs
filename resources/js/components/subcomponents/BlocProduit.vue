<template>
    <v-hover v-slot="{ hover }">
        <v-card class="product-bloc my-6" width="374" height="720" elevation="8" itemscope
                itemtype="https://schema.org/Product">
            <span itemprop="offers" itemtype="https://schema.org/Offer" itemscope></span>
            <v-img itemprop="image" class="px-3" center contain height="250" :src="product.src"
                   :alt="product.alt"></v-img>
            <span itemprop="brand" itemscope itemtype="https://schema.org/Brand">
                <div v-for="brand in brandsList"
                     :key="brand.id">
                <v-img itemprop="logo" class="my-6"
                       v-if="brand.name === product.brand && brand.src !== null"
                       center contain height="75" :src="brand.src" :alt="'Logo marque ' + brand.alt"
                       style="width: 150px">
                    <span itemprop="name" hidden>{{ product.brand }}</span>
                </v-img>
                            <h3 itemprop="name" v-else-if="brand.name === product.brand" v-safe-html="brand.name"></h3>
            </div>
            </span>
<!--            <v-card-title itemprop="name" class="title-product">-->
            <v-card-title class="title-product">
<!--                <h3 v-safe-html="product.name"></h3>-->
<!--                <h3 v-safe-html="product.name | truncate(50, ' ...')"></h3>-->
                <h3 itemprop="name">{{ product.name | truncate(50, ' ...') }}</h3>
            </v-card-title>
            <v-row v-show="product.rating !== null" align="center" class="mx-0 rating" style="max-width: 344px !important;">
                <v-rating align="center" class="rating" :value="product.rating" color="#FFD51A"
                          background-color="#FFD51A" dense
                          half-increments readonly size="20"></v-rating>
            </v-row>
            <!--            <v-card-text class="description scroller" id="style" v-safe-html="product.description">-->
            <v-card-text itemprop="description" class="description scroller" id="style">
                {{ description | truncate(320, '  ... En savoir plus') }}

                <!--                                <v-row align="center" class="mx-0 rating" style="max-width: 344px !important;">-->
                <!--                                    <v-rating align="center" class="rating" v-show="product.rating !== null"  :value="product.rating" color="#FED332" background-color="#F04923" dense-->
                <!--                                              half-increments readonly size="30"></v-rating>-->
                <!--                                    <div align="center" class="grey&#45;&#45;text ms-4 rating" v-show="product.rating !== null">{{ product.rating }} / 5</div>-->
                <!--                                </v-row>-->
                <!--                <v-card-subtitle class="description scroller text" id="style"-->
                <!--                     style="max-width: 344px"></v-card-subtitle>-->
            </v-card-text>
            <span itemprop="url" v-safe-html="base+'/nos-marques/'+product.urlProduct" hidden></span>
            <v-fade-transition>
                <!--                <router-link-->
                <!--                    itemprop="potentialAction"-->
                <!--                    @click.native="$scrollToTop"-->
                <router-link
                    itemprop="potentialAction"
                    class="detail"
                    :to="{name: 'produit',params: {id: product.id,urlProduct: product.urlProduct},}">
                    <v-overlay
                        v-if="hover"
                        absolute
                        color="#036358"
                    >
                        <v-btn itemprop="url" color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
            </v-fade-transition>
        </v-card>
    </v-hover>
</template>

<script>
import store from "../../stores/app";

export default {
    name: 'BlocProduit',
    props: {
        product: Object,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        descriptionConvert() {
            return this.product.description.toString()
        },
        description() {
            return this.convertToPlain(this.product.description)
        }
    },
    data: () => ({
        overlay: false,
        base: import.meta.env.MIX_APP_URL,
    }),
    methods: {
        convertToPlain(html) {
            const tempDivElement = document.createElement("div")
            tempDivElement.innerHTML = html
            return tempDivElement.textContent || tempDivElement.innerText || ""
        },
    },
    filters: {
        truncate: function (text, length, suffix) {
            if (text.length > length) {
                return text.substring(0, length) + suffix;
            } else {
                return text;
            }
        },
    }
}
</script>

<style lang="scss" scoped>
.product-bloc {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-items: center;
    padding-top: 20px;

    .title-product {
        height: 100px;
        justify-content: center;
        text-align: center;
    }

    .rating {
        justify-content: center;
    }

    .brand {
        justify-content: center;
        text-align: center;
    }

    .description {
        justify-content: center;
        text-align: justify;
        height: 150px;
        padding-right: 10px;
        margin-bottom: 20px;

        /* p{
            font-size: inherit !important;
        } */
    }

    @media only screen and (min-width: 800px) {
        .product-bloc {
            max-width: 350px !important;
        }
    }
}

</style>
