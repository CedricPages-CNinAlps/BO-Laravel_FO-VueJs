<template>
    <div>
        <SectionSubTitle Title="Nos chiffres clés"></SectionSubTitle>
        <v-container class="my-5 section-compteurs">
            <v-card
                class="mx-auto card-global"
                elevation="0"
            >
                <v-img contain max-height="150px"
                       src="/images/import/other/20220520100845.jpg"
                       alt="Retrouver nous dans nos 3 magasins"
                ></v-img>
                <v-card-title style="padding: unset !important; align-items: center">
                    <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;">
                        {{ valueTer }} agences
                    </h3>
                </v-card-title>
            </v-card>

            <v-card
                class="mx-auto card-global"
                elevation="0"
            >
                <v-img contain max-height="150px"
                       src="/images/import/other/20220520100812.jpg"
                       alt="Nos clients partagent 30000 cafés avec nous"
                ></v-img>
                <v-card-title style="padding: unset !important; align-items: center">
                    <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;">
                        {{ valuePrim }} cafés partagés
                    </h3>
                </v-card-title>
            </v-card>

            <v-card
                class="mx-auto card-global"
                elevation="0"
            >
                <v-img contain max-height="150px"
                       src="/images/import/other/20220520100914.jpg"
                       alt="Retrouver nos 8000 références dans nos magasins"
                ></v-img>
                <v-card-title style="padding: unset !important; align-items: center">
                    <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;">
                        {{ valueBis }} références
                    </h3>
                </v-card-title>
            </v-card>

<!--                    <v-card-->
<!--                        class="mx-auto card-global"-->
<!--                        elevation="0"-->
<!--                        v-for="(compteur,index) in compteurs" :key="index"-->
<!--                    >-->
<!--                        <v-img contain max-height="150px"-->
<!--                               :src="compteur.img"-->
<!--                               :alt="compteur.alt"-->
<!--                        ></v-img>-->
<!--                        <v-card-title style="padding: unset !important;  align-items: center">-->
<!--                            <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;"-->
<!--                                v-html="compte(compteur.finalValue, compteur.increment, compteur.msTime, compteur.interval) + ' ' + compteur.name">-->
<!--&lt;!&ndash;                                {{ value + ' ' + compteur.name }}&ndash;&gt;-->
<!--&lt;!&ndash;                                {{ ' ' + compteur.name }}&ndash;&gt;-->
<!--                            </h3>-->
<!--                        </v-card-title>-->
<!--                    </v-card>-->
        </v-container>
    </div>
</template>

<script>
import SectionSubTitle from "../sections/SectionSubTitle";

export default {
    name: "BlocCounter",
    components: {SectionSubTitle},
    data() {
        return {
            // compteurs: [
            //     {
            //         name: 'Magasins',
            //         finalValue: 3,
            //         increment: 1,
            //         msTime: 800,
            //         img: '/images/import/other/20220520100845.jpg',
            //         alt: 'Retrouver nous dans nos 3 magasins',
            //         interval: {},
            //     },
                // {
                //     name: 'Cafés',
                //     finalValue: 30000,
                //     increment: 99,
                //     msTime: 5,
                //     img: '/images/import/other/20220520100812.jpg',
                //     alt: 'Nos clients partagent 30000 cafés avec nous',
                //     interval: {},
                // },
                // {
                //     name: 'Références',
                //     finalValue: 15000,
                //     increment: 49,
                //     msTime: 5,
                //     img: '/images/import/other/20220520100914.jpg',
                //     alt: 'Retrouver nos 8000 références dans nos magasins',
                //     interval: {},
                // },
            // ],
            // startValue: 0,
            // interval: {},
            intervalPrim: {},
            intervalBis: {},
            intervalTer: {},
            valuePrim: 0,
            valueBis: 0,
            valueTer: 0,
        }
    },
    // methods: {
    //     compte(finalValue, increment, msTime, interval) {
    //         interval = setInterval(() => {
    //             if (this.startValue >= this.finalValue) {
    //                 return (this.startValue = this.finalValue)
    //             }
    //             this.startValue += this.increment
    //         }, this.msTime)
    //         return interval
    //     }
    // },
    mounted() {
        this.intervalPrim = setInterval(() => {
            if (this.valuePrim >= 30000) {
                return (this.valuePrim = 30000)
            }
            this.valuePrim += 99

        }, 5)

        this.intervalBis = setInterval(() => {
            if (this.valueBis >= 15000) {
                return (this.valueBis = 15000)
            }
            this.valueBis += 49
        }, 5)

        this.intervalTer = setInterval(() => {
            if (this.valueTer === 3) {
                return (this.valueTer = 3)
            }
            this.valueTer += 1
        }, 800)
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

.card-global {
    max-width: 220px;
    height: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}
</style>
