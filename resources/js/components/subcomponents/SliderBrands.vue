<template>
        <v-carousel hide-delimiters show-arrows-on-hover cycle height="150">
            <template v-for="(item, index) in src">
                <v-carousel-item v-if="(index + 2) % columns === 2 || columns === 2" :key="index">
                    <v-row class="flex-nowrap" style="height:100%">
                        <template v-for="(n,i) in columns">
                            <template v-if="(+index + i) < src.length">
                                <v-col :key="i" align="center" justify="center">
                                    <v-sheet v-if="(+index + i) < src.length"
                                             height="100%"
                                             class="blocMarqueHover">
                                        <router-link
                                            target="_blank"
                                            @click.native="$scrollToTop"
                                            class="detail btn-brand"
                                            :to="{name: 'marque',params: {id: src[+index + i].id,urlBrand: src[+index + i].urlBrand,}}">
                                            <v-img
                                                contain
                                                height="120"
                                                width="120"
                                                :src="src[+index + i].src"
                                                :alt="src[+index + i].alt"
                                            ></v-img>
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
                return 10;
            }
            if (this.$vuetify.breakpoint.lg) {
                return 8;
            }
            if (this.$vuetify.breakpoint.md) {
                return 6;
            }
            if (this.$vuetify.breakpoint.md) {
                return 3;
            }
            return 2;
        },
        src() {
            return this.brands.filter(el => {
                if (el.priority <= 100 && el.src !== '/images/import/other/20220105161852.png') {
                    return el
                }
            })
        },
    },
}
</script>

<style scoped>
.blocMarqueHover:hover {
    background-color: #00a12c2a;
    border-radius: 5%;
}
</style>
