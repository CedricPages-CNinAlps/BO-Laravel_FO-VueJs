<template>
    <div class="jumbotron-article">
        <v-row dense>
            <v-col>
<!--                <v-img :src="img" :alt="alt" class="img white&#45;&#45;text align-end"-->
<!--                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">-->
                        <h1 style="text-align: center !important; justify-content: center !important;" v-safe-html="articleTitle"></h1>
<!--                </v-img>-->
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: 'JumbotronArticle',
    props: {
        img: String,
        alt: String,
        articleTitle: String,
    },
}
</script>

<style lang="scss" scoped>
.jumbotron-article {
    background-size: cover;
    background-position: top;

    .img {
        max-height: 250px;
    }

    @media (max-width: 768px) {
        .img {
            height: 200px;
        }
    }

}
</style>
