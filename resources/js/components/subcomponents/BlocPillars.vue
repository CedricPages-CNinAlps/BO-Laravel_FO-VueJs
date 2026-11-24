<template>
    <div class="my-5">
        <v-card
            class="mx-auto card-global"
            elevation="8"
        >
            <v-img class="text-white align-end" max-height="200px"
                   :src="pillar.img"
                   :alt="pillar.alt"
            ></v-img>
            <v-card-title align="center" style="padding: unset !important;">
<!--                <h3 class="text-uppercase">-->
                <h3>
                    {{ pillar.name }}
                </h3>
            </v-card-title>
            <v-card-actions>
                <v-btn
                    variant="text" rounded
                    v-if="reveal === false"
                    color="#079e39"
                    @click="reveal = true"
                    elevation="1"
                >
                    En savoir plus
                </v-btn>
                <v-btn
                    v-else
                    variant="text" rounded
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
                <v-card-text class="pb-0" v-safe-html="pillar.description"></v-card-text>
                <v-card-actions style="justify-content: center">
                    <v-btn
                        variant="text" rounded
                        color="#079e39"
                        @click="reveal = false"
                        elevation="1"
                    >
                        Fermer
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-expand-transition>
    </div>
</template>

<script>
export default {
    name: 'BlocPillars',
    props: {
        pillar: Object
    },
    data: () => ({
        reveal: false,
    }),
}
</script>

<style lang="scss" scoped>
.card-global {
    max-width: 300px;
    height: 340px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}

.sub-card {
    max-width: 300px;
    height: auto;
}
</style>
