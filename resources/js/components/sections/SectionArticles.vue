<template>
    <div>
        <SectionSubTitle v-if="limit === true && numberOfArticles !== null" Title="Dernières actualités"/>
        <SectionSubTitle v-if="limit !== true && pathname !== '/actualites'" Title="Notre actualité"/>
        <v-container>
            <div v-if="limit === true" class="section-articles">
                <BlocArticle
                    v-for="article in numberOfArticles"
                    :key="article.id"
                    :article="article"
                />
<!--                <BlocArticleSynthese-->
<!--                    v-for="article in numberOfArticles"-->
<!--                    :key="article.name"-->
<!--                    :article="article"-->
<!--                />-->
                <!--                <BlocArticleSynthese-->
                <!--                    v-for="article in articlesListLimitedInTime"-->
                <!--                    :key="article.id"-->
                <!--                    :article="article"-->
                <!--                />-->
            </div>
            <div v-else class="section-articles">
                <BlocArticle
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
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocArticle from "../subcomponents/BlocArticle";

export default {
    name: "SectionArticles",
    components: {BlocArticle, SectionSubTitle, BlocArticleSynthese},
    props: {
        limit: {
            type: Boolean,
            default: false
        }
    },
    data: () => ({
        limitPosts: null,
        pathname: window.location.pathname
    }),
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
        limitsList() {
            return store.getters['general/limitsList']
        },
        limits() {
            this.limitsList.filter(
                elements => {
                    elements.name === "posts" && this.limit === true ? this.limitPosts = elements.limitvalue : null
                }
            )
            return this.limitPosts
        },
        numberOfArticles() {
            let valueOfLimit = this.limits
            let selectArticle = this.articlesList.sort(function (a, b) {
                return Date.parse(b.created_at) - Date.parse(a.created_at)
            })
            return valueOfLimit !== null ? selectArticle.slice(0, valueOfLimit) : null
        },
        // articlesListLimitedInTime() {
        //     let now = Date.now()
        //     let limit = this.limits * 2628002880
        //     let dateArticle = []
        //     let dateLessMonths = []
        //     let selectArticle = []
        //     this.articlesList.filter(
        //         articles => {
        //             dateArticle = Date.parse(articles.created_at)
        //             dateLessMonths = now - limit
        //             dateArticle >= dateLessMonths ? selectArticle.push(articles) : null
        //         }
        //     )
        //     return selectArticle
        // },
    },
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
