<template>
    <div v-if="preprod === 'https://www.preprod.groupe-demo.example'" style="background-color: darkorange;">
        <SectionSubTitle Title="Bloc TEST --- Nos chiffres clés"></SectionSubTitle>
        <v-container class="my-5 section-compteurs">
            <BlocBisCounter v-for="(compteur,index) in compteurs" :key="index" :counter="compteur"></BlocBisCounter>
        </v-container>
    </div>
</template>

<script>
import BlocCounter from "../subcomponents/BlocCounter";
import SectionSubTitle from "./SectionSubTitle";
import BlocBisCounter from "../subcomponents/BlocBisCounter";

export default {
    name: "SectionCounter",
    components: {BlocBisCounter,SectionSubTitle},
    data() {
        return {
            preprod: import.meta.env.MIX_APP_URL,
            compteurs: [
                {
                    name: 'Magasins',
                    finalValue: 2,
                    increment: 1,
                    msTime: 800,
                    img: '/images/import/other/20220520100845.jpg',
                    alt: 'Retrouver nous dans nos 2 magasins'
                },
                {
                    name: 'Cafés',
                    finalValue: 30000,
                    increm: 99,
                    msTime: 5,
                    img: '/images/import/other/20220520100812.jpg',
                    alt: 'Nos clients partagent 30000 cafés avec nous'
                },
                {
                    name: 'Références',
                    finalValue: 15000,
                    increment: 49,
                    msTime: 5,
                    img: '/images/import/other/20220520100914.jpg',
                    alt: 'Retrouver nos 8000 références dans nos magasins'
                },
            ],
        }
    },

}
</script>

<style scoped>
.section-compteurs {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
}
</style>
