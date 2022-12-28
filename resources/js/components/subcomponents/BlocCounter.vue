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
                <v-card-title align="center" style="padding: unset !important;">
<!--                    <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;" @scroll.passive="restartPrim">-->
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
                <v-card-title align="center" style="padding: unset !important;">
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
                <v-card-title align="center" style="padding: unset !important;">
                    <h3 class="text-uppercase" style="color: #079e39; font-weight: bold; width: max-content;">
                        {{ valueBis }} références
                    </h3>
                </v-card-title>
            </v-card>
        </v-container>
    </div>
</template>

<script>
import SectionSubTitle from "../sections/SectionSubTitle";
import store from "../../stores/app";

export default {
    name: "BlocCounter",
    components: {SectionSubTitle},
    data() {
        return {
            intervalPrim: {},
            intervalBis: {},
            intervalTer: {},
            valuePrim: 0,
            valueBis: 0,
            valueTer: 0,
        }
    },
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        }
    //     restartPrim(){
    //         return this.intervalPrim = setInterval(() => {
    //             if (this.valuePrim >= 30000) {
    //                 return (this.valuePrim = 30000)
    //             }
    //             this.valuePrim += 99
    //
    //         }, 5)
    //     }
    },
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
            if (this.valueTer === this.agencesList.length) {
                return (this.valueTer = this.agencesList.length)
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

.sub-card {
    max-width: 220px;
    height: auto;
}
</style>
