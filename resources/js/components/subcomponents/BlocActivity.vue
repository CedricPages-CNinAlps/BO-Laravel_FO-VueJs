<template>
    <!--    <div class="my-5" style="width: inherit;" itemscope itemtype="https://schema.org/Organization">-->
    <div class="my-5" itemscope itemtype="https://schema.org/Organization">
        <!--        <v-card class="mx-auto" elevation="8">-->
        <!--            <v-card-title><h3>{{ titleActivity }}</h3></v-card-title>-->
        <!--            <v-card-text class="body-1 grey&#45;&#45;text text&#45;&#45;darken-1" v-html="contentActivity"></v-card-text>-->
        <!--        </v-card>-->

                        <v-card
                            class="mx-auto card-global"
                            elevation="8"
                            :id="activity.name"
                        >
                            <v-img class="white--text align-end" max-height="200px"
                                   :src="activity.img"
                                   :alt="activity.alt"
                                   itemprop="logo"></v-img>
                            <v-card-title align="center" style="padding: unset !important;">
                                <h3>
                                    {{ activity.name }}
                                </h3>
                            </v-card-title>
                            <v-card-actions>
                                <v-btn
                                    text rounded
                                    v-if="reveal === false"
                                    color="#079e39"
                                    @click="reveal = true"
                                    elevation="1"
                                >
                                    En savoir plus
                                </v-btn>
                                <v-btn
                                    v-else
                                    text rounded
                                    color="#079e39"
                                    @click="reveal = false"
                                    elevation="1"
                                >
                                    Fermer
                                </v-btn>
                            </v-card-actions>
                        </v-card>

                        <v-expand-transition>
                            <v-card
                                elevation="8"
                                v-if="reveal"
                                class="transition-fast-in-fast-out v-card--reveal sub-card"
                            >
                                <v-card-text class="pb-0" v-html="activity.description"></v-card-text>
                                <v-card-actions style="justify-content: center">
                                    <v-btn
                                        text rounded
                                        color="#079e39"
                                        @click="reveal = false"
                                        elevation="1"
                                    >
                                        Fermer
                                    </v-btn>
                                </v-card-actions>
                            </v-card>
                        </v-expand-transition>

<!--            <v-expand-transition>-->
<!--                <v-card-->
<!--                    v-if="reveal"-->
<!--                    class="transition-fast-in-fast-out v-card&#45;&#45;reveal"-->
<!--                    style="height: auto"-->
<!--                >-->
<!--                    <v-card-text class="pb-0" v-html="contentActivity"></v-card-text>-->
<!--                    <v-card-actions class="pt-0">-->
<!--                        <v-btn-->
<!--                            text rounded-->
<!--                            color="#079e39"-->
<!--                            @click="reveal = false"-->
<!--                            elevation="1"-->
<!--                        >-->
<!--                            Fermer-->
<!--                        </v-btn>-->
<!--                    </v-card-actions>-->
<!--                </v-card>-->
<!--            </v-expand-transition>-->
<!--        </v-card>-->


<!--        <v-row class="activity-row">-->
<!--            <v-col no-gutters>-->
<!--                <v-card-->
<!--                    class="mx-auto card-global"-->
<!--                >-->
<!--                    <v-img class="white&#45;&#45;text align-end" max-height="200px"-->
<!--                           src="/images/import/other/20220517084213.jpg"-->
<!--                           alt="test"-->
<!--                           itemprop="logo"></v-img>-->
<!--                    <v-card-title align="center" style="padding: unset !important;">-->
<!--                        <h3>-->
<!--                            {{ titleActivity }}-->
<!--                        </h3>-->
<!--                    </v-card-title>-->
<!--                    <v-card-actions>-->
<!--                        <v-btn-->
<!--                            text rounded-->
<!--                            v-if="reveal === false"-->
<!--                            color="#079e39"-->
<!--                            @click="reveal = true"-->
<!--                            elevation="1"-->
<!--                        >-->
<!--                            En savoir plus-->
<!--                        </v-btn>-->
<!--                    </v-card-actions>-->
<!--                </v-card>-->
<!--            </v-col>-->
<!--            <v-col no-gutters>-->
<!--                <v-expand-transition>-->
<!--                    <v-card-->
<!--                        v-if="reveal"-->
<!--                        class="transition-fast-in-fast-out v-card&#45;&#45;reveal"-->
<!--                        style="height: 100%; width: auto"-->
<!--                    >-->
<!--                        <v-card-text class="pb-0" v-html="contentActivity"></v-card-text>-->
<!--                        <v-card-actions style="justify-content: center">-->
<!--                            <v-btn-->
<!--                                text rounded-->
<!--                                color="#079e39"-->
<!--                                @click="reveal = false"-->
<!--                                elevation="1"-->
<!--                            >-->
<!--                                Fermer-->
<!--                            </v-btn>-->
<!--                        </v-card-actions>-->
<!--                    </v-card>-->
<!--                </v-expand-transition>-->
<!--            </v-col>-->
<!--        </v-row>-->
    </div>
</template>

<script>
export default {
    name: 'BlocActivity',
    props: {
        // titleActivity: String,
        // contentActivity: String,
        activity: Object
    },
    data: () => ({
        reveal: false,
    }),
}
</script>

<style lang="scss" scoped>
//.activity-row {
//    flex-wrap: nowrap !important;
//}

.card-global{
    max-width: 300px;
    height: 340px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}

.sub-card{
    max-width: 300px;
    height: auto;
}
//
//@media (max-width: 822px) {
//    .activity-row {
//        flex-direction: column !important;
//    }
//}
</style>
