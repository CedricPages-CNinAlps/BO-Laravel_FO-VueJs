<template>
    <div>
        <SectionSubTitle Title="Nos chiffres clés 2022"></SectionSubTitle>
        <v-container class="my-5 section-compteurs">

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20220520100845.jpg"
                               :alt="'Retrouver nous dans nos '+agencesList.length+' magasins'"
                               :title="'Retrouver nous dans nos '+agencesList.length+' magasins'"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <!--                    <h3 class="text-uppercase" style="color: #079e39; width: max-content;" @scroll.passive="restartPrim">-->
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                {{ value1 }} agences
                            </h3>
                        </v-card-title>
                    </v-card>

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20230324105405.png"
                               alt="Retrouver 25 collaborateurs à votre écoute"
                               title="Retrouver 25 équipiers à votre écoute"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                {{ value2 }} équipiers
                            </h3>
                        </v-card-title>
                    </v-card>

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20230324105129.png"
                               alt="Nos clients partagent 30000 cafés avec nous"
                               title="Nos clients partagent 30000 cafés avec nous"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                + {{ value3 }} cafés partagés
                            </h3>
                        </v-card-title>
                    </v-card>

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20230324105333.png"
                               alt="Retrouver nos 18000 références dans nos magasins"
                               title="Retrouver nos 18000 références dans nos magasins"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                + {{ value4 }} références
                            </h3>
                        </v-card-title>
                    </v-card>

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20230324105300.png"
                               alt="Plus de 126 corps de métiers répresentés dans nos magasins"
                               title="Plus de 126 corps de métiers répresentés dans nos magasins"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                + {{ value6 }} métiers accompagnés
                            </h3>
                        </v-card-title>
                    </v-card>

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20230324105618.png"
                               alt="Retrouver nos 330 marques de confiance dans nos magasins"
                               title="Retrouver nos 330 marques de confiance dans nos magasins"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                {{ value7 }} fabricants
                            </h3>
                        </v-card-title>
                    </v-card>

            <v-card
                class="mx-auto card-global"
                elevation="0"
            >
                <v-img contain :max-height="heightImage"
                       src="/images/import/other/20230324105044.png"
                       alt="Plus de 2500 clients ravis de nos produits, marques et services"
                       title="Plus de 2500 clients ravis de nos produits, marques et services"
                ></v-img>
                <v-card-title align="center" style="padding: unset !important;">
                    <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                        + {{ value5 }} clients ravis
                    </h3>
                </v-card-title>
            </v-card>

                    <v-card
                        class="mx-auto card-global"
                        elevation="0"
                    >
                        <v-img contain :max-height="heightImage"
                               src="/images/import/other/20230324105232.png"
                               alt="Plus de 2000 machines réparées par an dans nos magasins"
                               title="Plus de 2000 machines réparées par an dans nos magasins"
                        ></v-img>
                        <v-card-title align="center" style="padding: unset !important;">
                            <h3 class="text-uppercase" style="color: #079e39; width: max-content;">
                                + {{ value8 }} réparations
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
            heightImage: '120px',
            interval1: {},
            interval2: {},
            interval3: {},
            interval4: {},
            interval5: {},
            interval6: {},
            interval7: {},
            interval8: {},
            value1: 0,
            value2: 0,
            value3: 0,
            value4: 0,
            value5: 0,
            value6: 0,
            value7: 0,
            value8: 0,
        }
    },
    computed: {
        agencesList() {
            return store.getters['content/agencesList']
        }
        //     restartPrim(){
        //         return this.interval1 = setInterval(() => {
        //             if (this.value1 >= 30000) {
        //                 return (this.value1 = 30000)
        //             }
        //             this.value1 += 99
        //
        //         }, 5)
        //     }
    },
    mounted() {
        this.interval1 = setInterval(() => {
            if (this.value1 === this.agencesList.length) {
                return (this.value1 = this.agencesList.length)
            }
            this.value1 += 1
        }, 1000)


        this.interval2 = setInterval(() => {
            if (this.value2 >= 25) {
                return (this.value2 = 25)
            }
            this.value2 += 1

        }, 200)

        this.interval3 = setInterval(() => {
            if (this.value3 >= 30000) {
                return (this.value3 = 30000)
            }
            this.value3 += 99

        }, 14)

        this.interval4 = setInterval(() => {
            if (this.value4 >= 18000) {
                return (this.value4 = 18000)
            }
            this.value4 += 49
        }, 5)

        this.interval5 = setInterval(() => {
            if (this.value5 >= 2500) {
                return (this.value5 = 2500)
            }
            this.value5 += 25
        }, 50)

        this.interval6 = setInterval(() => {
            if (this.value6 >= 126) {
                return (this.value6 = 126)
            }
            this.value6 += 1
        }, 25)

        this.interval7 = setInterval(() => {
            if (this.value7 >= 330) {
                return (this.value7 = 330)
            }
            this.value7 += 1
        }, 15)

        this.interval8 = setInterval(() => {
            if (this.value8 >= 2000) {
                return (this.value8 = 2000)
            }
            this.value8 += 8
        }, 20)
    },
}
</script>

<style scoped>
.section-compteurs {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    width: 1120px;
    justify-content: space-between;
}


@media (max-width: 1264px) {
    .section-compteurs {
        justify-content: space-around;
        width: 900px;
    }
}

@media (max-width: 900px) {
    .section-compteurs {
        justify-content: space-around;
        width: 680px;
    }
}

@media (max-width: 680px) {
    .section-compteurs {
        justify-content: space-around;
        width: 300px;
    }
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
