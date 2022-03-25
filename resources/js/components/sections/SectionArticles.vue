<template>
    <v-container class="section-articles">
        <BlocArticleSynthese
            v-for="article in articlesList"
            :key="article.id"
            :article="article"
        />
    </v-container>
</template>

<script>
import BlocArticleSynthese from '../subcomponents/BlocArticleSynthese'
import store from "../../stores/app"

export default {
    name: "SectionArticles",
        components: {BlocArticleSynthese},
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
    }
}
</script>

<style scoped>
.section-articles {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-between;
}
</style>
