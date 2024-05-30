<template>
    <v-carousel hide-delimiters show-arrows-on-hover cycle height="150" interval="2000" itemscope :show-arrows="false"
                itemtype="https://schema.org/Brand">
        <template v-for="(item, index) in brands">
            <v-carousel-item v-if="(index + 2) % columns === 2 || columns === 2" :key="index">
                <v-row class="flex-nowrap" style="height:100%">
                    <template v-for="(n,i) in columns" v-if="brands[index].src !== null">
                        <template v-if="(+index + i) < brands.length && brands[+index + i].src">
                            <v-col :key="i" align="center" justify="center">
                                <v-sheet v-if="(+index + i) < brands.length && brands[+index + i].src"
                                         height="100%"
                                         class="blocMarqueHover">
<!--                                    <router-link-->
<!--                                        itemprop="potentialAction"-->
<!--                                        @click.native="$scrollToTop"-->
                                    <router-link
                                        itemprop="potentialAction"
                                        class="detail"
                                        :to="{name: 'marque',params: {id: brands[+index + i].id,urlBrand: brands[+index + i].urlBrand,}}">
                                        <span itemprop="url">
                                            <v-img
                                                itemprop="logo"
                                                contain
                                                align="center"
                                                justify="center"
                                                height="120"
                                                width="120"
                                                :src="brands[+index + i].src"
                                                :alt="brands[+index + i].alt"
                                            >
                                                                            <v-btn class="bouton"
                                                                                small color="#079e39" style="color: white">Voir plus</v-btn>
                                            </v-img></span>
                                        <v-row class="fill-height"
                                               align="center"
                                               justify="center">
                                        </v-row>
                                    </router-link>
                                </v-sheet>
                            </v-col>
                        </template>
                    </template>
                </v-row>
            </v-carousel-item>
        </template>
    </v-carousel>
</template>

<script>
export default {
    name: "SliderBrands",
    props: {
        brands: Array,
    },
    computed: {
        columns() {
            if (this.$vuetify.breakpoint.xl) {
                return 8;
            }
            if (this.$vuetify.breakpoint.lg) {
                return 6;
            }
            if (this.$vuetify.breakpoint.md) {
                return 4;
            }
            if (this.$vuetify.breakpoint.sm) {
                return 3;
            }
            return 2;
        },
    },
}
</script>

<style lang="scss" scoped>
.blocMarqueHover {
    background-color: unset !important;

    .bouton {
        visibility : hidden;
    }
}

.blocMarqueHover:hover {
    background-color: #00a12c2a !important;
    border-radius: 5%;
    max-height: 140px;
    max-width: 160px;

    .bouton {
        visibility : visible;
    }
}
</style>
