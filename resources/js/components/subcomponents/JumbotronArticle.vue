<template>
    <div class="jumbotron-article">
        <v-row dense>
            <v-col>
<!--                <v-img :src="img" :alt="alt" class="img white&#45;&#45;text align-end"-->
<!--                       gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)">-->
<!--                    <v-container class="contentJumbotron">-->
                        <h1 style="justify-content: center !important;" v-text="articleTitle"></h1>
<!--                    </v-container>-->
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

    .title {
        padding-bottom: 20px;
        font-size: 4rem;
        line-height: 5rem;
    }

    .img {
        max-height: 250px;
    }

    .contentJumbotron {
        /*background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 25px;*/
        margin-top: 20px;
        color: black;
    }

    @media (max-width: 768px) {
        .img {
            height: 200px;
        }
    }

}
</style>
