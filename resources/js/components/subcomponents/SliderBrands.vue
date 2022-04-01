<template>
    <div>
        <v-sheet
            class="mx-auto"
            max-width="auto"
        >
            <v-slide-group
                active-class="v-slide-item--active"
                show-arrows
            >
                <v-slide-item
                    v-for="brand in brands"
                    :key="brand.id"
                    v-slot="{ active, toggle }"

                >
                    <router-link
                        target="_blank"
                        @click.native="$scrollToTop"
                        class="detail btn-brand"
                        :to="{
                name: 'marque',
                params: {
                    id: brand.id,
                    urlBrand: brand.urlBrand,
                },
            }">
                        <v-card
                            v-if="brand.priority <= 100 && brand.src !== '/images/import/other/20220105161852.png'"
                            elevation="0"
                            class="ma-4 blocMarqueHover"
                            height="150"
                            width="150"
                            @click="toggle"
                            style="display: flex"
                        >
                            <v-img
                                contain
                                :src="brand.src"
                                :alt="brand.alt"
                            ></v-img>
                        </v-card>
                    </router-link>
                </v-slide-item>
            </v-slide-group>
        </v-sheet>
        <v-carousel hide-delimiters show-arrows-on-hover cycle height="150">
            <!--                <template v-for="(item, index) in slider">-->
            <template v-for="(item, index) in src">
                <v-carousel-item v-if="(index + 1) % columns === 1 || columns === 1"
                                 :key="index"
                >
                    <v-row class="flex-nowrap" style="height:100%">
                        <template v-for="(n,i) in columns">
                            <!--                                <template v-if="(+index + i) < slider.length">-->
                            <template v-if="(+index + i) < src.length">

                                <v-col :key="i" align="center" justify="center">
                                    <!--                                        <v-sheet v-if="(+index + i) < slider.length"-->
                                    <!--                                                 :color="slider[+index + i]"-->
                                    <!--                                                 height="100%"-->
                                    <!--                                        >-->
                                    <v-sheet v-if="(+index + i) < src.length"
                                             height="100%"
                                    >
                                        <v-img
                                        v-if="(+index + i) < src.length"
                                        contain
                                        height="120"
                                        width="120"
                                        :src="src[+index + i]"
                                    ></v-img>
                                        <v-row class="fill-height"
                                               align="center"
                                               justify="center"
                                        >
                                            <!--                                                <div class="display-3">{{+index + i + 1}}</div>-->
                                        </v-row>
                                    </v-sheet>
                                </v-col>
                            </template>
                        </template>
                    </v-row>
                </v-carousel-item>
            </template>
        </v-carousel>
    </div>
</template>

<script>
export default {
    name: "SliderBrands",
    props: {
        brands: Array,
    },
    data() {
        return {
            slider: [
                "red",
                "green",
                "orange",
                "blue",
                "pink",
                "purple",
                "indigo",
                "cyan",
                "deep-purple",
                "light-green",
                "deep-orange",
                "blue-grey",
                "red",
                "green",
                "orange",
                "blue",
                "pink",
                "purple",
                "indigo",
                "cyan",
                "deep-purple",
                "light-green",
                "deep-orange",
                "blue-grey",
                "red",
                "green",
                "orange",
                "blue",
                "pink",
                "purple",
                "indigo",
                "cyan",
                "deep-purple",
                "light-green",
                "deep-orange",
                "blue-grey"
            ]
        }
    },
    computed: {
        columns() {
            if (this.$vuetify.breakpoint.xl) {
                return 12;
            }
            if (this.$vuetify.breakpoint.lg) {
                return 9;
            }
            if (this.$vuetify.breakpoint.md) {
                return 6;
            }
            if (this.$vuetify.breakpoint.md) {
                return 3;
            }
            return 1;
        },
        src() {
            return this.brands.filter( el => {
                if (el.priority <= 100 && el.src !== '/images/import/other/20220105161852.png') {
                    return el.src
                }
            })
        },
    },
}
</script>

<style scoped>
.blocMarqueHover:hover {
    background-color: lightgrey;
}
</style>
