<template>
    <div>
        <SectionTitre2Separation v-if="limit !== null" subTitle="Les produits du moment"/>
        <v-container>
            <div v-if="limit !== null">
                <Slider class="slider" :products="sliderProductsLimit"/>
            </div>
            <div v-else>
                <Slider class="slider" :products="productsList"/>
            </div>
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
        limitSlider: 6,
    }),
    props: {
        limit: {
            type: Number,
            default: null
        }
    },
    computed: {
        productsList() {
            return store.getters['content/productsList']
        },
        sliderProductsLimit() {
            // return this.limitSlider ? this.productsList.slice(0, this.limitSlider) : this.productsList
            return this.limit ? this.productsList.filter(product => (product.priority <= this.limit)) : this.productsList
        },
    },
}
</script>

<style scoped>

</style>
