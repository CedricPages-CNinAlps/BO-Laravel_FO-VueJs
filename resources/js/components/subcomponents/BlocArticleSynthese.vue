<template>
    <v-card class="mx-auto article-bloc" max-width="360" itemscope itemtype="https://schema.org/Article">
        <v-img :src="img" :alt="alt" height="200px" itemprop="image"></v-img>

        <v-card-title>
            <span itemprop="name">{{ title }}</span>
        </v-card-title>

        <v-card-actions>
            <router-link
                @click.native="$scrollToTop"
                class="detail"
                :to="{
                    name: 'article',
                    params: {
                        id: id,
                        title: title,
                        content: content,
                        abstract: abstract,
                        img: img,
                        alt: alt,
                        urlSEO: urlSEO,
                    },
                }"
            >
                <v-btn class="btn-lire" color="#11a84b" text> Lire </v-btn>
            </router-link>

            <v-spacer></v-spacer>

            <v-btn text color="orange lighten-2" @click="show = !show"
                >Résumé<v-icon>{{ show ? 'mdi-chevron-up' : 'mdi-chevron-down' }}</v-icon>
            </v-btn>
        </v-card-actions>

        <v-expand-transition>
            <div v-show="show">
                <v-divider></v-divider>

                <v-card-text>
                    <span itemprop="abstract">{{ abstract }}</span>
                </v-card-text>
            </div>
        </v-expand-transition>
    </v-card>
</template>

<script>
export default {
    name: 'BlocArticleSynthese',
    props: {
        id: Number,
        title: String,
        abstract: String,
        content: [String, Number, Symbol],
        img: String,
        alt: String,
        urlSEO: String,
    },
    data: () => ({
        show: false,
    }),
}
</script>

<style lang="scss" scoped>
.article-bloc {
    margin-top: 30px;
    margin-bottom: 30px;

    .btn-lire:hover {
        border-radius: 30% 40% 50% 70%;
        border: solid 0.5px;
        color: #11a84b;
        background-color: #00a12c2a;
    }

    .detail {
        text-decoration: none;
    }

    @media only screen and (min-width: 800px) {
        .article-bloc {
            max-width: 350px !important;
        }
    }
}
</style>
