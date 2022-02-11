<template>
    <div class="brand-pages">
        <JumbotronBrand class="title-article" :brandName="brand.name"/>

        <v-container class="mx-auto my-12 brandID" max-width="1200" itemscope itemtype="https://schema.org/brand">
            <h3 class="my-4 text-center title-brand">
                <span itemprop="brand">Marque : {{ brand.name }}</span>
            </h3>

            <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques">
                <v-btn class="btn-brand" type="button" color="#079e39" text> Retour aux marques</v-btn>
            </router-link>

            <v-card-text>
                <v-card-title>Informations générales</v-card-title>

                <span itemprop="description" v-show="brand.description !== null">
                    <p class="my-4" v-html="brand.description"></p>
                </span>

                <v-card-title v-show="brand.category !== null">Catégorie de marque</v-card-title>
                <p v-html="brand.category" v-show="brand.category !== null"></p>

                <v-card-title v-show="brand.trade !== null">Métiers utilisant beaucoup cette marque</v-card-title>
                <p v-html="brand.trade" v-show="brand.trade !== null"></p>
            </v-card-text>

            <v-card-actions class="button-contact" style="max-width: 344px !important;">
                <router-link class="detail" :to="{
                    name: 'contact',
                    params: {
                        serv: 'Commercial',
                        obj: 'Demande de devis pour le Marque ' + brand.name + '.',
                        msg: 'Bonjour, \n\nje souhaiterais avoir un devis pour des produits de la Marque ' + brand.name + '. \n\nEn vous remerciant par avance de votre retour dans les meilleurs délais. \nCordialement'
                    },}" @click.native="$scrollToTop">
                    <v-btn class="btn-contact" color="#079e39"
                           elevation="2" large dark outlined rounded
                    >Demande de devis
                    </v-btn>
                </router-link>
            </v-card-actions>

            <router-link @click.native="$scrollToTop" class="detail" to="/nos-marques">
                <v-btn class="btn-brand" type="button" color="#079e39" text> Retour aux marques</v-btn>
            </router-link>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from './subcomponents/LightJumbotron'
import JumbotronBrand from './subcomponents/JumbotronBrand'

export default {
    name: 'Marque',
    components: {JumbotronBrand, LightJumbotron},
    props: {
        serv: String,
        obj: Array,
        msg: String,
    },
    created() {
        this.brand = this.$route.params.brand
        document.title = 'Groupe MO - Marque ' + this.brand.name
        document.querySelector('meta[name="title"]').setAttribute('content', 'Marque ' + this.brand.name)
        document.querySelector('meta[name="description"]').setAttribute('content', 'Marque ' + this.brand.name + ',description : ' + this.brand.description)
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Marque ' + this.brand.name + ',' + this.brand.name)
    },
    computed: {
        source() {
            return this.items = [
                {
                    src: this.brand.src || '/images/import/other/20220105155433.png',
                    alt: this.brand.alt || 'no more picture',
                },
                {
                    src: this.brand.src1 || '/images/import/other/20220105155433.png',
                    alt: this.brand.alt1 || 'no more picture',
                },
                {
                    src: this.brand.src2 || '/images/import/other/20220105155433.png',
                    alt: this.brand.alt2 || 'no more picture',
                },
                {
                    src: this.brand.src3 || '/images/import/other/20220105155433.png',
                    alt: this.brand.alt3 || 'no more picture',
                },
                {
                    src: this.brand.src4 || '/images/import/other/20220105155433.png',
                    alt: this.brand.alt4 || 'no more picture',
                },
            ]
        }
    }
}
</script>

<style lang="scss" scoped>
.brand-pages {
    .btn-brand {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .btn-brand:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .button-contact {
        /*display: flex;
        justify-content: center;*/
        padding-bottom: 20px;
    }

    /*.btn-contact:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }*/

    .detail {
        text-decoration: none;
    }

    .brand-image-slide {
        max-width: 500px !important;
    }

    @media (max-width: 768px) {
        .title-brand .title-brand {
            font-size: 2rem !important;
            line-height: 2.5rem !important;
        }
    }

    @media (max-width: 530px) {
        .brand-image-slide {
            max-width: 400px !important;
        }
    }
}
</style>
