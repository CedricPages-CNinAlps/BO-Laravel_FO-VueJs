<template>
    <div>
        <SectionSubTitle Title="Nos marques partenaires"/>
        <v-container class="section-slider-brands">
            <SliderBrands v-if="limit === true && sliderBrandsLimit !== null" :brands="sliderBrandsLimit"/>
            <SliderBrands v-else :brands="shuffleBrandsList"/>
        </v-container>
    </div>
</template>

<script>
import store from "../../stores/app";
import SliderBrands from "../subcomponents/SliderBrands";
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionSliderBrands",
    components: {SectionSubTitle, SliderBrands},
    data: () => ({
        limitBrands: null,
        pathname: window.location.pathname
    }),
    props: {
        limit: {
            type: Boolean,
            default: false
        }
    },
    computed: {
        brandsList() {
            return store.getters['content/brandsList']
        },
        limitsList() {
            return store.getters['general/limitsList']
        },
        limits() {
            this.limitsList.filter(
                elements => {
                    elements.name === "brands" && this.limit === true ? this.limitBrands = elements.limitvalue : null
                }
            )
            return this.limitBrands
        },
        // sliderBrandsLimit() {
        //     return this.limits !== null ? this.brandsList.filter(brands => (brands.priority <= this.limits)).sort((a, b) => {
        //         return a.priority - b.priority
        //     }) : null
        // },
        sliderBrandsLimit() {
            return this.limits !== null ? this.brandsList
                .filter(brands => {
                    if (brands.visibility === 'on' && brands.src !== null) {
                        return brands.priority <= this.limits
                    }
                }).sort((a, b) => {
                return a.priority - b.priority
            }) : null
        },
        shuffleBrandsList() {
            return this.brandsList
                .filter(brands => {
                if (brands.visibility === 'on' && brands.src !== null) {
                    return brands
                }
            }).sort((a, b) => {
                return Math.random() - 0.5
            })
        },
    },
}
</script>

<style scoped>
</style>
