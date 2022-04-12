<template>
    <v-card
        class="mx-auto categories-bloc"
        elevation="8"
        width="260"
        height="400"
    >
        <router-link
            class="detail"
            @click.native="$scrollToTop"
            :to="{name: 'catalogue', params: {categoryParamSelectValue: category.category}}">
<!--            <v-img src="/images/import/other/20220411120742.jpg"-->
<!--                   width="260"-->
<!--                   height="400">-->
            <v-img :src="category.img"
                   :alt="category.alt"
                   width="260"
                   height="400">
                <v-card-text style="position: absolute; bottom: 0% ">
                    <h3 class="text-h5 white--text" style="background-color: black; text-transform: uppercase;" align="center">
                        {{ category.category }}
                    </h3>
                </v-card-text>
            </v-img>
        </router-link>
    </v-card>
</template>

<script>
export default {
    name: "BlocCategoriesHome",
    props: {
        category: Object,
    },
    data: () => ({}),
}
</script>

<style scoped>
.categories-bloc {
    margin-top: 30px;
    margin-bottom: 30px;
}

.detail {
    text-decoration: none;
}
</style>
