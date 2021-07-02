<template>
    <div class="jumbotron-article">
        <v-row dense>
            <v-col>
                <v-img
                    class="img white--text align-end"
                    :src="img"
                    :alt="alt"
                >
                    <v-container fill-height>
                        <v-layout>
                            <v-flex class="title">
                                <h1 class="text-h1 center">{{ articleTitle }}</h1>
                            </v-flex>
                        </v-layout>
                    </v-container>
                </v-img>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: "JumbotronArticle",
    props: {
        img: String,
        alt: String,
        articleTitle: String
    }
}
</script>

<style lang="scss" scoped>

.jumbotron-article {
    background-position: center;
    background-size: cover;
    margin-bottom: 40px;
    padding-bottom: 40px;

    .title{
        justify-content: center !important;
    }

    h1 {
        color: black;
        background-color: rgba(255, 255, 255, 0.6);
        border-radius: 10px;
    }

    .img {
        max-height: 150px;
    }
}

</style>
