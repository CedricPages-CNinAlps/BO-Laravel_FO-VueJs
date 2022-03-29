<template>
    <div>
        <LightJumbotron v-if="limit !== null" sub-title="Nos dernières actualité"/>
        <v-container>
            <div v-if="limit !== null" class="section-articles">
                <BlocArticleSynthese
                    v-for="article in articlesListLimited"
                    :key="article.id"
                    :article="article"
                />
            </div>
            <div v-else class="section-articles">
                <BlocArticleSynthese
                    v-for="article in articlesList"
                    :key="article.id"
                    :article="article"
                />
            </div>
        </v-container>
    </div>
</template>

<script>
import BlocArticleSynthese from '../subcomponents/BlocArticleSynthese'
import LightJumbotron from '../subcomponents/LightJumbotron'
import store from "../../stores/app"

export default {
    name: "SectionArticles",
    components: {BlocArticleSynthese,LightJumbotron},
    props: {
        limit: {
            type: Number,
            default: null
        }
    },
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
        articlesListLimited() {
            let now =Date.now()
            let limit = this.limit * 2628002880
            let dateArticle = []
            let dateLess3Months = []
            let selectArticle = []
            this.articlesList.filter(
                articles => {
                    dateArticle = Date.parse(articles.created_at)
                    dateLess3Months = now - limit
                    if (dateArticle >= dateLess3Months) {
                        return selectArticle.push(articles)
                    }
                }
            )
            return selectArticle
        }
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
