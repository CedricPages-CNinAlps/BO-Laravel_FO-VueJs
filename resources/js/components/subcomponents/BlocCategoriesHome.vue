<template>
    <!--    Solution de secours -->
    <!--    -&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;-->
<!--    <v-card-->
<!--        class="my-8"-->
<!--        elevation="8"-->
<!--        width="180"-->
<!--        height="200"-->
<!--        itemscope itemtype="https://schema.org/Product"-->
<!--        @mouseover.prevent="overlay = !overlay"-->
<!--        @mouseout.prevent="overlay = false"-->
<!--    >-->
<!--        <v-img-->
<!--            :aspect-ratio="16/9"-->
<!--            :src="category.img"-->
<!--            :alt="category.alt"-->
<!--            height="200"-->
<!--        >-->
<!--            <v-card-text style="position: absolute; bottom: 0% ">-->
<!--                <p itemprop="category" class="white&#45;&#45;text text-center"-->
<!--                   style="background-color: #079e39; word-break: break-word">-->
<!--                    {{ category.category }}-->
<!--                </p>-->
<!--            </v-card-text>-->
<!--        </v-img>-->

<!--        <router-link-->
<!--            class="detail"-->
<!--            itemprop="potentialAction"-->
<!--            @click="$jump('productsList')"-->
<!--            :to="{name: 'catalogue', state: {categoryParamSelectValue: category.category}}"-->
<!--        >-->
<!--            <v-overlay-->
<!--                :absolute="absolute"-->
<!--                :value="overlay"-->
<!--                color="#036358"-->
<!--            >-->
<!--                <v-btn small itemprop="url" color="#079e39" style="pointer-events: none !important;">-->
<!--                    Voir plus-->
<!--                </v-btn>-->
<!--            </v-overlay>-->
<!--        </router-link>-->
<!--    </v-card>-->

    <!--    Solution de basse -->
    <!--    -&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;-->
        <v-hover v-slot="{ isHovering: hover, props: hoverProps }">
            <v-card v-bind="hoverProps"
                class="my-8"
                elevation="8"
                width="180"
                height="200"
                itemscope itemtype="https://schema.org/Product"
            >
                <!--            width="260"-->
                <!--            height="400"-->
                <v-img
                    :aspect-ratio="16/9"
                    :src="category.img"
                    :alt="category.alt"
                    height="200" cover>
                    <v-card-text style="position: absolute; bottom: 0% ">
                        <span itemprop="name" hidden>Catégorie {{ category.category }}</span>
                        <p itemprop="category" class="text-white text-center"
                           style="background-color: #079e39; word-break: break-word">
                            {{ category.category }}
                        </p>
                    </v-card-text>
                </v-img>
                <v-fade-transition>
<!--                    <router-link-->
<!--                        itemprop="potentialAction"-->
<!--                        class="detail"-->
<!--                        @click="$jump('productsList')"-->
<!--                        :to="{name: 'catalogue', state: {categoryParamSelectValue: category.category}}">-->
                    <a :href="category.linkshop" target="_blank">
                        <v-overlay
                            v-if="hover"
                            contained :model-value="true" persistent class="align-center justify-center"
                            scrim="#036358" opacity="0.46"
                        >
<!--                            <v-btn small itemprop="url" color="#079e39">Voir plus</v-btn>-->
                            <v-btn itemprop="url" color="#079e39">Voir plus</v-btn>
                        </v-overlay>
                    </a>
<!--                    </router-link>-->
                </v-fade-transition>
            </v-card>
        </v-hover>
</template>

<script>
export default {
    name: "BlocCategoriesHome",
    props: {
        category: Object,
    },
    data() {
        return {
            absolute: true,
            overlay: false,
        }
    },
}
</script>

<style scoped>
</style>
