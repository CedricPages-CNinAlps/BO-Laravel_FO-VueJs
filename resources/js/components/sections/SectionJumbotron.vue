<template>
    <div class="jumbotron">
        <Jumbotron
            v-for="jumbotron in jumbotronsList.filter(jumbotron => jumbotron.header_onglets_id === idPage)"
            :key="jumbotron.id"
            :img="jumbotron.img"
            :alt="jumbotron.alt"
            :title="jumbotron.title"
            :content="jumbotron.content"/>
<!--        <video v-if="preprod === 'https://www.preprod.groupe-demo.example'" autoplay="true" loop="true" height="280px" width="1920px" muted="" style="z-index: -1;">-->
<!--            <source src="https://www.pfeifergroup.com/uploads/tx_bh/pfeifer_imst_drohnenflug_2022.mp4" type="video/mp4">-->
<!--            Your browser does not support the video tag.-->
<!--        </video>-->
<!--        <h1 style="z-index: 1"><div>Bâtisseurs, <br>bienvenue chez vous</div></h1>-->
    </div>
</template>

<script>
import store from "../../stores/app"
import Jumbotron from '../subcomponents/Jumbotron'

export default {
    name: "SectionJumbotron",
    components: {Jumbotron},
    // data: () => ({
    //     preprod: import.meta.env.MIX_APP_URL
    // }),
    props: {
        idPage: {
            type: Number,
            default: null
        }
    },
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
    }
}
</script>

<style scoped>

</style>
