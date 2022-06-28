<template>
    <div class="section-post">
        <div v-if="articlesList.length !== 0">
            <SectionSubTitle v-if="limit === true && numberOfArticles !== null"
                             Title="Dernières actualités"/>
            <SectionSubTitle v-else-if="pathname !== '/actualites'" Title="Notre actualité"/>
        </div>
        <v-container>
            <div v-if="limit === true && numberOfArticles !== null" class="section-articles">
                <BlocArticle
                    v-for="article in numberOfArticles"
                    :key="article.id"
                    :article="article"
                />
            </div>
            <div v-else>
                <div class="text-center" v-if="preprod === 'https://www.preprod.groupe-mo.fr'"
                     v-show="Math.ceil(this.articlesList.length / this.numberPost) !== 1">
                    <v-pagination
                        color="#079e39"
                        v-model="page"
                        :length="Math.ceil(this.articlesList.length / this.numberPost)"
                        :total-visible="7"
                        prev-icon="mdi-menu-left"
                        next-icon="mdi-menu-right"
                    />
                </div>
                <div class="section-articles">
                    <BlocArticle
                        v-for="article in articlesListPaginate"
                        :key="article.id"
                        :article="article"
                    />
                </div>
                <div class="text-center" v-if="preprod === 'https://www.preprod.groupe-mo.fr'"
                     v-show="Math.ceil(this.articlesList.length / this.numberPost) !== 1">
                    <v-pagination
                        color="#079e39"
                        v-model="page"
                        :length="Math.ceil(this.articlesList.length / this.numberPost)"
                        :total-visible="7"
                        prev-icon="mdi-menu-left"
                        next-icon="mdi-menu-right"
                    />
                </div>
            </div>
        </v-container>
    </div>
</template>

<script>
import store from "../../stores/app"
import SectionSubTitle from "./SectionSubTitle";
import BlocArticle from "../subcomponents/BlocArticle";

export default {
    name: "SectionArticles",
    components: {BlocArticle, SectionSubTitle},
    props: {
        limit: {
            type: Boolean,
            default: false
        }
    },
    data: () => ({
        limitPosts: null,
        pathname: window.location.pathname,
        preprod: process.env.MIX_APP_URL,
        page: 1,
        numberPost: 6,
    }),
    methods: {
        generateNumberPage() {
            this.numberOfPage = Math.ceil(this.articlesList.length / this.numberPost)
        },
    },
    computed: {
        articlesList() {
            return store.getters['content/articlesList']
        },
        articlesListPaginate() {
            let startValue = (this.numberPost * this.page) - this.numberPost
            let finalValue = (this.numberPost * this.page)
            return this.articlesList.sort(function (a, b) {
                return Date.parse(b.created_at) - Date.parse(a.created_at)
            }).slice(startValue, finalValue)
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
    justify-content: space-around;
}

</style>
