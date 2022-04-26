<template>
        <v-carousel hide-delimiters show-arrows-on-hover cycle height="300">
            <template v-for="(item, index) in src">
                <v-carousel-item v-if="(index + 1) % columns === 1 || columns === 1" :key="index">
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
                                                height="250"
                                                width="250"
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
    name: "SliderProducts",
    props: {
        products: Array,
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        columns() {
            if (this.$vuetify.breakpoint.xl) {
                return 2;
            }
            if (this.$vuetify.breakpoint.lg) {
                return 2;
            }
            if (this.$vuetify.breakpoint.md) {
                return 2;
            }
            if (this.$vuetify.breakpoint.sm) {
                return 1;
            }
            return 1;
        },
        src() {
            return this.products.filter(el => {
                    return el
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
