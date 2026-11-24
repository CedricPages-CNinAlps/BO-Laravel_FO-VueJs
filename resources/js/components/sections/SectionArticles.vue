<template>
    <div class="section-post">
        <div v-if="activateArticlesList.length !== 0">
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
                <div class="text-center" v-show="numberOfPage !== 1">
                    <v-pagination
                        color="#079e39"
                        v-model="page"
                        :length="numberOfPage"
                        :total-visible="7"
                        prev-icon="mdi-menu-left"
                        next-icon="mdi-menu-right"
                    />
                </div>
                <div class="section-articles">
                    <BlocArticle
                        v-for="article in numberOfArticles"
                        :key="article.id"
                        :article="article"
                    />
                </div>
                <div class="text-center" v-show="numberOfPage !== 1">
                    <v-pagination
                        color="#079e39"
                        v-model="page"
                        :length="numberOfPage"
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
        preprod: import.meta.env.MIX_APP_URL,
        page: 1,
        numberPost: 6,
        numberOfPage: 1,
    }),
    watch: {
        page: function (newVal, oldVal) {
            if (newVal !== oldVal) {
                this.generateNumberPage()
            }
        },
    },
    methods: {
        generateNumberPage() {
            this.numberOfPage = Math.ceil(this.activateArticlesList.length / this.numberPost)
        },
    },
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
        activateArticlesList() {
            return this.articlesList.filter(posts => {
                if (posts.visibility === 'on') {
                    return posts
                }
            })
        },
        numberOfArticles() {
            let valueOfLimit = this.limits
            let startValue = (this.numberPost * this.page) - this.numberPost
            let finalValue = (this.numberPost * this.page)
            let selectArticle = this.activateArticlesList
                .sort(function (a, b) {
                return Date.parse(b.created_at) - Date.parse(a.created_at)
            })
            return valueOfLimit !== null ? selectArticle.slice(0, valueOfLimit) : selectArticle.slice(startValue, finalValue)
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
    mounted() {
        if (0 !== this.activateArticlesList.length) {
            this.generateNumberPage()
        }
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
