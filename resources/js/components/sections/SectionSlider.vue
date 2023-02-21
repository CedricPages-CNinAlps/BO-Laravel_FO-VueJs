<template>
    <div class="section-slider"
         v-if="limit === true  && sliderProductsLimit !== null" >
        <SectionSubTitle Title="Les offres du moment"/>
        <v-container>
<!--            <div v-if="limit === true">-->
                <Slider class="slider" :products="sliderProductsLimit"/>
<!--            </div>-->
<!--            <div v-else>-->
<!--                <Slider class="slider" :products="productsList"/>-->
<!--            </div>-->
<!--&lt;!&ndash;            <SliderProducts class="slider" :products="sliderProductsLimit"/>&ndash;&gt;-->
        </v-container>
    </div>
</template>

<script>
import Slider from '../subcomponents/Slider'
import LightJumbotron from '../subcomponents/LightJumbotron'
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";

export default {
    name: "SectionSlider",
    components: {SectionSubTitle, Slider,LightJumbotron,},
    data: () => ({
        limitSlider: null,
        pathname: window.location.pathname
    }),
    props: {
        limit: {
            type: Boolean,
            default: false
        }
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        limitsList() {
            return store.getters['general/limitsList']
        },
        limits() {
            this.limitsList.filter(
                elements => {
                    elements.name === "products" && this.limit === true ? this.limitSlider = elements.limitvalue : null
                }
            )
            return this.limitSlider
        },
        sliderProductsLimit() {
            return this.limits !== null ? this.productsList
                .filter(product => {
                    if (product.visibility === 'on') {
                        return product.priority <= this.limits
                    }
                }) : null
        },
    },
}
</script>

<style scoped>

</style>
