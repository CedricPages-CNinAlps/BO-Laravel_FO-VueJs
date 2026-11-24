<template>
    <v-hover v-slot="{ isHovering: hover, props: hoverProps }">
        <v-card v-bind="hoverProps"
            itemscope itemtype="https://schema.org/Organization"
            class="my-5 mx-auto card-global-home"
            elevation="8"
        >
            <v-img class="text-white align-end" max-height="200px"
                   :src="services.homeImg != null ? services.homeImg : services.img"
                   :alt="services.homeAlt != null ? services.homeAlt : services.alt"
                   itemprop="logo" cover>
                <v-card-text style="position: absolute; bottom: 0% ">
                    <p itemprop="category" class="text-white text-center"
                       style="background-color: #079e39; word-break: break-word">
                        {{ services.homeName != null ? services.homeName : services.name }}
                    </p>
                </v-card-text>
            </v-img>
            <v-fade-transition>
                <router-link
                    itemprop="potentialAction"
                    class="detail"
                    to="/le-groupe" @click="$jump(services.name)">
                    <v-overlay
                        v-if="hover"
                        contained :model-value="true" persistent class="align-center justify-center"
                        scrim="#036358" opacity="0.46"
                    >
<!--                        <v-btn small itemprop="url" color="#079e39">Voir plus</v-btn>-->
                        <v-btn itemprop="url" color="#079e39">Voir plus</v-btn>
                    </v-overlay>
                </router-link>
            </v-fade-transition>
        </v-card>
    </v-hover>
</template>

<script>
export default {
    name: 'BlocHomeActivity',
    props: {
        services: Object
    },
    data: () => ({
        overlay: false,
    }),
}
</script>

<style lang="scss" scoped>
.card-global-home {
    max-width: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}
</style>
