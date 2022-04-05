<template>
    <div>
        <SliderBrands v-if="limit === true && sliderBrandsLimit !== null" :brands="sliderBrandsLimit"/>
        <SliderBrands v-else :brands="shuffleBrandsList"/>
    </div>
</template>

<script>
import store from "../../stores/app";
import SliderBrands from "../subcomponents/SliderBrands";

export default {
    name: "SectionSliderBrands",
    components: {SliderBrands},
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
        sliderBrandsLimit() {
            return this.limits !== null ? this.brandsList.filter(brands => (brands.priority <= this.limits)).sort((a, b) => {
                return a.priority - b.priority
            }) : null
        },
        shuffleBrandsList(){
            return this.brandsList.sort((a, b) => {
                return Math.random() - 0.5
            })
        },
    },
}
</script>

<style scoped>

</style>
