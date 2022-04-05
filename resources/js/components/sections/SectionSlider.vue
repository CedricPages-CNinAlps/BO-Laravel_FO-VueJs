<template>
    <div v-if="limit === true  && sliderProductsLimit !== null" >
        <SectionTitre2Separation subTitle="Les produits du moment"/>
<!--        <SectionTitre2Separation v-else subTitle="Nos meilleurs produits" />-->
        <v-container>
<!--            <div v-if="limit === true">-->
                <Slider class="slider" :products="sliderProductsLimit"/>
<!--            </div>-->
<!--            <div v-else>-->
<!--                <Slider class="slider" :products="productsList"/>-->
<!--            </div>-->
        </v-container>
    </div>
</template>

<script>
import Slider from '../subcomponents/Slider'
import LightJumbotron from '../subcomponents/LightJumbotron'
import SectionTitre2Separation from "../sections/SectionTitre2Separation";
import store from "../../stores/app"

export default {
    name: "SectionSlider",
    components: {Slider,LightJumbotron,SectionTitre2Separation,},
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
            return this.limits !== null ? this.productsList.filter(product => (product.priority <= this.limits)) : null
        },
    },
}
</script>

<style scoped>

</style>
